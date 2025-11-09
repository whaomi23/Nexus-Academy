<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionWelcome extends Notification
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
            ->subject('¡Bienvenido a KIBI Educación!')
            ->greeting('¡Hola!')
            ->line('¡Gracias por suscribirte a nuestro newsletter!')
            ->line('Estamos emocionados de tenerte con nosotros. Te mantendremos informado sobre:')
            ->line('• Nuevos artículos y contenido educativo')
            ->line('• Eventos y webinars exclusivos')
            ->line('• Actualizaciones importantes del sistema')
            ->line('• Ofertas y promociones especiales (si aceptaste recibirlas)')
            ->line('Si tienes alguna pregunta o sugerencia, no dudes en contactarnos.')
            ->action('Visitar KIBI', url('/kibi'))
            ->line('¡Esperamos que disfrutes de nuestro contenido!')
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

