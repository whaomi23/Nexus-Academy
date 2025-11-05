<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\KibiContact;
use Illuminate\Support\Facades\Auth;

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
     * Mostrar página de éxito
     */
    public function success()
    {
        return view('KIBI.contact-success');
    }
}

