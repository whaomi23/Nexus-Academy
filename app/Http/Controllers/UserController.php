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
        try {
            $validated = $request->validate([
                'motivo_solicitud_marketing' => ['required', 'string', 'max:1000'],
                'experiencia_solicitud_marketing' => ['nullable', 'string', 'max:1000'],
            ]);

            $user = auth('nexus_academy')->user();
            
            // Guardar el estado anterior para logging
            $solicitudAnterior = $user->solicitud_marketing;
            
            // Validar que el usuario sea empleado
            if (!$user->isEmpleado()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Solo los empleados pueden solicitar el rol de marketing.',
                    ], 403);
                }
                return back()->with('error', 'Solo los empleados pueden solicitar el rol de marketing.');
            }

            // Validar que no tenga una solicitud pendiente
            if ($user->solicitud_marketing === 'pendiente') {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ya tienes una solicitud pendiente de revisión.',
                    ], 400);
                }
                return back()->with('warning', 'Ya tienes una solicitud pendiente de revisión.');
            }

            // Si tiene una solicitud aprobada pero su rol actual no es marketing,
            // limpiar el comentario de aprobación para crear una nueva solicitud
            $updateData = [
                'solicitud_marketing' => 'pendiente',
                'motivo_solicitud_marketing' => $validated['motivo_solicitud_marketing'],
                'experiencia_solicitud_marketing' => $validated['experiencia_solicitud_marketing'] ?? null,
            ];

            // Si había una solicitud aprobada pero el rol cambió, limpiar también el comentario
            if ($user->solicitud_marketing === 'aprobada' && $user->rol !== 'marketing') {
                $updateData['comentario_solicitud_marketing'] = null;
                $updateData['motivo_rechazo_marketing'] = null;
            }
            
            $user->update($updateData);

            Log::info('Solicitud de marketing enviada', [
                'usuario_id' => $user->id,
                'rol_actual' => $user->rol,
                'solicitud_anterior' => $solicitudAnterior,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tu solicitud ha sido enviada. Serás notificado cuando sea revisada.',
                ]);
            }

            return back()->with('success', 'Tu solicitud ha sido enviada. Serás notificado cuando sea revisada.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación: ' . $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error al solicitar rol de marketing', [
                'usuario_id' => auth('nexus_academy')->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al enviar la solicitud: ' . $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al enviar la solicitud. Por favor, intenta nuevamente.');
        }
    }
}

