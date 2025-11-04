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

