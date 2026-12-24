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
        $appUrl = config('app.url');
        if (empty($appUrl) || !filter_var($appUrl, FILTER_VALIDATE_URL)) {
            $appUrl = url('/');
        }
        $appUrl = rtrim($appUrl, '/');
        
        // Convertir logos a base64
        $kibiLogoPath = public_path('nexus-academy-images/kibi-logo.webp');
        $softlinkiaLogoPath = public_path('image/SoftLinkIA.png');
        
        $kibiLogoBase64 = '';
        $softlinkiaLogoBase64 = '';
        
        if (file_exists($kibiLogoPath)) {
            $kibiLogoData = file_get_contents($kibiLogoPath);
            $kibiLogoBase64 = 'data:image/webp;base64,' . base64_encode($kibiLogoData);
        }
        
        if (file_exists($softlinkiaLogoPath)) {
            $softlinkiaLogoData = file_get_contents($softlinkiaLogoPath);
            $softlinkiaLogoBase64 = 'data:image/png;base64,' . base64_encode($softlinkiaLogoData);
        }

        $content = '
            <div style="margin-bottom: 30px;">
                <h1 style="color: #1e293b; font-size: 28px; font-weight: 700; margin: 0 0 20px 0; line-height: 1.3;">¡Bienvenido a KIBI Educación! 🎓</h1>
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">¡Hola!</p>
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">¡Gracias por suscribirte a nuestro newsletter! Estamos <strong style="color: #02AFC9;">emocionados</strong> de tenerte con nosotros.</p>
            </div>
            
            <div style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-left: 4px solid #02AFC9; padding: 25px; border-radius: 8px; margin: 30px 0;">
                <h2 style="color: #1e293b; font-size: 20px; font-weight: 600; margin: 0 0 15px 0;">Te mantendremos informado sobre:</h2>
                <ul style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0; padding-left: 20px;">
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Nuevos artículos y contenido educativo</strong> - Recursos actualizados constantemente</li>
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Eventos y webinars exclusivos</strong> - Oportunidades de aprendizaje</li>
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Actualizaciones importantes del sistema</strong> - Nuevas funcionalidades y mejoras</li>
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Ofertas y promociones especiales</strong> - Si aceptaste recibirlas</li>
                </ul>
            </div>
            
            <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0; text-align: center;">
                <a href="' . url('/nexus-academy') . '" style="display: inline-block; background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 16px; margin-bottom: 20px;">Visitar Nexus Academy</a>
            </div>
            
            <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0;">
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 20px 0;">Si tienes alguna pregunta o sugerencia, no dudes en contactarnos. ¡Esperamos que disfrutes de nuestro contenido!</p>
                <p style="color: #1e293b; font-size: 16px; line-height: 1.8; margin: 0;">
                    <strong>Saludos cordiales,</strong><br>
                    <span style="color: #02AFC9; font-weight: 600;">El equipo de KIBI Educación</span>
                </p>
            </div>
        ';

        $emailData = [
            'subject' => '¡Bienvenido a KIBI Educación!',
            'content' => $content,
            'email' => $notifiable->email,
            'app_url' => $appUrl,
            'kibi_logo_url' => $kibiLogoBase64 ?: ($appUrl . '/nexus-academy-images/kibi-logo.webp'),
            'softlinkia_logo_url' => $softlinkiaLogoBase64 ?: ($appUrl . '/image/SoftLinkIA.png'),
        ];

        return (new MailMessage)
            ->subject('¡Bienvenido a KIBI Educación!')
            ->view('NexusAcademy.emails.template-base', $emailData);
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

