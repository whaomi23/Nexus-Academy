<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\KibiContact;

class KibiEmailController extends Controller
{
    /**
     * Mostrar formulario de envío de email
     */
    public function show($contacto)
    {
        $contacto = KibiContact::findOrFail($contacto);

        return view('KIBI.admin.dashboard.contactos-solicitudes.send-email', [
            'contacto' => $contacto,
        ]);
    }

    /**
     * Enviar email al contacto
     */
    public function send(Request $request, $contacto)
    {
        $validated = $request->validate([
            'asunto' => ['required', 'string', 'max:255'],
            'mensaje' => ['required', 'string', 'max:5000'],
        ]);

        $contacto = KibiContact::findOrFail($contacto);

        Mail::send([], [], function ($message) use ($contacto, $validated) {
            $message->to($contacto->email, $contacto->nombre)
                    ->subject($validated['asunto'])
                    ->setBody($validated['mensaje'], 'text/html');
        });

        // Marcar como contactado
        $contacto->update([
            'status' => 'contactado',
            'contacted_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Email enviado correctamente']);
        }

        return back()->with('success', 'Email enviado correctamente');
    }
}

