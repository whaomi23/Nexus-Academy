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
                <h1 style="color: #1e293b; font-size: 28px; font-weight: 700; margin: 0 0 20px 0; line-height: 1.3;">Actualizaciones de KIBI Educación 📚</h1>
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">¡Hola de nuevo!</p>
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">Esperamos que estés disfrutando de nuestro contenido educativo. Te queremos mantener al día con las últimas novedades.</p>
            </div>
            
            <div style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-left: 4px solid #02AFC9; padding: 25px; border-radius: 8px; margin: 30px 0;">
                <h2 style="color: #1e293b; font-size: 20px; font-weight: 600; margin: 0 0 15px 0;">Últimas novedades:</h2>
                <ul style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0; padding-left: 20px;">
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Nuevos artículos y recursos educativos</strong> - Contenido actualizado disponible</li>
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Próximos eventos y webinars</strong> - Oportunidades de aprendizaje</li>
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Mejoras y actualizaciones de la plataforma</strong> - Nuevas funcionalidades</li>
                    <li style="margin-bottom: 10px;"><strong style="color: #02AFC9;">Contenido exclusivo para suscriptores</strong> - Recursos especiales</li>
                </ul>
            </div>
            
            <div style="background: #f8fafc; padding: 25px; border-radius: 8px; margin: 30px 0;">
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 15px 0;">No te pierdas nuestras últimas publicaciones y mantente actualizado con las tendencias educativas.</p>
            </div>
            
            <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0; text-align: center;">
                <a href="' . url('/nexus-academy/articulos') . '" style="display: inline-block; background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 16px; margin-bottom: 20px;">Explorar Contenido</a>
            </div>
            
            <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0;">
                <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 20px 0;">Si tienes alguna sugerencia o pregunta, estamos aquí para ayudarte.</p>
                <p style="color: #1e293b; font-size: 16px; line-height: 1.8; margin: 0;">
                    <strong>Saludos cordiales,</strong><br>
                    <span style="color: #02AFC9; font-weight: 600;">El equipo de KIBI Educación</span>
                </p>
            </div>
        ';

        $emailData = [
            'subject' => 'Actualizaciones de KIBI Educación',
            'content' => $content,
            'email' => $notifiable->email,
            'app_url' => $appUrl,
            'kibi_logo_url' => $kibiLogoBase64 ?: ($appUrl . '/nexus-academy-images/kibi-logo.webp'),
            'softlinkia_logo_url' => $softlinkiaLogoBase64 ?: ($appUrl . '/image/SoftLinkIA.png'),
        ];

        return (new MailMessage)
            ->subject('Actualizaciones de KIBI Educación')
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

