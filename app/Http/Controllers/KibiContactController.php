<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\KibiContact;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class KibiContactController extends Controller
{
    /**
     * Mostrar formulario de contacto
     */
    public function show()
    {
        $user = auth('kibi')->user() ?? null;
        return view('KIBI.contacto', ['user' => $user]);
    }

    /**
     * Procesar formulario de contacto
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'celular' => ['required', 'string', 'max:20'],
            'institucion' => ['required', 'string', 'max:255'],
            'puesto' => ['required', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:255'],
            'estado' => ['required', 'string', 'max:255'],
            'sitio_web' => ['nullable', 'url', 'max:255'],
            'whatsapp' => ['nullable', 'boolean'],
            'email_contact' => ['nullable', 'boolean'],
            'tipo_solicitud' => ['required', 'in:experiencia_vr,demo'],
            'mensaje' => ['required', 'string', 'max:5000'],
        ]);

        // Combinar nombre y apellidos
        $nombreCompleto = trim($validated['nombre'] . ' ' . $validated['apellidos']);

        // Crear el contacto
        $contacto = KibiContact::create([
            'nombre' => $nombreCompleto,
            'email' => $validated['email'],
            'telefono' => $validated['celular'],
            'asunto' => $validated['tipo_solicitud'] === 'experiencia_vr' ? 'Solicitud de Experiencia VR' : 'Solicitud de Demo',
            'mensaje' => $validated['mensaje'],
            'tipo_solicitud' => $validated['tipo_solicitud'],
            'status' => 'pendiente',
            // Guardar información adicional en JSON
            'informacion_adicional' => [
                'apellidos' => $validated['apellidos'],
                'institucion' => $validated['institucion'],
                'puesto' => $validated['puesto'],
                'ciudad' => $validated['ciudad'],
                'estado' => $validated['estado'],
                'sitio_web' => $validated['sitio_web'] ?? null,
                'whatsapp' => !empty($validated['whatsapp']),
                'email_contact' => !empty($validated['email_contact']),
                'usuario_id' => auth('kibi')->id(),
            ],
        ]);

        // Verificar si el usuario está autenticado y tiene los permisos necesarios
        $user = auth('kibi')->user();
        $isAuthorized = $user && ($user->isMarketing() || $user->isAdmin());

        // Si es una petición AJAX
        if ($request->expectsJson() || $request->ajax()) {
            // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
            if ($isAuthorized) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.',
                    'redirect' => route('kibi.contacts.index')
                ]);
            }

            // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
            return response()->json([
                'success' => true,
                'message' => 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.',
                'redirect' => route('kibi.contact.success')
            ]);
        }

        // Si no es AJAX, redirección normal
        // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
        if ($isAuthorized) {
            return redirect()->route('kibi.contacts.index')
                ->with('success', 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.');
        }

        // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
        return redirect()->route('kibi.contact.success')
            ->with('success', 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.');
    }

    /**
     * Procesar formulario de contacto de la home (formulario simplificado)
     */
    public function storeHome(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'empresa' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:20'],
            'asunto' => ['required', 'in:demo,precios,soporte,general'],
            'mensaje' => ['required', 'string', 'max:5000'],
            'terminos' => ['required', 'in:1,true,on,yes'],
        ], [
            'terminos.required' => 'Debes aceptar los términos y condiciones para continuar.',
            'terminos.in' => 'Debes aceptar los términos y condiciones para continuar.',
        ]);

        // Mapear asunto a texto legible
        $asuntoMap = [
            'demo' => 'Solicitar Demo',
            'precios' => 'Consulta de Precios',
            'soporte' => 'Soporte Técnico',
            'general' => 'Consulta General',
        ];

        // Crear el contacto
        $contacto = KibiContact::create([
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
                'usuario_id' => auth('kibi')->id(),
            ],
        ]);

        // Enviar notificación por email a todos los usuarios de marketing y administradores
        try {
            $usuariosNotificar = User::whereIn('rol', ['marketing', 'administrador'])
                ->where('status', 'activo')
                ->get();

            foreach ($usuariosNotificar as $usuario) {
                Mail::send([], [], function ($message) use ($usuario, $contacto, $validated) {
                    $message->to($usuario->email, $usuario->nombre_completo)
                        ->subject('Nuevo contacto desde KIBI - ' . $contacto->asunto)
                        ->setBody($this->getEmailBody($contacto, $validated), 'text/html');
                });
            }
        } catch (\Exception $e) {
            // Log del error pero no interrumpir el flujo
            Log::error('Error al enviar notificaciones de contacto: ' . $e->getMessage());
        }

        // Verificar si el usuario está autenticado y tiene los permisos necesarios
        $user = auth('kibi')->user();
        $isAuthorized = $user && ($user->isMarketing() || $user->isAdmin());

        // Si es una petición AJAX
        if ($request->expectsJson() || $request->ajax()) {
            // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
            if ($isAuthorized) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.',
                    'redirect' => route('kibi.contacts.index')
                ]);
            }

            // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
            return response()->json([
                'success' => true,
                'message' => 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.',
                'redirect' => route('kibi.contact.success')
            ]);
        }

        // Si no es AJAX, redirección normal
        // Solo redirigir a gestión de contactos si el usuario está autenticado Y tiene rol marketing o admin
        if ($isAuthorized) {
            return redirect()->route('kibi.contacts.index')
                ->with('success', 'Contacto creado exitosamente. Puedes gestionarlo desde aquí.');
        }

        // Para usuarios no autenticados o sin permisos, redirigir a página de éxito
        return redirect()->route('kibi.contact.success')
            ->with('success', 'Tu mensaje ha sido enviado correctamente. Nos pondremos en contacto contigo pronto.');
    }

    /**
     * Mostrar página de éxito
     */
    public function success()
    {
        return view('KIBI.contact-success');
    }

    /**
     * Generar el cuerpo del email de notificación
     */
    private function getEmailBody($contacto, $validated)
    {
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
            <p>Se ha recibido un nuevo contacto desde el formulario de la página principal.</p>

            <div class="info-box">
                <p><span class="label">Nombre:</span> ' . htmlspecialchars($contacto->nombre) . '</p>
                <p><span class="label">Email:</span> ' . htmlspecialchars($contacto->email) . '</p>
                <p><span class="label">Teléfono:</span> ' . htmlspecialchars($contacto->telefono) . '</p>
                <p><span class="label">Empresa:</span> ' . htmlspecialchars($validated['empresa']) . '</p>
                <p><span class="label">Asunto:</span> ' . htmlspecialchars($contacto->asunto) . '</p>
            </div>

            <div class="info-box">
                <p><span class="label">Mensaje:</span></p>
                <p>' . nl2br(htmlspecialchars($contacto->mensaje)) . '</p>
            </div>

            <div class="footer">
                <p>Este es un mensaje automático del sistema KIBI.</p>
                <p>Fecha: ' . now()->format('d/m/Y H:i:s') . '</p>
            </div>
        </div>
    </div>
</body>
</html>';

        return $html;
    }
}

