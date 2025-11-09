<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionPeriodic extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Actualizaciones de KIBI Educación')
            ->greeting('¡Hola de nuevo!')
            ->line('Esperamos que estés disfrutando de nuestro contenido educativo.')
            ->line('Te queremos mantener al día con las últimas novedades:')
            ->line('• Nuevos artículos y recursos educativos disponibles')
            ->line('• Próximos eventos y webinars')
            ->line('• Mejoras y actualizaciones de la plataforma')
            ->line('• Contenido exclusivo para suscriptores')
            ->line('No te pierdas nuestras últimas publicaciones y mantente actualizado con las tendencias educativas.')
            ->action('Explorar Contenido', url('/kibi/articulos'))
            ->line('Si tienes alguna sugerencia o pregunta, estamos aquí para ayudarte.')
            ->salutation('Saludos cordiales, El equipo de KIBI Educación');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

