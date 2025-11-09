<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Programar envío de correos periódicos cada 3 días
Schedule::command('subscriptions:send-periodic-emails')
    ->daily()
    ->at('09:00')
    ->description('Enviar correos periódicos a suscriptores cada 3 días');
