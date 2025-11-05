<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\KibiContact;

class KibiContactController extends Controller
{
    /**
     * Mostrar formulario de contacto
     */
    public function show()
    {
        return view('KIBI.contacto');
    }

    /**
     * Procesar formulario de contacto
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'asunto' => ['required', 'string', 'max:255'],
            'mensaje' => ['required', 'string', 'max:5000'],
            'tipo_solicitud' => ['required', 'in:experiencia_vr,demo'],
        ]);

        KibiContact::create([
            'nombre' => $validated['nombre'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
            'asunto' => $validated['asunto'],
            'mensaje' => $validated['mensaje'],
            'tipo_solicitud' => $validated['tipo_solicitud'],
            'status' => 'pendiente',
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

