<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NexusAcademyUserManagementController extends Controller
{
    /**
     * Mostrar lista de usuarios para gestión
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filtros
        if ($request->filled('q') || $request->filled('search')) {
            $searchTerm = $request->input('q') ?: $request->input('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $searchTerm . '%')
                  ->orWhere('apellido_paterno', 'like', '%' . $searchTerm . '%')
                  ->orWhere('apellido_materno', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($request->filled('rol')) {
            $rol = $request->rol;
            $query->whereIn('rol', $rol === 'empleado' ? ['usuario', 'empleado'] : [$rol]);
        }

        if ($request->filled('status') || $request->filled('estado')) {
            $status = $request->input('status') ?: $request->input('estado');
            $query->where('status', $status);
        }

        $usuarios = $query->latest()->paginate(15);

        return view('NexusAcademy.admin.usuarios.index', [
            'usuarios' => $usuarios,
        ]);
    }

    /**
     * Mostrar detalle de usuario
     */
    public function show(User $usuario)
    {
        return view('NexusAcademy.admin.usuarios.show', [
            'usuario' => $usuario,
        ]);
    }

    /**
     * Actualizar rol de usuario
     */
    public function updateRole(Request $request, User $usuario)
    {
        try {
            $validated = $request->validate([
                'rol' => ['required', 'in:usuario,empleado,marketing,administrador'],
            ]);

            $validated['rol'] = $validated['rol'] === 'empleado' ? 'usuario' : $validated['rol'];
            $rolAnterior = $usuario->rol === 'empleado' ? 'usuario' : $usuario->rol;
            
            // Validar que el nuevo rol sea diferente al actual
            if ($rolAnterior === $validated['rol']) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El usuario ya tiene el rol seleccionado.',
                    ], 400);
                }
                return back()->with('warning', 'El usuario ya tiene el rol seleccionado.');
            }

            // Si el usuario tenía rol de marketing y se le cambia a otro rol,
            // resetear el estado de la solicitud para permitir solicitar nuevamente
            $updateData = ['rol' => $validated['rol']];
            if ($rolAnterior === 'marketing' && $validated['rol'] !== 'marketing') {
                $updateData['solicitud_marketing'] = null;
                $updateData['comentario_solicitud_marketing'] = null;
                Log::info('Solicitud de marketing reseteada al cambiar rol', [
                    'usuario_id' => $usuario->id,
                    'rol_anterior' => $rolAnterior,
                    'rol_nuevo' => $validated['rol'],
                ]);
            }

            $usuario->update($updateData);

            Log::info('Rol actualizado', [
                'usuario_id' => $usuario->id,
                'rol_anterior' => $rolAnterior,
                'rol_nuevo' => $validated['rol'],
                'actualizado_por' => auth('nexus_academy')->id(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Rol actualizado correctamente.',
                ]);
            }

            return back()->with('success', 'Rol actualizado correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación: ' . $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error al actualizar rol de usuario', [
                'usuario_id' => $usuario->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el rol: ' . $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al actualizar el rol. Por favor, intenta nuevamente.');
        }
    }

    /**
     * Aprobar solicitud de marketing
     */
    public function aprobarSolicitudMarketing(Request $request, User $usuario)
    {
        try {
            // Validar que el usuario tenga una solicitud pendiente
            if (!$usuario->solicitud_marketing || $usuario->solicitud_marketing !== 'pendiente') {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este usuario no tiene una solicitud de marketing pendiente.',
                    ], 400);
                }
                return back()->with('error', 'Este usuario no tiene una solicitud de marketing pendiente.');
            }

            // Validar comentario - puede venir como null, string vacío, o string válido
            $comentario = null;
            if ($request->has('comentario')) {
                $comentarioInput = $request->input('comentario');
                if (is_string($comentarioInput) && trim($comentarioInput) !== '') {
                    $validated = $request->validate([
                        'comentario' => ['string', 'max:500'],
                    ]);
                    $comentario = trim($validated['comentario']);
                }
            }

            // Actualizar el usuario
            try {
                $usuario->update([
                    'rol' => 'marketing',
                    'solicitud_marketing' => 'aprobada',
                    'comentario_solicitud_marketing' => $comentario,
                ]);
            } catch (\Exception $updateException) {
                Log::error('Error al actualizar usuario en aprobarSolicitudMarketing', [
                    'usuario_id' => $usuario->id,
                    'error' => $updateException->getMessage(),
                    'trace' => $updateException->getTraceAsString(),
                ]);
                throw $updateException;
            }

            Log::info('Solicitud de marketing aprobada', [
                'usuario_id' => $usuario->id,
                'aprobado_por' => auth('nexus_academy')->id(),
                'comentario' => $comentario,
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Solicitud aprobada correctamente. El usuario ahora tiene el rol de marketing.',
                ]);
            }

            return back()->with('success', 'Solicitud aprobada correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación: ' . $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error al aprobar solicitud de marketing', [
                'usuario_id' => $usuario->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al aprobar la solicitud: ' . $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al aprobar la solicitud. Por favor, intenta nuevamente.');
        }
    }

    /**
     * Rechazar solicitud de marketing
     */
    public function rechazarSolicitudMarketing(Request $request, User $usuario)
    {
        try {
            // Validar que el usuario tenga una solicitud pendiente
            if (!$usuario->solicitud_marketing || $usuario->solicitud_marketing !== 'pendiente') {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este usuario no tiene una solicitud de marketing pendiente.',
                    ], 400);
                }
                return back()->with('error', 'Este usuario no tiene una solicitud de marketing pendiente.');
            }

            $validated = $request->validate([
                'motivo' => ['required', 'string', 'max:500'],
            ]);

            // Actualizar el usuario
            $usuario->update([
                'solicitud_marketing' => 'rechazada',
                'motivo_rechazo_marketing' => $validated['motivo'],
            ]);

            Log::info('Solicitud de marketing rechazada', [
                'usuario_id' => $usuario->id,
                'rechazado_por' => auth('nexus_academy')->id(),
                'motivo' => $validated['motivo'],
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Solicitud rechazada correctamente.',
                ]);
            }

            return back()->with('success', 'Solicitud rechazada');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación: ' . $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error al rechazar solicitud de marketing', [
                'usuario_id' => $usuario->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al rechazar la solicitud: ' . $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al rechazar la solicitud. Por favor, intenta nuevamente.');
        }
    }

    /**
     * Obtener solicitudes de marketing pendientes
     */
    public function solicitudesMarketing()
    {
        $solicitudes = User::where('solicitud_marketing', 'pendiente')
            ->select([
                'id',
                'name',
                'apellido_paterno',
                'apellido_materno',
                'email',
                'motivo_solicitud_marketing',
                'experiencia_solicitud_marketing',
                'created_at',
                'updated_at',
            ])
            ->get();

        return response()->json([
            'success' => true,
            'solicitudes' => $solicitudes,
        ]);
    }

    /**
     * Activar/Desactivar usuario
     */
    public function toggleStatus(User $usuario)
    {
        $nuevoStatus = $usuario->status === 'activo' ? 'inactivo' : 'activo';
        $usuario->update(['status' => $nuevoStatus]);

        Log::info('Estado de usuario cambiado', [
            'usuario_id' => $usuario->id,
            'nuevo_status' => $nuevoStatus,
            'cambiado_por' => auth('nexus_academy')->id(),
        ]);

        return back()->with('success', "Usuario {$nuevoStatus} correctamente");
    }

    /**
     * Obtener detalles de la solicitud de marketing de un usuario
     */
    public function getSolicitudMarketing(User $usuario)
    {
        if (!$usuario->solicitud_marketing) {
            return response()->json([
                'success' => false,
                'message' => 'Este usuario no tiene una solicitud de marketing',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'solicitud' => [
                'usuario' => [
                    'id' => $usuario->id,
                    'name' => $usuario->name,
                    'apellido_paterno' => $usuario->apellido_paterno,
                    'apellido_materno' => $usuario->apellido_materno,
                    'email' => $usuario->email,
                ],
                'solicitud_marketing' => $usuario->solicitud_marketing,
                'motivo_solicitud_marketing' => $usuario->motivo_solicitud_marketing,
                'experiencia_solicitud_marketing' => $usuario->experiencia_solicitud_marketing,
                'comentario_solicitud_marketing' => $usuario->comentario_solicitud_marketing,
                'motivo_rechazo_marketing' => $usuario->motivo_rechazo_marketing,
                'created_at' => $usuario->created_at?->format('d/m/Y H:i'),
                'updated_at' => $usuario->updated_at?->format('d/m/Y H:i'),
            ],
        ]);
    }
}

