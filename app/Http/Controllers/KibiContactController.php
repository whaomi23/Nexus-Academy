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
        if (!$whatsapp && !$emailContact) {
            return back()->withErrors([
                'preferencia_contacto' => 'Debes seleccionar al menos una preferencia de contacto.'
            ])->withInput();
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

        KibiContact::create([
            'nombre' => $validated['nombre'],
            'email' => $validated['email'],
            'telefono' => $telefono,
            'asunto' => $asunto,
            'mensaje' => $validated['mensaje'] ?? '',
            'tipo_solicitud' => $validated['tipo_solicitud'],
            'informacion_adicional' => !empty($informacionAdicional) ? $informacionAdicional : null,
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

