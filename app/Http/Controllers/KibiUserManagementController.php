<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class KibiUserManagementController extends Controller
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
            $query->where('rol', $request->rol);
        }

        if ($request->filled('status') || $request->filled('estado')) {
            $status = $request->input('status') ?: $request->input('estado');
            $query->where('status', $status);
        }

        $usuarios = $query->latest()->paginate(15);

        return view('KIBI.admin.usuarios.index', [
            'usuarios' => $usuarios,
        ]);
    }

    /**
     * Mostrar detalle de usuario
     */
    public function show(User $usuario)
    {
        return view('KIBI.admin.usuarios.show', [
            'usuario' => $usuario,
        ]);
    }

    /**
     * Actualizar rol de usuario
     */
    public function updateRole(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'rol' => ['required', 'in:empleado,marketing,administrador'],
        ]);

        $rolAnterior = $usuario->rol;
        $usuario->update(['rol' => $validated['rol']]);

        Log::info('Rol actualizado', [
            'usuario_id' => $usuario->id,
            'rol_anterior' => $rolAnterior,
            'rol_nuevo' => $validated['rol'],
            'actualizado_por' => auth('kibi')->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Rol actualizado correctamente',
            ]);
        }

        return back()->with('success', 'Rol actualizado correctamente');
    }

    /**
     * Aprobar solicitud de marketing
     */
    public function aprobarSolicitudMarketing(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'comentario' => ['nullable', 'string', 'max:500'],
        ]);

        $usuario->update([
            'rol' => 'marketing',
            'solicitud_marketing' => 'aprobada',
            'comentario_solicitud_marketing' => $validated['comentario'] ?? null,
        ]);

        Log::info('Solicitud de marketing aprobada', [
            'usuario_id' => $usuario->id,
            'aprobado_por' => auth('kibi')->id(),
            'comentario' => $validated['comentario'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Solicitud aprobada correctamente',
            ]);
        }

        return back()->with('success', 'Solicitud aprobada correctamente');
    }

    /**
     * Rechazar solicitud de marketing
     */
    public function rechazarSolicitudMarketing(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'max:500'],
        ]);

        $usuario->update([
            'solicitud_marketing' => 'rechazada',
            'motivo_rechazo_marketing' => $validated['motivo'],
        ]);

        Log::info('Solicitud de marketing rechazada', [
            'usuario_id' => $usuario->id,
            'rechazado_por' => auth('kibi')->id(),
            'motivo' => $validated['motivo'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Solicitud rechazada',
            ]);
        }

        return back()->with('success', 'Solicitud rechazada');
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
            'cambiado_por' => auth('kibi')->id(),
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

