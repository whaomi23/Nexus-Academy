<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    /**
     * Almacenar nueva suscripción
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'terms_accepted' => ['required', 'accepted'],
            'promotional_messages_accepted' => ['nullable', 'boolean'],
        ]);

        // Verificar si el email ya existe
        $existingSubscription = Subscription::where('email', $validated['email'])->first();
        
        if ($existingSubscription) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este email ya está suscrito a nuestro newsletter.'
                ], 422);
            }
            
            return back()->withErrors(['email' => 'Este email ya está suscrito a nuestro newsletter.']);
        }

        $subscription = Subscription::create([
            'email' => $validated['email'],
            'terms_accepted' => true,
            'promotional_messages_accepted' => $request->boolean('promotional_messages_accepted'),
            'last_email_sent_at' => now(), // Marcar que se envió el correo de bienvenida
        ]);

        // Enviar email de bienvenida automático
        try {
            $subscription->notify(new \App\Notifications\SubscriptionWelcome);
        } catch (\Exception $e) {
            // Log el error pero no fallar la suscripción
            \Log::error('Error al enviar email de bienvenida de suscripción: ' . $e->getMessage());
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '¡Te has suscrito exitosamente! Te mantendremos informado de nuestras novedades.'
            ]);
        }

        return back()->with('success', '¡Te has suscrito exitosamente!');
    }

    /**
     * Mostrar lista de suscripciones (admin)
     */
    public function index(Request $request)
    {
        $subscriptionsQuery = Subscription::query();
        
        // Filtros
        if ($request->filled('search')) {
            $subscriptionsQuery->where('email', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('promotional')) {
            $subscriptionsQuery->where('promotional_messages_accepted', $request->promotional == '1');
        }

        $subscriptions = $subscriptionsQuery->latest()->paginate(15);

        // Calcular estadísticas
        $stats = [
            'total' => Subscription::count(),
            'con_promociones' => Subscription::where('promotional_messages_accepted', true)->count(),
            'sin_promociones' => Subscription::where('promotional_messages_accepted', false)->count(),
        ];

        return view('KIBI.admin.dashboard.subscriptions.index', [
            'subscriptions' => $subscriptions,
            'stats' => $stats,
        ]);
    }

    /**
     * Eliminar suscripción (admin)
     */
    public function destroy($subscription)
    {
        $subscription = Subscription::findOrFail($subscription);
        $subscription->delete();

        return redirect()->route('kibi.subscriptions.index')
            ->with('success', 'Suscripción eliminada exitosamente.');
    }
}
