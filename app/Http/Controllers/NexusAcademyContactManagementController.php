<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\NexusAcademyContact;
use App\Models\Subscription;

class NexusAcademyContactManagementController extends Controller
{
    /**
     * Dashboard principal con estadísticas
     */
    public function dashboard(Request $request)
    {
        // Calcular estadísticas de contactos
        $contactStats = [
            'total' => NexusAcademyContact::count(),
            'este_mes' => NexusAcademyContact::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'pendientes' => NexusAcademyContact::whereIn('status', ['pendiente', 'nuevo'])->count(),
        ];

        // Calcular estadísticas de suscripciones (con manejo de error si la tabla no existe)
        $subscriptionStats = [
            'total' => 0,
            'este_mes' => 0,
            'con_promociones' => 0,
        ];

        try {
            // Verificar si la tabla existe antes de consultar
            if (DB::getSchemaBuilder()->hasTable('subscriptions')) {
                $subscriptionStats = [
                    'total' => Subscription::count(),
                    'este_mes' => Subscription::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count(),
                    'con_promociones' => Subscription::where('promotional_messages_accepted', true)->count(),
                ];
            }
        } catch (\Exception $e) {
            // Si hay algún error (tabla no existe, etc.), usar valores por defecto
            \Log::warning('Error al obtener estadísticas de suscripciones: ' . $e->getMessage());
        }

        // Retornar la vista del dashboard principal con estadísticas
        return view('NexusAcademy.admin.dashboard', [
            'contactStats' => $contactStats,
            'subscriptionStats' => $subscriptionStats
        ]);
    }

    /**
     * Mostrar lista de contactos
     */
    public function index(Request $request)
    {
        $contactosQuery = NexusAcademyContact::query();

        // Filtros
        if ($request->filled('status')) {
            // Si se filtra por 'nuevo', incluir también 'pendiente' (compatibilidad)
            if ($request->status === 'nuevo') {
                $contactosQuery->whereIn('status', ['nuevo', 'pendiente']);
            } else {
                $contactosQuery->where('status', $request->status);
            }
        } else {
            // Por defecto, mostrar todos los contactos (sin filtro de status)
        }

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $contactosQuery->where(function($q) use ($searchTerm, $request) {
                $q->where('nombre', 'like', $searchTerm)
                  ->orWhere('email', 'like', $searchTerm)
                  ->orWhere('telefono', 'like', $searchTerm)
                  ->orWhere('asunto', 'like', $searchTerm)
                  ->orWhereRaw("JSON_EXTRACT(informacion_adicional, '$.institucion') LIKE ?", [$searchTerm])
                  ->orWhereRaw("JSON_EXTRACT(informacion_adicional, '$.puesto') LIKE ?", [$searchTerm])
                  ->orWhereRaw("JSON_EXTRACT(informacion_adicional, '$.ciudad') LIKE ?", [$searchTerm])
                  ->orWhereRaw("JSON_EXTRACT(informacion_adicional, '$.estado') LIKE ?", [$searchTerm]);
            });
        }

        // Log para depuración - antes de la consulta
        \Log::info('Consultando contactos', [
            'total_before' => NexusAcademyContact::count(),
            'nuevos_count' => NexusAcademyContact::where('status', 'nuevo')->count(),
            'pendientes_count' => NexusAcademyContact::where('status', 'pendiente')->count(),
            'filters' => $request->all(),
            'query_sql' => $contactosQuery->toSql(),
            'query_bindings' => $contactosQuery->getBindings(),
        ]);

        $contactos = $contactosQuery->latest()->paginate(10);

        // Log para depuración - después de la consulta
        \Log::info('Contactos encontrados', [
            'count' => $contactos->count(),
            'total' => $contactos->total(),
            'current_page' => $contactos->currentPage(),
            'last_page' => $contactos->lastPage(),
            'ids_encontrados' => $contactos->pluck('id')->toArray(),
        ]);

        // Log de los primeros 3 contactos para verificar
        if ($contactos->count() > 0) {
            \Log::info('Primeros contactos encontrados', [
                'contactos' => $contactos->take(3)->map(function($c) {
                    return [
                        'id' => $c->id,
                        'nombre' => $c->nombre,
                        'email' => $c->email,
                        'status' => $c->status,
                        'created_at' => $c->created_at,
                    ];
                })->toArray(),
            ]);
        }

        // Calcular estadísticas
        $stats = [
            'total' => NexusAcademyContact::count(),
            'nuevos' => NexusAcademyContact::whereIn('status', ['nuevo', 'pendiente'])->count(),
            'contactados' => NexusAcademyContact::where('status', 'contactado')->count(),
            'interesados' => NexusAcademyContact::where('status', 'interesado')->count(),
            'convertidos' => NexusAcademyContact::whereIn('status', ['convertido', 'resuelto'])->count(),
        ];

        return view('NexusAcademy.admin.dashboard.contactos-solicitudes.contacts', [
            'contactos' => $contactos,
            'stats' => $stats,
        ]);
    }

    /**
     * Mostrar detalles de un contacto
     */
    public function show($contacto)
    {
        $contacto = NexusAcademyContact::findOrFail($contacto);

        return view('NexusAcademy.admin.dashboard.contactos-solicitudes.contact-detail', [
            'contacto' => $contacto,
        ]);
    }

    /**
     * Actualizar status de contacto
     */
    public function updateStatus(Request $request, $contacto)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:nuevo,pendiente,contactado,interesado,no_interesado,convertido,resuelto,rechazado'],
            'notas' => ['nullable', 'string', 'max:5000'],
            'demo_programada' => ['nullable', 'date'],
        ]);

        $contacto = NexusAcademyContact::findOrFail($contacto);

        $updateData = ['status' => $validated['status']];

        // Si se proporcionan notas, agregarlas al array de notas existente
        if ($request->filled('notas') && trim($request->notas) !== '') {
            $notasExistentes = $contacto->notas ?? [];

            // Si notas es un string (compatibilidad hacia atrás), convertirlo a array
            if (is_string($notasExistentes) && !empty($notasExistentes)) {
                $notasExistentes = [[
                    'texto' => $notasExistentes,
                    'fecha' => $contacto->created_at->toDateTimeString(),
                    'usuario' => 'Sistema',
                ]];
            } elseif (!is_array($notasExistentes)) {
                $notasExistentes = [];
            }

            // Agregar nueva nota con timestamp
            $nuevaNota = [
                'texto' => trim($validated['notas']),
                'fecha' => now()->toDateTimeString(),
                'usuario' => auth('nexus_academy')->user()->name ?? 'Sistema',
            ];

            // Agregar la nueva nota al inicio del array
            array_unshift($notasExistentes, $nuevaNota);

            $updateData['notas'] = $notasExistentes;
        }

        // Si el status cambia a 'contactado' y no tiene contacted_at, actualizarlo
        if ($validated['status'] === 'contactado' && !$contacto->contacted_at) {
            $updateData['contacted_at'] = now();
        }

        // Si se proporciona fecha de demo programada, actualizarla
        if ($request->filled('demo_programada')) {
            $updateData['demo_programada'] = $validated['demo_programada'];
        }

        $contacto->update($updateData);

        $mensaje = 'Estado actualizado correctamente';
        if ($request->filled('notas') && trim($request->notas) !== '') {
            $mensaje = 'Estado actualizado y nota de seguimiento agregada correctamente';
        }
        if ($request->filled('demo_programada')) {
            $fechaDemo = \Carbon\Carbon::parse($validated['demo_programada'])->setTimezone('America/Mexico_City')->format('d/m/Y H:i');
            if ($request->filled('notas') && trim($request->notas) !== '') {
                $mensaje = "Estado actualizado, nota agregada y demo programada para el {$fechaDemo}";
            } else {
                $mensaje = "Estado actualizado y demo programada para el {$fechaDemo}";
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $mensaje]);
        }

        return back()->with('success', $mensaje);
    }

    /**
     * Marcar como contactado
     */
    public function markAsContacted(Request $request, $contacto)
    {
        $contacto = NexusAcademyContact::findOrFail($contacto);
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
        $contacto = NexusAcademyContact::findOrFail($contacto);
        $contacto->delete();

        // Redirigir a la lista de contactos después de eliminar
        return redirect()->route('nexus_academy.contacts.index')->with('success', 'Contacto eliminado correctamente');
    }

    /**
     * Exportar contactos (CSV)
     */
    public function export(Request $request)
    {
        $contactos = NexusAcademyContact::query();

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

