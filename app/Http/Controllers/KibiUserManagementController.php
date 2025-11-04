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
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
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
            'rol' => ['required', 'in:usuario,marketing,administrador'],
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
}

