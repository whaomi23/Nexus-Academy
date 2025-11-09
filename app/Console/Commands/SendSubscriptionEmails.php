<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Notifications\SubscriptionPeriodic;
use Carbon\Carbon;

class SendSubscriptionEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:send-periodic-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía correos periódicos a los suscriptores cada 3 días';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando envío de correos periódicos...');

        // Obtener suscripciones que necesitan recibir correo
        // - Que hayan recibido el correo de bienvenida (last_email_sent_at no es null)
        // - Y que hayan pasado 3 o más días desde el último correo enviado
        $threeDaysAgo = Carbon::now()->subDays(3)->startOfDay();
        
        $subscriptions = Subscription::whereNotNull('last_email_sent_at')
            ->where('last_email_sent_at', '<=', $threeDaysAgo)
            ->get();

        if ($subscriptions->isEmpty()) {
            $this->info('No hay suscripciones que necesiten recibir correo en este momento.');
            return 0;
        }

        $this->info("Encontradas {$subscriptions->count()} suscripciones para enviar correo.");

        $sent = 0;
        $failed = 0;

        foreach ($subscriptions as $subscription) {
            try {
                $subscription->notify(new SubscriptionPeriodic);
                
                // Actualizar la fecha del último correo enviado
                $subscription->update([
                    'last_email_sent_at' => Carbon::now()
                ]);

                $sent++;
                $this->line("✓ Correo enviado a: {$subscription->email}");
            } catch (\Exception $e) {
                $failed++;
                $this->error("✗ Error al enviar correo a {$subscription->email}: {$e->getMessage()}");
            }
        }

        $this->info("\nResumen:");
        $this->info("Correos enviados exitosamente: {$sent}");
        if ($failed > 0) {
            $this->warn("Correos fallidos: {$failed}");
        }

        return 0;
    }
}

