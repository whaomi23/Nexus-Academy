<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Solicitar rol de marketing
     */
    public function solicitarRolMarketing(Request $request)
    {
        $validated = $request->validate([
            'motivo_solicitud_marketing' => ['required', 'string', 'max:1000'],
            'experiencia_solicitud_marketing' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = auth('kibi')->user();
        
        $user->update([
            'solicitud_marketing' => 'pendiente',
            'motivo_solicitud_marketing' => $validated['motivo_solicitud_marketing'],
            'experiencia_solicitud_marketing' => $validated['experiencia_solicitud_marketing'] ?? null,
        ]);

        Log::info('Solicitud de marketing enviada', [
            'usuario_id' => $user->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Tu solicitud ha sido enviada. Serás notificado cuando sea revisada.',
            ]);
        }

        return back()->with('success', 'Tu solicitud ha sido enviada. Serás notificado cuando sea revisada.');
    }
}

