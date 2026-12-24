<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    /**
     * Almacenar nueva suscripción
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => ['required', 'email', 'max:255'],
                'terms_accepted' => ['required', 'accepted'],
                'promotional_messages_accepted' => ['nullable', 'boolean'],
            ]);

            // Verificar si el email ya existe
            $existingSubscription = Subscription::where('email', $validated['email'])->first();
            
            if ($existingSubscription) {
                if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este email ya está suscrito a nuestro newsletter.'
                    ], 422);
                }
                
                return back()->withErrors(['email' => 'Este email ya está suscrito a nuestro newsletter.']);
            }

            $subscription = Subscription::create([
                'email' => $validated['email'],
                'terms_accepted' => true,
                'promotional_messages_accepted' => $request->boolean('promotional_messages_accepted'),
                'last_email_sent_at' => now(), // Marcar que se envió el correo de bienvenida
            ]);

            // Enviar email de bienvenida automático (en segundo plano para no bloquear la respuesta)
            try {
                // Usar queue si está disponible, sino enviar de forma asíncrona
                $subscription->notify(new \App\Notifications\SubscriptionWelcome);
            } catch (\Exception $e) {
                // Log el error pero no fallar la suscripción
                \Log::error('Error al enviar email de bienvenida de suscripción: ' . $e->getMessage());
            }

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '¡Te has suscrito exitosamente! Te mantendremos informado de nuestras novedades.'
                ], 200);
            }

            return back()->with('success', '¡Te has suscrito exitosamente!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error en suscripción: ' . $e->getMessage());
            
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ocurrió un error al procesar tu suscripción. Por favor, intenta de nuevo.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Ocurrió un error al procesar tu suscripción. Por favor, intenta de nuevo.']);
        }
    }

    /**
     * Mostrar lista de suscripciones (admin)
     */
    public function index(Request $request)
    {
        $subscriptionsQuery = Subscription::query();
        
        // Filtros
        if ($request->filled('search')) {
            $subscriptionsQuery->where('email', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('promotional')) {
            $subscriptionsQuery->where('promotional_messages_accepted', $request->promotional == '1');
        }

        $subscriptions = $subscriptionsQuery->latest()->paginate(15);

        // Calcular estadísticas
        $stats = [
            'total' => Subscription::count(),
            'con_promociones' => Subscription::where('promotional_messages_accepted', true)->count(),
            'sin_promociones' => Subscription::where('promotional_messages_accepted', false)->count(),
        ];

        return view('NexusAcademy.admin.dashboard.subscriptions.index', [
            'subscriptions' => $subscriptions,
            'stats' => $stats,
        ]);
    }

    /**
     * Eliminar suscripción (admin)
     */
    public function destroy($subscription)
    {
        $subscription = Subscription::findOrFail($subscription);
        $subscription->delete();

        return redirect()->route('nexus_academy.subscriptions.index')
            ->with('success', 'Suscripción eliminada exitosamente.');
    }

    /**
     * Mostrar formulario para enviar correo a suscripción
     */
    public function showSendEmail($subscription)
    {
        $subscription = Subscription::findOrFail($subscription);
        
        return view('NexusAcademy.admin.dashboard.subscriptions.send-email', [
            'subscription' => $subscription,
        ]);
    }

    /**
     * Obtener HTML completo de una plantilla para edición
     */
    public function getTemplateHtml(Request $request, $subscription)
    {
        $validated = $request->validate([
            'template_type' => ['required', 'in:bienvenida,promocion,seguimiento'],
        ]);

        $subscription = Subscription::findOrFail($subscription);

        try {
            // No insertar contenido por defecto, dejar $content vacío para que la plantilla se muestre completa sin duplicación
            $defaultContent = '';
            
            $template = 'template-' . $validated['template_type'];
            
            // Preparar datos para el email
            $appUrl = config('app.url');
            if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
                $appUrl = url('/');
            }
            $appUrl = rtrim($appUrl, '/');
            
            // Convertir logos a base64
            $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
            $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
            
            $kibiLogoBase64 = '';
            $softlinkiaLogoBase64 = '';
            
            if (file_exists($kibiLogoPath)) {
                $kibiLogoData = file_get_contents($kibiLogoPath);
                $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
            }
            
            if (file_exists($softlinkiaLogoPath)) {
                $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
                $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
            }
            
            $emailData = [
                'subject' => $this->getDefaultSubject($validated['template_type']),
                'content' => $defaultContent,
                'email' => $subscription->email,
                'app_url' => $appUrl,
                'kibi_logo_url' => $kibiLogoBase64 ?: ($appUrl . '/nexus-academy-images/kibi-logo.webp'),
                'softlinkia_logo_url' => $softlinkiaLogoBase64 ?: ($appUrl . '/image/SoftLinkIA.png'),
            ];

            // Renderizar la vista del email completa
            $htmlContent = view("NexusAcademy.emails.{$template}", $emailData)->render();

            return response()->json([
                'success' => true,
                'html' => $htmlContent,
                'subject' => $this->getDefaultSubject($validated['template_type']),
                'template' => $template,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al obtener HTML de plantilla: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la plantilla: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener asunto por defecto según el tipo de plantilla
     */
    private function getDefaultSubject($templateType)
    {
        switch ($templateType) {
            case 'bienvenida':
                return '¡Bienvenido a KIBI Educación!';
            case 'promocion':
                return '🎉 ¡Ofertas Especiales en KIBI!';
            case 'seguimiento':
                return '📞 Seguimiento - Tu opinión es importante para nosotros';
            default:
                return 'Mensaje de KIBI Educación';
        }
    }

    /**
     * Obtener vista previa del email con plantilla completa
     */
    public function previewEmail(Request $request, $subscription)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'template_type' => ['nullable', 'in:bienvenida,promocion,seguimiento'],
        ]);

        $subscription = Subscription::findOrFail($subscription);

        try {
            $htmlContent = $validated['message'];
            
            // Detectar si el HTML ya incluye la estructura completa del template
            $isFullTemplate = (
                stripos($htmlContent, '<!DOCTYPE') !== false || 
                stripos($htmlContent, '<html') !== false ||
                stripos($htmlContent, '<body') !== false ||
                stripos($htmlContent, 'table width="100%"') !== false // Las plantillas usan tablas
            );
            
            if ($isFullTemplate) {
                // El HTML ya es completo, solo reemplazar logos por base64
                $appUrl = config('app.url');
                if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
                    $appUrl = url('/');
                }
                $appUrl = rtrim($appUrl, '/');
                
                // Convertir logos a base64
                $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
                $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
                
                $kibiLogoBase64 = '';
                $softlinkiaLogoBase64 = '';
                
                if (file_exists($kibiLogoPath)) {
                    $kibiLogoData = file_get_contents($kibiLogoPath);
                    $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
                }
                
                if (file_exists($softlinkiaLogoPath)) {
                    $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
                    $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
                }
                
                // Reemplazar URLs de logos por base64 en el HTML
                if ($kibiLogoBase64) {
                    $htmlContent = preg_replace(
                        '/(<img[^>]*src=["\'])([^"\']*\/nexus-academy-images\/kibi-logo\.webp[^"\']*)(["\'][^>]*>)/i',
                        '$1' . $kibiLogoBase64 . '$3',
                        $htmlContent
                    );
                }
                
                if ($softlinkiaLogoBase64) {
                    $htmlContent = preg_replace(
                        '/(<img[^>]*src=["\'])([^"\']*\/image\/SoftLinkIA\.png[^"\']*)(["\'][^>]*>)/i',
                        '$1' . $softlinkiaLogoBase64 . '$3',
                        $htmlContent
                    );
                }
                
                $finalHtmlContent = $htmlContent;
            } else {
                // Es solo contenido, necesitamos renderizarlo con el template
                // Determinar qué plantilla usar
                $template = 'template-base';
                $templateType = $validated['template_type'] ?? null;
                $subjectLower = strtolower($validated['subject'] ?? '');
                
                if ($templateType) {
                    $template = 'template-' . $templateType;
                } elseif (strpos($subjectLower, 'bienvenido') !== false || strpos($subjectLower, 'bienvenida') !== false) {
                    $template = 'template-bienvenida';
                } elseif (strpos($subjectLower, 'oferta') !== false || strpos($subjectLower, 'promoción') !== false || strpos($subjectLower, 'promocion') !== false || strpos($subjectLower, 'descuento') !== false) {
                    $template = 'template-promocion';
                } elseif (strpos($subjectLower, 'seguimiento') !== false || strpos($subjectLower, 'opinión') !== false || strpos($subjectLower, 'opinion') !== false) {
                    $template = 'template-seguimiento';
                }
                
                // Preparar datos para el email
                $appUrl = config('app.url');
                if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
                    $appUrl = url('/');
                }
                $appUrl = rtrim($appUrl, '/');
                
                // Convertir logos a base64
                $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
                $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
                
                $kibiLogoBase64 = '';
                $softlinkiaLogoBase64 = '';
                
                if (file_exists($kibiLogoPath)) {
                    $kibiLogoData = file_get_contents($kibiLogoPath);
                    $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
                }
                
                if (file_exists($softlinkiaLogoPath)) {
                    $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
                    $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
                }
                
                $emailData = [
                    'subject' => $validated['subject'],
                    'content' => $htmlContent,
                    'email' => $subscription->email,
                    'app_url' => $appUrl,
                    'kibi_logo_url' => $kibiLogoBase64 ?: ($appUrl . '/nexus-academy-images/kibi-logo.webp'),
                    'softlinkia_logo_url' => $softlinkiaLogoBase64 ?: ($appUrl . '/image/SoftLinkIA.png'),
                ];

                // Renderizar la vista del email
                $finalHtmlContent = view("NexusAcademy.emails.{$template}", $emailData)->render();
            }

            return response()->json([
                'success' => true,
                'html' => $finalHtmlContent,
                'template' => $isFullTemplate ? 'full-html' : ($template ?? 'template-base'),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al generar vista previa: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al generar la vista previa: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Enviar correo a suscripción
     */
    public function sendEmail(Request $request, $subscription)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'is_full_template' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:10240'], // Máximo 10MB por archivo
        ]);

        $subscription = Subscription::findOrFail($subscription);

        try {
            // Obtener el contenido HTML
            $htmlContent = $validated['message'];
            
            // Detectar si el HTML ya incluye la estructura completa del template
            // Primero verificar si viene marcado explícitamente como plantilla completa
            $isFullTemplate = $request->boolean('is_full_template', false);
            
            // Si no está marcado, detectar por el contenido
            if (!$isFullTemplate) {
                $isFullTemplate = (
                    stripos($htmlContent, '<!DOCTYPE') !== false || 
                    stripos($htmlContent, '<html') !== false ||
                    stripos($htmlContent, '<body') !== false ||
                    (stripos($htmlContent, 'table width="100%"') !== false && stripos($htmlContent, 'KIBI') !== false && stripos($htmlContent, 'SoftLinkIA') !== false) ||
                    (stripos($htmlContent, 'Tu Aventura Educativa Comienza Aquí') !== false) || // Contenido específico de bienvenida
                    (stripos($htmlContent, 'Promoción Especial para Ti') !== false) || // Contenido específico de promoción
                    (stripos($htmlContent, 'Tu Opinión Nos Importa') !== false) // Contenido específico de seguimiento
                );
            }
            
            if ($isFullTemplate) {
                // El usuario editó el HTML completo de la plantilla
                // Asegurarse de que los logos estén en base64 para que se vean en Gmail
                $appUrl = config('app.url');
                if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
                    $appUrl = url('/');
                }
                $appUrl = rtrim($appUrl, '/');
                
                // Convertir logos a base64
                $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
                $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
                
                $kibiLogoBase64 = '';
                $softlinkiaLogoBase64 = '';
                
                if (file_exists($kibiLogoPath)) {
                    $kibiLogoData = file_get_contents($kibiLogoPath);
                    $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
                }
                
                if (file_exists($softlinkiaLogoPath)) {
                    $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
                    $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
                }
                
                // Reemplazar URLs de logos por base64 en el HTML
                if ($kibiLogoBase64) {
                    $htmlContent = preg_replace(
                        '/(<img[^>]*src=["\'])([^"\']*\/nexus-academy-images\/kibi-logo\.webp[^"\']*)(["\'][^>]*>)/i',
                        '$1' . $kibiLogoBase64 . '$3',
                        $htmlContent
                    );
                }
                
                if ($softlinkiaLogoBase64) {
                    $htmlContent = preg_replace(
                        '/(<img[^>]*src=["\'])([^"\']*\/image\/SoftLinkIA\.png[^"\']*)(["\'][^>]*>)/i',
                        '$1' . $softlinkiaLogoBase64 . '$3',
                        $htmlContent
                    );
                }
                
                $finalHtmlContent = $htmlContent;
            } else {
                // Es solo contenido, necesitamos renderizarlo con el template
                // Asegurarse de que el HTML esté bien formateado
                if (strip_tags($htmlContent) !== $htmlContent) {
                    // El contenido tiene HTML, está bien
                } else {
                    // Si no tiene HTML, convertir saltos de línea a <br>
                    $htmlContent = nl2br(e($htmlContent));
                }
                
                // Determinar qué plantilla usar basándose en el asunto
                $template = 'template-base'; // Por defecto
                $subjectLower = strtolower($validated['subject'] ?? '');
                
                if (strpos($subjectLower, 'bienvenido') !== false || strpos($subjectLower, 'bienvenida') !== false) {
                    $template = 'template-bienvenida';
                } elseif (strpos($subjectLower, 'oferta') !== false || strpos($subjectLower, 'promoción') !== false || strpos($subjectLower, 'promocion') !== false || strpos($subjectLower, 'descuento') !== false) {
                    $template = 'template-promocion';
                } elseif (strpos($subjectLower, 'seguimiento') !== false || strpos($subjectLower, 'opinión') !== false || strpos($subjectLower, 'opinion') !== false) {
                    $template = 'template-seguimiento';
                }
                
                // Preparar datos para el email con logos embebidos como base64
                // Esto asegura que los logos se vean incluso en desarrollo local
                $appUrl = config('app.url');
                if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
                    $appUrl = url('/');
                }
                $appUrl = rtrim($appUrl, '/');
                
                // Convertir logos a base64 para incrustarlos directamente en el email
                $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
                $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
                
                $kibiLogoBase64 = '';
                $softlinkiaLogoBase64 = '';
                
                if (file_exists($kibiLogoPath)) {
                    $kibiLogoData = file_get_contents($kibiLogoPath);
                    $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
                }
                
                if (file_exists($softlinkiaLogoPath)) {
                    $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
                    $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
                }
                
                $emailData = [
                    'subject' => $validated['subject'] ?? 'Mensaje de KIBI Educación',
                    'content' => $htmlContent, // El contenido en HTML
                    'email' => $subscription->email,
                    'app_url' => $appUrl, // URL base absoluta sin barra final
                    'kibi_logo_url' => $kibiLogoBase64 ?: ($appUrl . '/nexus-academy-images/kibi-logo.webp'),
                    'softlinkia_logo_url' => $softlinkiaLogoBase64 ?: ($appUrl . '/image/SoftLinkIA.png'),
                ];

                // Renderizar la vista del email según la plantilla
                $finalHtmlContent = view("NexusAcademy.emails.{$template}", $emailData)->render();
            }

            // Enviar email usando Mail facade con la plantilla base
            \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($subscription, $validated, $request, $finalHtmlContent) {
                $message->to($subscription->email)
                        ->subject($validated['subject'] ?? 'Mensaje de KIBI Educación')
                        ->html($finalHtmlContent);

                // Adjuntar archivos si existen
                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $message->attach($file->getRealPath(), [
                            'as' => $file->getClientOriginalName(),
                            'mime' => $file->getMimeType(),
                        ]);
                    }
                }
            });

            // Actualizar fecha del último correo enviado
            $subscription->update([
                'last_email_sent_at' => now(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Correo enviado exitosamente.',
                ]);
            }

            return redirect()->route('nexus_academy.subscriptions.index')
                ->with('success', 'Correo enviado exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al enviar correo a suscripción: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            \Log::error('Configuración MAIL_MAILER: ' . config('mail.default'));
            \Log::error('Configuración MAIL_HOST: ' . config('mail.mailers.smtp.host'));

            $errorMessage = 'Error al enviar el correo. ';
            
            // Detectar errores específicos de SMTP
            if (strpos($e->getMessage(), '250') !== false || 
                strpos($e->getMessage(), 'SMTP') !== false || 
                strpos($e->getMessage(), 'Transport') !== false ||
                strpos($e->getMessage(), 'Connection') !== false) {
                
                $errorMessage .= 'Problema con la configuración SMTP. ';
                $errorMessage .= 'Verifica tu archivo .env con las siguientes variables: ';
                $errorMessage .= 'MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD. ';
                $errorMessage .= 'Si estás en desarrollo, puedes cambiar MAIL_MAILER=log para guardar los correos en storage/logs/laravel.log';
            } else {
                $errorMessage .= $e->getMessage();
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 500);
            }

            return back()->with('error', $errorMessage);
        }
    }

    /**
     * Enviar correo a múltiples suscripciones
     */
    public function sendBulkEmail(Request $request)
    {
        $validated = $request->validate([
            'subscription_ids' => ['required', 'array', 'min:1'],
            'subscription_ids.*' => ['required', 'exists:subscriptions,id'],
            'template_type' => ['required', 'in:bienvenida,promocion,seguimiento'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $subscriptions = Subscription::whereIn('id', $validated['subscription_ids'])->get();
        
        if ($subscriptions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontraron suscripciones válidas.',
            ], 404);
        }

        $sent = 0;
        $failed = 0;
        $errors = [];

        try {
            // Preparar datos comunes para el email
            $appUrl = config('app.url');
            if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
                $appUrl = url('/');
            }
            $appUrl = rtrim($appUrl, '/');
            
            // Convertir logos a base64
            $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
            $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
            
            $kibiLogoBase64 = '';
            $softlinkiaLogoBase64 = '';
            
            if (file_exists($kibiLogoPath)) {
                $kibiLogoData = file_get_contents($kibiLogoPath);
                $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
            }
            
            if (file_exists($softlinkiaLogoPath)) {
                $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
                $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
            }

            // Determinar qué plantilla usar
            $template = 'template-base';
            $subjectLower = strtolower($validated['subject'] ?? '');
            
            if (strpos($subjectLower, 'bienvenido') !== false || strpos($subjectLower, 'bienvenida') !== false) {
                $template = 'template-bienvenida';
            } elseif (strpos($subjectLower, 'oferta') !== false || strpos($subjectLower, 'promoción') !== false || strpos($subjectLower, 'promocion') !== false || strpos($subjectLower, 'descuento') !== false) {
                $template = 'template-promocion';
            } elseif (strpos($subjectLower, 'seguimiento') !== false || strpos($subjectLower, 'opinión') !== false || strpos($subjectLower, 'opinion') !== false) {
                $template = 'template-seguimiento';
            }

            foreach ($subscriptions as $subscription) {
                try {
                    $htmlContent = $validated['message'];
                    
                    $emailData = [
                        'subject' => $validated['subject'],
                        'content' => $htmlContent,
                        'email' => $subscription->email,
                        'app_url' => $appUrl,
                        'kibi_logo_url' => $kibiLogoBase64 ?: ($appUrl . '/nexus-academy-images/kibi-logo.webp'),
                        'softlinkia_logo_url' => $softlinkiaLogoBase64 ?: ($appUrl . '/image/SoftLinkIA.png'),
                    ];

                    // Renderizar la vista del email
                    $htmlContent = view("NexusAcademy.emails.{$template}", $emailData)->render();

                    // Enviar email
                    \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($subscription, $validated, $htmlContent) {
                        $message->to($subscription->email)
                                ->subject($validated['subject'])
                                ->html($htmlContent);
                    });

                    // Actualizar fecha del último correo enviado
                    $subscription->update([
                        'last_email_sent_at' => now(),
                    ]);

                    $sent++;
                } catch (\Exception $e) {
                    $failed++;
                    $errors[] = "Error al enviar a {$subscription->email}: " . $e->getMessage();
                    \Log::error("Error al enviar correo masivo a suscripción {$subscription->id}: " . $e->getMessage());
                }
            }

            $message = "Se enviaron {$sent} correo(s) exitosamente.";
            if ($failed > 0) {
                $message .= " {$failed} correo(s) fallaron.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'sent' => $sent,
                'failed' => $failed,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en envío masivo de correos: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el envío masivo: ' . $e->getMessage(),
            ], 500);
        }
    }
}
