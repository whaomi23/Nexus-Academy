<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\KibiContact;

class KibiContactManagementController extends Controller
{
    /**
     * Dashboard principal con estadísticas
     */
    public function dashboard(Request $request)
    {
        // Calcular estadísticas de contactos
        $contactStats = [
            'total' => KibiContact::count(),
            'este_mes' => KibiContact::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'pendientes' => KibiContact::whereIn('status', ['pendiente', 'nuevo'])->count(),
        ];
        
        // Retornar la vista del dashboard principal con estadísticas
        return view('KIBI.admin.dashboard', [
            'contactStats' => $contactStats
        ]);
    }

    /**
     * Mostrar lista de contactos
     */
    public function index(Request $request)
    {
        $contactosQuery = KibiContact::query();
        
        // Filtros
        if ($request->filled('status')) {
            $contactosQuery->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $contactosQuery->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('institucion', 'like', '%' . $request->search . '%');
            });
        }

        $contactos = $contactosQuery->latest()->paginate(15);

        // Calcular estadísticas
        $stats = [
            'total' => KibiContact::count(),
            'nuevos' => KibiContact::whereIn('status', ['nuevo', 'pendiente'])->count(),
            'contactados' => KibiContact::where('status', 'contactado')->count(),
            'interesados' => KibiContact::where('status', 'interesado')->count(),
            'convertidos' => KibiContact::whereIn('status', ['convertido', 'resuelto'])->count(),
        ];

        return view('KIBI.admin.dashboard.contactos-solicitudes.contacts', [
            'contactos' => $contactos,
            'stats' => $stats,
        ]);
    }

    /**
     * Mostrar detalles de un contacto
     */
    public function show($contacto)
    {
        $contacto = KibiContact::findOrFail($contacto);
        
        return view('KIBI.admin.dashboard.contactos-solicitudes.contact-detail', [
            'contacto' => $contacto,
        ]);
    }

    /**
     * Actualizar status de contacto
     */
    public function updateStatus(Request $request, $contacto)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pendiente,contactado,resuelto,rechazado'],
        ]);

        $contacto = KibiContact::findOrFail($contacto);
        $contacto->update(['status' => $validated['status']]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente']);
        }

        return back()->with('success', 'Estado actualizado correctamente');
    }

    /**
     * Marcar como contactado
     */
    public function markAsContacted(Request $request, $contacto)
    {
        $contacto = KibiContact::findOrFail($contacto);
        $contacto->update([
            'status' => 'contactado',
            'contacted_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Contacto marcado como contactado']);
        }

        return back()->with('success', 'Contacto marcado como contactado');
    }

    /**
     * Eliminar contacto
     */
    public function destroy($contacto)
    {
        $contacto = KibiContact::findOrFail($contacto);
        $contacto->delete();

        return back()->with('success', 'Contacto eliminado correctamente');
    }

    /**
     * Exportar contactos (CSV)
     */
    public function export(Request $request)
    {
        $contactos = KibiContact::query();

        if ($request->filled('status')) {
            $contactos->where('status', $request->status);
        }

        $contactos = $contactos->get();

        $filename = 'contactos_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($contactos) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nombre', 'Email', 'Teléfono', 'Asunto', 'Mensaje', 'Estado', 'Fecha']);

            foreach ($contactos as $contacto) {
                fputcsv($file, [
                    $contacto->nombre,
                    $contacto->email,
                    $contacto->telefono ?? '',
                    $contacto->asunto,
                    $contacto->mensaje,
                    $contacto->status,
                    $contacto->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

