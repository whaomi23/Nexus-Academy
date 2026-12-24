<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\NexusAcademyContact;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NexusAcademyContactController extends Controller
{
    /**
     * Mostrar formulario de contacto
     */
    public function show()
    {
        return view('NexusAcademy.contacto');
    }

    /**
     * Procesar formulario de contacto
     */
    public function store(Request $request)
    {
        // Log inicial para verificar que la petición llegue
        \Log::info('Petición recibida en store()', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ajax' => $request->ajax(),
            'expects_json' => $request->expectsJson(),
            'has_csrf' => $request->has('_token'),
            'usuario_autenticado' => auth('nexus_academy')->check(),
        ]);

        try {
            $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'celular' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'institucion' => ['nullable', 'string', 'max:255'],
            'puesto' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:255'],
            'estado' => ['nullable', 'string', 'max:255'],
            'sitio_web' => ['nullable', 'url', 'max:255'],
            'whatsapp' => ['nullable'],
            'email_contact' => ['nullable'],
            'preferencia_contacto' => ['nullable', 'array'],
            'preferencia_contacto.*' => ['nullable', 'in:whatsapp,email'],
            'tipo_solicitud' => ['required', 'in:experiencia_vr,demo'],
            'mensaje' => ['nullable', 'string', 'max:5000'],
            'terminos' => ['required'],
        ]);

            \Log::info('Validación exitosa', [
                'validated' => array_keys($validated),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Error de validación', [
                'errors' => $e->errors(),
            ]);
            throw $e;
        }

        // Generar asunto automáticamente desde tipo_solicitud si no se proporciona
        $asunto = $request->input('asunto');
        if (!$asunto) {
            $asunto = $validated['tipo_solicitud'] === 'experiencia_vr'
                ? 'Solicitud de Experiencia VR'
                : 'Solicitud de Demo';
        }

        // Obtener teléfono (puede venir como celular o telefono)
        $telefono = $validated['celular'] ?? $validated['telefono'] ?? null;

        // Mapear preferencia_contacto a whatsapp y email_contact
        $preferenciaContacto = $validated['preferencia_contacto'] ?? [];
        $whatsapp = false;
        $emailContact = false;

        // Si es un array (checkboxes), verificar qué opciones están seleccionadas
        if (is_array($preferenciaContacto)) {
            $whatsapp = in_array('whatsapp', $preferenciaContacto);
            $emailContact = in_array('email', $preferenciaContacto);
        } elseif ($preferenciaContacto === 'whatsapp') {
            // Compatibilidad con radio button antiguo
            $whatsapp = true;
        } elseif ($preferenciaContacto === 'email') {
            // Compatibilidad con radio button antiguo
            $emailContact = true;
        } else {
            // Mantener compatibilidad con los checkboxes antiguos
            $whatsapp = isset($request->whatsapp) && $request->whatsapp == '1';
            $emailContact = isset($request->email_contact) && $request->email_contact == '1';
        }

        // Validar que al menos una preferencia esté seleccionada
        // NOTA: Si no hay preferencias, usar email por defecto para evitar bloquear el envío
        if (!$whatsapp && !$emailContact) {
            // En lugar de rechazar, usar email como preferencia por defecto
            $emailContact = true;
            \Log::info('No se seleccionó preferencia de contacto, usando email por defecto');
        }

        // Preparar información adicional
        $informacionAdicional = [
            'apellidos' => $validated['apellidos'] ?? null,
            'institucion' => $validated['institucion'] ?? null,
            'puesto' => $validated['puesto'] ?? null,
            'ciudad' => $validated['ciudad'] ?? null,
            'estado' => $validated['estado'] ?? null,
            'sitio_web' => $validated['sitio_web'] ?? null,
            'whatsapp' => $whatsapp,
            'email_contact' => $emailContact,
            'preferencia_contacto' => $preferenciaContacto,
        ];

        // Limpiar valores null del array
        $informacionAdicional = array_filter($informacionAdicional, function($value) {
            return $value !== null && $value !== '';
        });

        try {
            // Log antes de crear
            \Log::info('Intentando crear contacto', [
                'nombre' => $validated['nombre'],
                'email' => $validated['email'],
                'telefono' => $telefono,
                'asunto' => $asunto,
                'tipo_solicitud' => $validated['tipo_solicitud'],
                'usuario_autenticado' => auth('nexus_academy')->check(),
                'user_id' => auth('nexus_academy')->id(),
                'informacion_adicional' => $informacionAdicional,
            ]);

            // Usar transacción para asegurar que se guarde correctamente
            $contacto = DB::transaction(function () use ($validated, $telefono, $asunto, $informacionAdicional) {
                // Crear el contacto
                $contacto = new NexusAcademyContact();
                $contacto->nombre = $validated['nombre'];
                $contacto->email = $validated['email'];
                $contacto->telefono = $telefono;
                $contacto->asunto = $asunto;
                $contacto->mensaje = $validated['mensaje'] ?? '';
                $contacto->tipo_solicitud = $validated['tipo_solicitud'];
                $contacto->informacion_adicional = !empty($informacionAdicional) ? $informacionAdicional : null;
                $contacto->status = 'nuevo'; // Forzar status a 'nuevo'

                // Guardar el contacto
                $saved = $contacto->save();

                if (!$saved) {
                    \Log::error('ERROR: El método save() retornó false');
                    throw new \Exception('No se pudo guardar el contacto. El método save() retornó false.');
                }

                if (!$contacto->id) {
                    \Log::error('ERROR: El contacto no tiene ID después de guardar');
                    throw new \Exception('No se pudo guardar el contacto. No se generó un ID.');
                }

                \Log::info('Contacto guardado en transacción', [
                    'saved' => $saved,
                    'id' => $contacto->id,
                    'nombre' => $contacto->nombre,
                    'email' => $contacto->email,
                    'status' => $contacto->status,
                ]);

                return $contacto;
            });

            // Verificar que realmente se guardó en la base de datos
            $verificacion = NexusAcademyContact::find($contacto->id);
            if (!$verificacion) {
                \Log::error('ERROR CRÍTICO: El contacto no se encontró después de guardar', [
                    'id_intentado' => $contacto->id,
                ]);
                throw new \Exception('El contacto se guardó pero no se encontró en la base de datos.');
            } else {
                \Log::info('Contacto verificado en BD', [
                    'id' => $verificacion->id,
                    'status' => $verificacion->status,
                    'nombre' => $verificacion->nombre,
                    'email' => $verificacion->email,
                ]);
            }

            // Recargar el modelo para asegurar que tenemos los datos actualizados
            $contacto->refresh();

        } catch (\Exception $e) {
            \Log::error('Error al crear contacto', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar el contacto: ' . $e->getMessage(),
                    'error_details' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return back()->withErrors(['error' => 'Error al guardar el contacto: ' . $e->getMessage()])->withInput();
        }

        // Enviar notificación por email a todos los usuarios de marketing y administradores
        try {
            $usuariosNotificar = User::whereIn('rol', ['marketing', 'administrador'])
                ->where('status', 'activo')
                ->get();

            Log::info('Usuarios a notificar encontrados (store)', [
                'cantidad' => $usuariosNotificar->count(),
                'usuarios' => $usuariosNotificar->pluck('email')->toArray(),
                'contacto_id' => $contacto->id
            ]);

            $emailsEnviados = 0;
            $emailsFallidos = 0;

            foreach ($usuariosNotificar as $usuario) {
                try {
                    // Preparar datos para el email usando el mismo formato que storeHome
                    $validatedForEmail = [
                        'empresa' => $contacto->institucion ?? 'No especificada',
                    ];

                    $emailBody = $this->getEmailBody($contacto, $validatedForEmail);

                    Mail::send([], [], function ($message) use ($usuario, $contacto, $emailBody) {
                        $message->to($usuario->email, $usuario->nombre_completo)
                            ->subject('Nuevo contacto desde KIBI - ' . $contacto->asunto)
                            ->html($emailBody);
                    });
                    $emailsEnviados++;
                    Log::info('Email enviado exitosamente (store)', [
                        'destinatario' => $usuario->email,
                        'contacto_id' => $contacto->id
                    ]);
                } catch (\Exception $e) {
                    $emailsFallidos++;
                    Log::error('Error al enviar email a usuario específico (store)', [
                        'usuario' => $usuario->email,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                        'contacto_id' => $contacto->id
                    ]);
                }
            }

            Log::info('Resumen de envío de emails (store)', [
                'total_usuarios' => $usuariosNotificar->count(),
                'emails_enviados' => $emailsEnviados,
                'emails_fallidos' => $emailsFallidos,
                'contacto_id' => $contacto->id
            ]);

        } catch (\Exception $e) {
            // Log del error pero no interrumpir el flujo
            Log::error('Error general al enviar notificaciones de contacto (store)', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'contacto_id' => $contacto->id ?? null
            ]);
        }

        // Verificar si el usuario está autenticado y tiene los permisos necesarios
        $user = auth('nexus_academy')->user();
        $isAuthorized = $user && ($user->isMarketing() || $user->isAdmin());

        // Si es una petición AJAX
        if ($request->expectsJson() || $request->ajax()) {
            // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
            if ($isAuthorized) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.',
                    'redirect' => route('nexus_academy.contacts.index'),
                    'contact_id' => $contacto->id
                ]);
            }

            // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
            return response()->json([
                'success' => true,
                'message' => 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.',
                'redirect' => route('nexus_academy.contact.success')
            ]);
        }

        // Si no es AJAX, redirección normal
        // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
        if ($isAuthorized) {
            return redirect()->route('nexus_academy.contacts.index')
                ->with('success', 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.');
        }

        // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
        return redirect()->route('nexus_academy.contact.success')
            ->with('success', 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.');
    }

    /**
     * Procesar formulario de contacto de la home (formulario simplificado)
     */
    public function storeHome(Request $request)
    {
        try {
            // Validar todos los campos incluyendo términos (Laravel manejará la validación del checkbox)
            $validated = $request->validate([
                'nombre' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'empresa' => ['required', 'string', 'max:255'],
                'telefono' => ['required', 'string', 'max:20'],
                'asunto' => ['required', 'in:demo,precios,soporte,general'],
                'mensaje' => ['required', 'string', 'max:5000'],
                'terminos' => ['required', 'accepted'],
            ], [
                'terminos.required' => 'Debes aceptar los términos y condiciones para continuar.',
                'terminos.accepted' => 'Debes aceptar los términos y condiciones para continuar.',
            ]);

            Log::info('Formulario de contacto home validado correctamente', [
                'nombre' => $validated['nombre'],
                'email' => $validated['email'],
                'asunto' => $validated['asunto']
            ]);

            // Mapear asunto a texto legible
            $asuntoMap = [
                'demo' => 'Solicitar Demo',
                'precios' => 'Consulta de Precios',
                'soporte' => 'Soporte Técnico',
                'general' => 'Consulta General',
            ];

            // Crear el contacto
            $contacto = NexusAcademyContact::create([
                'nombre' => $validated['nombre'],
                'email' => $validated['email'],
                'telefono' => $validated['telefono'],
                'asunto' => $asuntoMap[$validated['asunto']] ?? $validated['asunto'],
                'mensaje' => $validated['mensaje'],
                'tipo_solicitud' => $validated['asunto'],
                'status' => 'pendiente',
                // Guardar información adicional en JSON
                'informacion_adicional' => [
                    'empresa' => $validated['empresa'],
                    'origen' => 'home_form',
                    'usuario_id' => auth('nexus_academy')->id(),
                ],
            ]);

            Log::info('Contacto creado exitosamente', [
                'contacto_id' => $contacto->id,
                'nombre' => $contacto->nombre,
                'email' => $contacto->email
            ]);

            // Enviar notificación por email a todos los usuarios de marketing y administradores
            try {
                $usuariosNotificar = User::whereIn('rol', ['marketing', 'administrador'])
                    ->where('status', 'activo')
                    ->get();

                Log::info('Usuarios a notificar encontrados', [
                    'cantidad' => $usuariosNotificar->count(),
                    'usuarios' => $usuariosNotificar->pluck('email')->toArray()
                ]);

                $emailsEnviados = 0;
                $emailsFallidos = 0;

                foreach ($usuariosNotificar as $usuario) {
                    try {
                        $emailBody = $this->getEmailBody($contacto, $validated);

                        Mail::send([], [], function ($message) use ($usuario, $contacto, $emailBody) {
                            $message->to($usuario->email, $usuario->nombre_completo)
                                ->subject('Nuevo contacto desde KIBI - ' . $contacto->asunto)
                                ->html($emailBody);
                        });
                        $emailsEnviados++;
                        Log::info('Email enviado exitosamente', [
                            'destinatario' => $usuario->email,
                            'contacto_id' => $contacto->id
                        ]);
                    } catch (\Exception $e) {
                        $emailsFallidos++;
                        Log::error('Error al enviar email a usuario específico', [
                            'usuario' => $usuario->email,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                            'contacto_id' => $contacto->id
                        ]);
                    }
                }

                Log::info('Resumen de envío de emails', [
                    'total_usuarios' => $usuariosNotificar->count(),
                    'emails_enviados' => $emailsEnviados,
                    'emails_fallidos' => $emailsFallidos
                ]);

            } catch (\Exception $e) {
                // Log del error pero no interrumpir el flujo
                Log::error('Error general al enviar notificaciones de contacto', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'contacto_id' => $contacto->id ?? null
                ]);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Error de validación en formulario home', [
                'errors' => $e->errors()
            ]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error general en storeHome', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al procesar el formulario. Por favor, inténtalo de nuevo.',
                    'error' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return back()->withErrors(['error' => 'Error al procesar el formulario. Por favor, inténtalo de nuevo.'])->withInput();
        }

        // Verificar si el usuario está autenticado y tiene los permisos necesarios
        $user = auth('nexus_academy')->user();
        $isAuthorized = $user && ($user->isMarketing() || $user->isAdmin());

        // Si es una petición AJAX
        if ($request->expectsJson() || $request->ajax()) {
            // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
            if ($isAuthorized) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.',
                    'redirect' => route('nexus_academy.contacts.index')
                ]);
            }

            // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
            return response()->json([
                'success' => true,
                'message' => 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.',
                'redirect' => route('nexus_academy.contact.success')
            ]);
        }

        // Si no es AJAX, redirección normal
        // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
        if ($isAuthorized) {
            return redirect()->route('nexus_academy.contacts.index')
                ->with('success', 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.');
        }

        // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
        return redirect()->route('nexus_academy.contact.success')
            ->with('success', 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.');
    }

    /**
     * Mostrar página de éxito
     */
    public function success()
    {
        return view('NexusAcademy.contact-success');
    }

    /**
     * Generar el cuerpo del email de notificación
     */
    private function getEmailBody($contacto, $validated)
    {
        // Obtener información adicional del contacto
        $infoAdicional = $contacto->informacion_adicional ?? [];
        $empresa = $validated['empresa'] ?? $infoAdicional['empresa'] ?? $contacto->institucion ?? 'No especificada';
        $puesto = $infoAdicional['puesto'] ?? $contacto->puesto ?? null;
        $ciudad = $infoAdicional['ciudad'] ?? $contacto->ciudad ?? null;
        $estado = $infoAdicional['estado'] ?? $contacto->estado ?? null;
        $sitioWeb = $infoAdicional['sitio_web'] ?? $contacto->sitio_web ?? null;
        $origen = $infoAdicional['origen'] ?? 'formulario_contacto';

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #018BB0 0%, #016a8a 100%); color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 8px 8px; }
        .info-box { background: white; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #018BB0; }
        .label { font-weight: bold; color: #018BB0; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Nuevo Contacto desde KIBI</h2>
        </div>
        <div class="content">
            <p>Se ha recibido un nuevo contacto ' . ($origen === 'home_form' ? 'desde el formulario de la página principal' : 'desde el formulario de contacto') . '.</p>

            <div class="info-box">
                <p><span class="label">Nombre:</span> ' . htmlspecialchars($contacto->nombre) . '</p>
                <p><span class="label">Email:</span> ' . htmlspecialchars($contacto->email) . '</p>
                <p><span class="label">Teléfono:</span> ' . htmlspecialchars($contacto->telefono ?? 'No especificado') . '</p>
                <p><span class="label">Empresa/Institución:</span> ' . htmlspecialchars($empresa) . '</p>';

        if ($puesto) {
            $html .= '<p><span class="label">Puesto:</span> ' . htmlspecialchars($puesto) . '</p>';
        }

        if ($ciudad || $estado) {
            $ubicacion = trim(($ciudad ?? '') . ($estado ? ', ' . $estado : ''));
            if ($ubicacion) {
                $html .= '<p><span class="label">Ubicación:</span> ' . htmlspecialchars($ubicacion) . '</p>';
            }
        }

        if ($sitioWeb) {
            $html .= '<p><span class="label">Sitio Web:</span> <a href="' . htmlspecialchars($sitioWeb) . '">' . htmlspecialchars($sitioWeb) . '</a></p>';
        }

        $html .= '<p><span class="label">Asunto:</span> ' . htmlspecialchars($contacto->asunto) . '</p>
            </div>

            <div class="info-box">
                <p><span class="label">Mensaje:</span></p>
                <p>' . nl2br(htmlspecialchars($contacto->mensaje ?? 'Sin mensaje')) . '</p>
            </div>

            <div class="footer">
                <p>Este es un mensaje automático del sistema NexusAcademy.</p>
                <p>Fecha: ' . now()->format('d/m/Y H:i:s') . '</p>
                <p><a href="' . route('nexus_academy.contacts.index') . '" style="color: #018BB0;">Ver contacto en el panel</a></p>
            </div>
        </div>
    </div>
</body>
</html>';

        return $html;
    }
}

