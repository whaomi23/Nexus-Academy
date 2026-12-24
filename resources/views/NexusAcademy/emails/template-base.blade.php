<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? 'Nexus Academy Educación' }}</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {font-family: Arial, sans-serif !important;}
    </style>
    <![endif]-->
    <style type="text/css">
        /* Reset y estilos base */
        body,
        table,
        td,
        p,
        a,
        li,
        blockquote {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            outline: none;
            text-decoration: none;
            max-width: 100%;
            height: auto;
        }

        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                max-width: 100% !important;
            }

            .two-col td {
                width: 100% !important;
                display: block !important;
                padding-bottom: 12px !important;
            }

            .three-col td {
                width: 100% !important;
                display: block !important;
                padding-bottom: 12px !important;
            }

            .mobile-padding {
                padding: 15px 10px !important;
            }

            .mobile-text {
                font-size: 14px !important;
            }

            .mobile-h1 {
                font-size: 20px !important;
            }

            .mobile-h2 {
                font-size: 18px !important;
            }
        }
    </style>
</head>

<body
    style="margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; background-color: #f4f6f8; width: 100% !important; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;">
    <!-- Container principal -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
        style="background-color: #f4f6f8;">
        <tr>
            <td align="center" style="padding: 20px 10px;">
                <!-- Tarjeta principal -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600"
                    style="max-width: 600px; width: 100%; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">

                    <!-- Header Premium con logos -->
                    <tr>
                        <td class="mobile-padding"
                            style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 50%, #A855F7 100%); padding: 30px 20px; border-bottom: 3px solid rgba(255, 255, 255, 0.2);">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td align="left" style="vertical-align: middle; width: 40%;">
                                        <a href="{{ ($app_url ?? url('/')) }}/nexus-academy"
                                            style="text-decoration: none; display: inline-block;">
                                            <img src="{{ $kibi_logo_url ?? ($app_url ?? url('/')) . '/nexus-academy-images/kibi-logo.webp' }}"
                                                alt="Nexus Academy Educación"
                                                style="max-width: 100%; width: 160px; height: auto; display: block; filter: brightness(0) invert(1);"
                                                width="160">
                                        </a>
                                    </td>
                                    <td align="center" style="vertical-align: middle; width: 20%;">
                                        <div
                                            style="font-size: 10px; color: rgba(255, 255, 255, 0.95); font-weight: 600; text-align: center; letter-spacing: 0.8px;">
                                            Hecho por</div>
                                    </td>
                                    <td align="right" style="vertical-align: middle; width: 40%;">
                                        <a href="https://softlinkia.com" target="_blank"
                                            style="text-decoration: none; display: inline-block;">
                                            <img src="{{ $softlinkia_logo_url ?? ($app_url ?? url('/')) . '/image/Nexus Academy.png' }}"
                                                alt="Nexus Academy"
                                                style="max-width: 100%; width: 80px; height: auto; display: block; margin-left: auto;"
                                                width="80">
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Contenido dinámico principal -->
                    <tr>
                        <td class="mobile-padding" style="padding: 30px 20px; background: #ffffff;">
                            <div
                                style="color: #1e293b; font-size: 15px; line-height: 1.7; font-weight: 400; font-family: Arial, Helvetica, sans-serif;">
                                {!! $content ?? '' !!}
                            </div>
                        </td>
                    </tr>

                    <!-- Sección de Novedades y Actualizaciones -->
                    <tr>
                        <td style="padding: 20px; background: #f8fafc;">
                            <h2 style="margin: 0 0 16px; font-size: 20px; color: #6366F1; text-align: center; font-family: Arial, Helvetica, sans-serif; font-weight: 700;"
                                class="mobile-h2">
                                📢 Novedades y Actualizaciones
                            </h2>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                class="two-col">
                                <tr>
                                    <td width="50%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: #ffffff; border-radius: 8px; border-left: 4px solid #6366F1; padding: 16px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 16px; color: #6366F1; font-weight: 700; margin-bottom: 8px; font-family: Arial, Helvetica, sans-serif;">
                                                        🔄 Últimas Mejoras
                                                    </div>
                                                    <div
                                                        style="font-size: 13px; color: #475569; line-height: 1.5; font-family: Arial, Helvetica, sans-serif;">
                                                        Mantente al día con las nuevas funcionalidades y mejoras que
                                                        agregamos regularmente
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: #ffffff; border-radius: 8px; border-left: 4px solid #8B5CF6; padding: 16px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 16px; color: #6366F1; font-weight: 700; margin-bottom: 8px; font-family: Arial, Helvetica, sans-serif;">
                                                        📰 Noticias Importantes
                                                    </div>
                                                    <div
                                                        style="font-size: 13px; color: #475569; line-height: 1.5; font-family: Arial, Helvetica, sans-serif;">
                                                        Información relevante sobre eventos, capacitaciones y anuncios
                                                        de la plataforma
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Sección de Recursos y Ayuda -->
                    <tr>
                        <td style="padding: 20px; background: #ffffff;">
                            <h2 style="margin: 0 0 16px; font-size: 20px; color: #6366F1; text-align: center; font-family: Arial, Helvetica, sans-serif; font-weight: 700;"
                                class="mobile-h2">
                                📚 Recursos y Documentación
                            </h2>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                class="three-col">
                                <tr>
                                    <td width="33.33%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: #f8fafc; border-radius: 8px; border-left: 4px solid #6366F1; padding: 14px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 15px; color: #6366F1; font-weight: 700; margin-bottom: 6px; font-family: Arial, Helvetica, sans-serif;">
                                                        📖 Guías
                                                    </div>
                                                    <div
                                                        style="font-size: 12px; color: #64748b; line-height: 1.4; font-family: Arial, Helvetica, sans-serif;">
                                                        Documentación completa y guías paso a paso
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="33.33%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: #f8fafc; border-radius: 8px; border-left: 4px solid #8B5CF6; padding: 14px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 15px; color: #6366F1; font-weight: 700; margin-bottom: 6px; font-family: Arial, Helvetica, sans-serif;">
                                                        🎥 Videos
                                                    </div>
                                                    <div
                                                        style="font-size: 12px; color: #64748b; line-height: 1.4; font-family: Arial, Helvetica, sans-serif;">
                                                        Tutoriales en video y webinars grabados
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="33.33%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: #f8fafc; border-radius: 8px; border-left: 4px solid #A855F7; padding: 14px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 15px; color: #6366F1; font-weight: 700; margin-bottom: 6px; font-family: Arial, Helvetica, sans-serif;">
                                                        ❓ FAQ
                                                    </div>
                                                    <div
                                                        style="font-size: 12px; color: #64748b; line-height: 1.4; font-family: Arial, Helvetica, sans-serif;">
                                                        Preguntas frecuentes y respuestas rápidas
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Sección de Tips y Mejores Prácticas -->
                    <tr>
                        <td style="padding: 20px; background: linear-gradient(135deg, #6366F1, #8B5CF6);">
                            <h2 style="margin: 0 0 16px; font-size: 22px; color: #ffffff; text-align: center; font-family: Arial, Helvetica, sans-serif; font-weight: 700;"
                                class="mobile-h2">
                                💡 Tips y Mejores Prácticas
                            </h2>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                class="two-col">
                                <tr>
                                    <td width="50%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: rgba(255,255,255,0.15); border-radius: 8px; border-left: 4px solid #ffffff; padding: 14px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 16px; color: #ffffff; font-weight: 700; margin-bottom: 6px; font-family: Arial, Helvetica, sans-serif;">
                                                        ⚡ Optimización
                                                    </div>
                                                    <div
                                                        style="font-size: 13px; color: #ffffff; opacity: 0.95; line-height: 1.4; font-family: Arial, Helvetica, sans-serif;">
                                                        Aprende a aprovechar al máximo todas las funcionalidades de Nexus Academy
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="vertical-align: top; padding: 8px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: rgba(255,255,255,0.15); border-radius: 8px; border-left: 4px solid #ffffff; padding: 14px;">
                                            <tr>
                                                <td>
                                                    <div
                                                        style="font-size: 16px; color: #ffffff; font-weight: 700; margin-bottom: 6px; font-family: Arial, Helvetica, sans-serif;">
                                                        🎯 Eficiencia
                                                    </div>
                                                    <div
                                                        style="font-size: 13px; color: #ffffff; opacity: 0.95; line-height: 1.4; font-family: Arial, Helvetica, sans-serif;">
                                                        Descubre atajos y técnicas para trabajar más rápido
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer Premium -->
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); padding: 30px 20px; border-top: 2px solid #e2e8f0;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <!-- Enlaces de navegación -->
                                <tr>
                                    <td align="center" style="padding-bottom: 25px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%" class="two-col">
                                            <tr>
                                                <td align="center" width="33.33%" style="padding: 8px 4px;">
                                                    <a href="{{ url('/nexus-academy') }}"
                                                        style="color: #6366F1; text-decoration: none; font-size: 14px; font-weight: 600; display: block; font-family: Arial, Helvetica, sans-serif;">Inicio</a>
                                                </td>
                                                <td align="center" width="33.33%" style="padding: 8px 4px;">
                                                    <a href="{{ url('/nexus-academy/articulos') }}"
                                                        style="color: #6366F1; text-decoration: none; font-size: 14px; font-weight: 600; display: block; font-family: Arial, Helvetica, sans-serif;">Artículos</a>
                                                </td>
                                                <td align="center" width="33.33%" style="padding: 8px 4px;">
                                                    <a href="{{ url('/nexus-academy/contacto') }}"
                                                        style="color: #6366F1; text-decoration: none; font-size: 14px; font-weight: 600; display: block; font-family: Arial, Helvetica, sans-serif;">Contacto</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Copyright -->
                                <tr>
                                    <td align="center" style="padding-bottom: 20px;">
                                        <p
                                            style="margin: 0; color: #64748b; font-size: 13px; line-height: 1.6; font-weight: 500; font-family: Arial, Helvetica, sans-serif;">
                                            © {{ date('Y') }} <strong style="color: #1e293b;">Nexus Academy Educación</strong>.
                                            Todos los derechos reservados.
                                        </p>
                                    </td>
                                </tr>

                                <!-- Información del destinatario -->
                                <tr>
                                    <td align="center" style="padding-bottom: 25px;">
                                        <div
                                            style="background: #ffffff; border-radius: 8px; padding: 15px; border: 1px solid #e2e8f0;">
                                            <p
                                                style="margin: 0; color: #94a3b8; font-size: 12px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                Este correo fue enviado a <strong
                                                    style="color: #64748b;">{{ $email ?? '' }}</strong><br>
                                                Si no deseas recibir más correos, puedes <a href="#"
                                                    style="color: #6366F1; text-decoration: underline; font-weight: 600;">darte
                                                    de baja aquí</a>
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Redes sociales -->
                                <tr>
                                    <td align="center" style="padding-top: 20px; border-top: 1px solid #e2e8f0;">
                                        <p
                                            style="margin: 0 0 15px 0; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-family: Arial, Helvetica, sans-serif;">
                                            Síguenos en</p>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td style="padding: 0 10px;">
                                                    <a href="#"
                                                        style="display: inline-block; background: #6366F1; border-radius: 50%; width: 40px; height: 40px; text-align: center; line-height: 40px;">
                                                        <span style="color: #ffffff; font-size: 18px;">f</span>
                                                    </a>
                                                </td>
                                                <td style="padding: 0 10px;">
                                                    <a href="#"
                                                        style="display: inline-block; background: #6366F1; border-radius: 50%; width: 40px; height: 40px; text-align: center; line-height: 40px;">
                                                        <span style="color: #ffffff; font-size: 18px;">t</span>
                                                    </a>
                                                </td>
                                                <td style="padding: 0 10px;">
                                                    <a href="#"
                                                        style="display: inline-block; background: #6366F1; border-radius: 50%; width: 40px; height: 40px; text-align: center; line-height: 40px;">
                                                        <span style="color: #ffffff; font-size: 18px;">in</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Marca Nexus Academy en el footer -->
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