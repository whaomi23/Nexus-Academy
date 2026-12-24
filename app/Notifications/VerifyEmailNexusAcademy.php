<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNexusAcademy extends VerifyEmail
{
    /**
     * Get the verification URL for the given notifiable.
     *
     * @param  mixed  $notifiable
     * @return string
     */
    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'nexus_academy.verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $notifiable->getKey(), 'hash' => sha1($notifiable->getEmailForVerification())]
        );
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifica tu correo electrónico - KIBI')
            ->view('NexusAcademy.emails.verify-email', [
                'verificationUrl' => $verificationUrl,
                'userName' => $notifiable->name ?? 'Usuario',
                'apellido_paterno' => $notifiable->apellido_paterno ?? '',
                'apellido_materno' => $notifiable->apellido_materno ?? '',
                'expiresAt' => Carbon::now()->addMinutes(60)->format('d/m/Y H:i'),
            ]);
    }
}

