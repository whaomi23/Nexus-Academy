<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento Nexus Academy - Nexus Academy</title>
    <style>
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                max-width: 100% !important;
            }

            .three-col td {
                width: 48% !important;
                display: inline-block !important;
                vertical-align: top !important;
                padding: 6px !important;
            }

            .benefits-table td {
                width: 100% !important;
                display: block !important;
                padding-bottom: 12px !important;
            }

            .card {
                padding: 12px !important;
            }

            .hide-mobile {
                display: none !important;
            }

            .stats-table td {
                width: 100% !important;
                display: block !important;
                padding-bottom: 16px !important;
            }
        }
    </style>
</head>

<body
    style="margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; background-color:#f4f6f8; color:#333; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">

    <!-- Contenedor principal -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center" style="padding:20px 10px;">
                <table width="600" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:600px; width:100%; background:#ffffff; border-radius:8px; overflow:hidden;">

                    <!-- Encabezado -->
                    <tr>
                        <td
                            style="background:linear-gradient(135deg,#F97316,#FB923C); padding:30px 20px; color:#ffffff;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" style="vertical-align:middle; width:40%;">
                                        <img src="{{ $kibi_logo_url ?? ($app_url ?? url('/')) . '/nexus-academy-images/kibi-logo.webp' }}"
                                            alt="Nexus Academy" width="160" height="40"
                                            style="display:block; border:0; outline:none; text-decoration:none; max-width:160px; height:auto; filter:brightness(0) invert(1);" />
                                    </td>
                                    <td align="center" style="vertical-align:middle; width:20%;">
                                        <div
                                            style="font-size:10px; color:#ffffff; opacity:0.9; text-align:center; font-family:Arial,Helvetica,sans-serif;">
                                            Hecho por</div>
                                    </td>
                                    <td align="right" style="vertical-align:middle; width:40%;">
                                        <img src="{{ $softlinkia_logo_url ?? ($app_url ?? url('/')) . '/image/Nexus Academy.png' }}"
                                            alt="Nexus Academy" width="80" height="40"
                                            style="display:block; margin-left:auto; border:0; outline:none; text-decoration:none; max-width:80px; height:auto;" />
                                    </td>
                                </tr>
                            </table>
                            <h1
                                style="margin:20px 0 0; font-size:24px; text-align:center; color:#ffffff; font-family:Arial,Helvetica,sans-serif;">
                                📊 Seguimiento de tu Experiencia</h1>
                            <p
                                style="margin:8px 0 0; font-size:15px; text-align:center; color:#ffffff; opacity:0.95; font-family:Arial,Helvetica,sans-serif;">
                                Queremos conocer tu opinión y mejorar contigo</p>
                        </td>
                    </tr>

                    <!-- Mensaje Principal -->
                    <tr>
                        <td
                            style="padding:20px 20px 10px; font-family:Arial,Helvetica,sans-serif; color:#0f172a; background:#ffffff;">
                            <h2
                                style="margin:0 0 12px; font-size:20px; color:#F97316; font-family:Arial,Helvetica,sans-serif; font-weight:700;">
                                💬 Tu Opinión Nos Importa</h2>
                            <p
                                style="margin:0; font-size:14px; color:#334155; line-height:1.6; font-family:Arial,Helvetica,sans-serif;">
                                Llevas tiempo usando Nexus Academy y queremos saber <b
                                    style="color:#0f172a; font-weight:700;">cómo ha sido tu experiencia</b>.
                                Tu feedback es fundamental para <b style="color:#0f172a; font-weight:700;">seguir
                                    mejorando</b> y ofrecerte el mejor servicio posible.
                                Comparte con nosotros tus impresiones y sugerencias. 🎯
                            </p>
                        </td>
                    </tr>

                    <!-- Contenido Dinámico del Mensaje -->
                    @if(isset($content) && !empty($content))
                    <tr>
                        <td style="padding:20px; font-family:Arial,Helvetica,sans-serif; color:#0f172a; background:#ffffff;">
                            <div style="font-size:14px; color:#334155; line-height:1.6;">
                                {!! $content !!}
                            </div>
                        </td>
                    </tr>
                    @endif

                    <!-- Métricas -->
                    <tr>
                        <td style="padding:20px; background:#f8fafc;">
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr align="center">
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #F97316; padding:16px;">
                                        <h2 style="margin:0; color:#F97316; font-size:28px;">100+</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Instituciones</p>
                                    </td>
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #FACC15; padding:16px;">
                                        <h2 style="margin:0; color:#FACC15; font-size:28px;">50K+</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Estudiantes</p>
                                    </td>
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #EF4444; padding:16px;">
                                        <h2 style="margin:0; color:#EF4444; font-size:28px;">24/7</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Soporte</p>
                                    </td>
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #84CC16; padding:16px;">
                                        <h2 style="margin:0; color:#84CC16; font-size:28px;">100%</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Digital</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Áreas de Feedback -->
                    <tr>
                        <td style="padding:20px; background:#ffffff;">
                            <h2 style="margin:0 0 16px; font-size:20px; color:#F97316; text-align:center;">✨
                                ¿En Qué Podemos Ayudarte?</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #F97316; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            ⭐ ¿Qué te Gusta Más?</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Cuéntanos qué funcionalidades de Nexus Academy disfrutas más y por qué</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            💡 ¿Qué Mejorarías?</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Comparte tus sugerencias para hacer Nexus Academy aún mejor para ti</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #EF4444; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            🐛 Reporta Problemas</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Si encuentras algún error o inconveniente, háznoslo saber</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #84CC16; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            📚 Contenido de Interés</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Dinos qué tipo de contenido o funcionalidades te gustaría ver</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #F97316; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            🎯 Experiencia General</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Comparte cómo ha sido tu experiencia general con la plataforma</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            🤝 Soporte y Ayuda</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            ¿Cómo ha sido tu experiencia con nuestro equipo de soporte?</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Beneficios de Compartir -->
                    <tr>
                        <td style="padding:20px; background:linear-gradient(135deg,#F97316,#FB923C);">
                            <h2 style="margin:0 0 16px; font-size:22px; color:#ffffff; text-align:center;">💡 Por Qué Tu
                                Feedback es Valioso</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Mejoras Reales</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Cada sugerencia nos ayuda a implementar mejoras que benefician a toda la
                                            comunidad</div>
                                    </td>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Desarrollo Enfocado</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Tu opinión guía nuestras decisiones sobre qué funcionalidades desarrollar
                                            primero</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Respuesta Rápida</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Revisamos cada comentario y trabajamos en soluciones de manera prioritaria
                                        </div>
                                    </td>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Comunidad Activa</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Juntos construimos una plataforma que realmente responde a las necesidades
                                            educativas</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- Formas de Contacto -->
                    <tr>
                        <td style="padding:20px; background:#ffffff;">
                            <h2 style="margin:0 0 16px; font-size:20px; color:#F97316; text-align:center;">📧
                                Comparte tu Opinión</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #F97316; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            📝 Formulario de Contacto</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Envía tus comentarios a través de nuestro formulario en línea</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            📧 Correo Directo</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Escríbenos directamente a soporte@nexus_academy.edu.mx</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #EF4444; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            💬 Chat en Vivo</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Conéctate con nuestro equipo de soporte en tiempo real</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #84CC16; padding:14px;">
                                        <div style="font-size:16px; color:#F97316; font-weight:700; margin-bottom:6px;">
                                            📞 Llamada Telefónica</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Agenda una llamada para una conversación más detallada</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- CTA -->
                    <tr>
                        <td align="center" style="padding:20px;">
                            <a href="{{ ($app_url ?? url('/')) . '/#contacto' }}"
                                style="background:linear-gradient(135deg,#F97316,#FB923C); color:#fff; text-decoration:none; padding:14px 28px; border-radius:8px; font-size:16px; display:inline-block; font-weight:700; font-family:Arial,Helvetica,sans-serif;">
                                💬 Enviar mi Feedback
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="background:#f1f5f9; padding:20px; font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#64748b;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" style="padding-bottom:16px;">
                                        <div
                                            style="margin-bottom:12px; font-weight:700; color:#0f172a; font-size:14px;">
                                            Contacto</div>
                                        <div style="margin-bottom:6px;">
                                            <strong style="color:#0f172a;">Soporte:</strong>
                                            <a href="mailto:soporte@nexus_academy.edu.mx"
                                                style="color:#F97316; text-decoration:none;">soporte@nexus_academy.edu.mx</a>
                                        </div>
                                        <div>
                                            <a href="{{ ($app_url ?? url('/')) . '/#contacto' }}"
                                                style="color:#F97316; text-decoration:none; font-weight:600;">
                                                Enviar feedback →
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center"
                                        style="padding-top: 20px; border-top: 1px solid #e2e8f0; background: #f1f5f9;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center"
                                                    style="padding-bottom: 10px; color: #94a3b8; font-size: 11px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                    Este correo es automático. Por favor no respondas a esta dirección.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center"
                                                    style="padding-bottom: 10px; color: #94a3b8; font-size: 11px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                    Desarrollado por © {{ date('Y') }} <a href="https://softlinkia.com"
                                                        target="_blank"
                                                        style="color: #7C3AED; text-decoration: none; font-weight: 600;">Nexus Academy</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center"
                                                    style="color: #94a3b8; font-size: 11px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                    Recibes este correo porque te suscribiste a nuestra comunidad.
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>

</html>