<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Academy Newsletter - Nexus Academy</title>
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
                        <td style="background:linear-gradient(135deg,#7C3AED,#7C3AED); padding:30px 20px; color:#ffffff;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" style="vertical-align:middle; width:40%;">
                                        <img src="{{ $kibi_logo_url ?? ($app_url ?? url('/')) . '/nexus-academy-images/kibi-logo.webp' }}"
                                            alt="Nexus Academy" width="160" height="40"
                                            style="display:block; border:0; outline:none; text-decoration:none; max-width:160px; height:auto; filter:brightness(0) invert(1);" />
                                    </td>
                                    <td align="center" style="vertical-align:middle; width:20%;">
                                        <div style="font-size:10px; color:#ffffff; opacity:0.9; text-align:center; font-family:Arial,Helvetica,sans-serif;">Hecho por</div>
                                    </td>
                                    <td align="right" style="vertical-align:middle; width:40%;">
                                        <img src="{{ $softlinkia_logo_url ?? ($app_url ?? url('/')) . '/image/Nexus Academy.png' }}"
                                            alt="Nexus Academy" width="80" height="40"
                                            style="display:block; margin-left:auto; border:0; outline:none; text-decoration:none; max-width:80px; height:auto;" />
                                    </td>
                                </tr>
                            </table>
                            <h1 style="margin:20px 0 0; font-size:24px; text-align:center; color:#ffffff; font-family:Arial,Helvetica,sans-serif;">🎉 ¡Ofertas Especiales en Nexus Academy!</h1>
                            <p style="margin:8px 0 0; font-size:15px; text-align:center; color:#ffffff; opacity:0.95; font-family:Arial,Helvetica,sans-serif;">Aprovecha nuestras promociones exclusivas y transforma tu institución educativa</p>
                        </td>
                    </tr>

                    <!-- Promoción Principal -->
                    <tr>
                        <td style="padding:20px 20px 10px; font-family:Arial,Helvetica,sans-serif; color:#0f172a; background:#ffffff;">
                            <h2 style="margin:0 0 12px; font-size:20px; color:#7C3AED; font-family:Arial,Helvetica,sans-serif; font-weight:700;">🎁 ¡Promoción Especial para Ti!</h2>
                            <p style="margin:0; font-size:14px; color:#334155; line-height:1.6; font-family:Arial,Helvetica,sans-serif;">
                                No te pierdas esta <b style="color:#0f172a; font-weight:700;">oportunidad única</b> de unirte a más de <b style="color:#0f172a; font-weight:700;">100 instituciones educativas</b>
                                que ya están transformando su gestión escolar con Nexus Academy. <b style="color:#0f172a; font-weight:700;">Ofertas limitadas por tiempo limitado 🚀</b>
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
                                    <td width="25%" style="background:#fff; border-radius:8px; border-left:4px solid #7C3AED; padding:16px;">
                                        <h2 style="margin:0; color:#7C3AED; font-size:28px;">100+</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Instituciones</p>
                                    </td>
                                    <td width="25%" style="background:#fff; border-radius:8px; border-left:4px solid #FACC15; padding:16px;">
                                        <h2 style="margin:0; color:#FACC15; font-size:28px;">50K+</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Estudiantes</p>
                                    </td>
                                    <td width="25%" style="background:#fff; border-radius:8px; border-left:4px solid #FACC15; padding:16px;">
                                        <h2 style="margin:0; color:#FACC15; font-size:28px;">24/7</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Soporte</p>
                                    </td>
                                    <td width="25%" style="background:#fff; border-radius:8px; border-left:4px solid #5B21B6; padding:16px;">
                                        <h2 style="margin:0; color:#5B21B6; font-size:28px;">100%</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Digital</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Funcionalidades Principales -->
                    <tr>
                        <td style="padding:20px; background:#ffffff;">
                            <h2 style="margin:0 0 16px; font-size:20px; color:#7C3AED; text-align:center;">✨
                                Funcionalidades Principales</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🎓 Gestión Académica</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Control completo de clases, calificaciones y evaluaciones</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🤖 Business Intelligence</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Dashboards y análisis de datos en tiempo real</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📱 Multiplataforma</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Acceso desde cualquier dispositivo, en cualquier momento</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #5B21B6; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            💬 Comunicación</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Mensajería y avisos directos a estudiantes y familias</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📚 Material Digital</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Biblioteca completa de recursos educativos</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🔒 Seguridad</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Protección de datos y privacidad garantizada</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Beneficios Clave -->
                    <tr>
                        <td style="padding:20px; background:linear-gradient(135deg,#7C3AED,#7C3AED);">
                            <h2 style="margin:0 0 16px; font-size:22px; color:#ffffff; text-align:center;">💡 Beneficios
                                Clave de Nexus Academy</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%" style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Eficiencia Total</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Sistema integral que simplifica la gestión escolar completa</div>
                                    </td>
                                    <td width="50%" style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Aprendizaje Mejorado</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Recursos interactivos que potencian el aprendizaje</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%" style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Comunicación Directa</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Conecta con estudiantes y familias de forma inmediata</div>
                                    </td>
                                    <td width="50%" style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Acceso Multiplataforma</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Disponible en cualquier dispositivo, en cualquier momento</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- Características Avanzadas -->
                    <tr>
                        <td style="padding:20px; background:#ffffff;">
                            <h2 style="margin:0 0 16px; font-size:20px; color:#7C3AED; text-align:center;">🎯
                                Características Avanzadas</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📊 Dashboards Personalizados</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Visualiza datos clave en tiempo real</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🎮 Juegos Educativos</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Aprendizaje lúdico e interactivo</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🥽 Experiencia VR</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Inmersión educativa con realidad virtual</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #5B21B6; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            💳 Gestión de Pagos</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Control completo de pagos y facturación</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📅 Calendario Académico</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Organización de eventos y actividades</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #FACC15; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📋 Reportes Automáticos</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Generación automática de reportes</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Planes Disponibles -->
                    <tr>
                        <td style="padding:20px; background:#f8fafc;">
                            <h2 style="margin:0 0 16px; font-size:20px; color:#7C3AED; text-align:center;">💰 Planes
                                Disponibles</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%" style="vertical-align:top;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                            style="background:linear-gradient(135deg,#7C3AED,#7C3AED); border-radius:8px; overflow:hidden; position:relative;">
                                            <tr>
                                                <td style="padding:16px; text-align:center;">
                                                    <div
                                                        style="position:absolute; top:8px; right:8px; background:#ffffff; color:#7C3AED; padding:4px 8px; border-radius:12px; font-size:9px; font-weight:700; font-family:Arial,Helvetica,sans-serif;">
                                                        BÁSICO</div>
                                                    <div
                                                        style="font-family:Arial,Helvetica,sans-serif; font-size:18px; color:#ffffff; font-weight:700; margin-bottom:8px; margin-top:8px;">
                                                        PROFESSIONAL</div>
                                                    <div
                                                        style="font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#ffffff; opacity:0.9; margin-bottom:12px;">
                                                        Ideal para instituciones medianas</div>
                                                    <div
                                                        style="font-family:Arial,Helvetica,sans-serif; font-size:11px; color:#ffffff; opacity:0.85; line-height:1.6; text-align:left; background:rgba(255,255,255,0.1); padding:12px; border-radius:6px;">
                                                        • Hasta 25 usuarios<br>
                                                        • 100GB almacenamiento<br>
                                                        • Dashboards avanzados<br>
                                                        • Soporte prioritario
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="vertical-align:top;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                            style="background:linear-gradient(135deg,#FACC15,#F8D866); border-radius:8px; overflow:hidden; position:relative;">
                                            <tr>
                                                <td style="padding:16px; text-align:center;">
                                                    <div
                                                        style="position:absolute; top:8px; right:8px; background:#ffffff; color:#FACC15; padding:4px 8px; border-radius:12px; font-size:9px; font-weight:700; font-family:Arial,Helvetica,sans-serif;">
                                                        ⭐ MÁS VENDIDO</div>
                                                    <div
                                                        style="font-family:Arial,Helvetica,sans-serif; font-size:18px; color:#1a1a1a; font-weight:700; margin-bottom:8px; margin-top:8px;">
                                                        ULTIMATE</div>
                                                    <div
                                                        style="font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#1a1a1a; opacity:0.9; margin-bottom:12px;">
                                                        Solución completa</div>
                                                    <div
                                                        style="font-family:Arial,Helvetica,sans-serif; font-size:11px; color:#1a1a1a; opacity:0.85; line-height:1.6; text-align:left; background:rgba(255,255,255,0.3); padding:12px; border-radius:6px;">
                                                        • Usuarios ilimitados<br>
                                                        • 1TB almacenamiento<br>
                                                        • Dashboards personalizados<br>
                                                        • Soporte 24/7 dedicado
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- CTA -->
                    <tr>
                        <td align="center" style="padding:20px;">
                            <a href="{{ ($app_url ?? url('/')) . '/nexus-academy' }}"
                                style="background:linear-gradient(135deg,#7C3AED,#7C3AED); color:#fff; text-decoration:none; padding:14px 28px; border-radius:8px; font-size:16px; display:inline-block; font-weight:700; font-family:Arial,Helvetica,sans-serif;">
                                🌟 Entrar a Nexus Academy
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f5f9; padding:20px; font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#64748b;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" style="padding-bottom:16px;">
                                        <div style="margin-bottom:12px; font-weight:700; color:#0f172a; font-size:14px;">
                                            Contacto</div>
                                        <div style="margin-bottom:6px;">
                                            <strong style="color:#0f172a;">Soporte:</strong>
                                            <a href="mailto:soporte@nexus_academy.edu.mx" style="color:#7C3AED; text-decoration:none;">soporte@nexus_academy.edu.mx</a>
                                        </div>
                                        <div>
                                            <a href="{{ ($app_url ?? url('/')) . '/#contacto' }}" style="color:#7C3AED; text-decoration:none; font-weight:600;">
                                                Solicitar una demo →
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding-top: 20px; border-top: 1px solid #e2e8f0; background: #f1f5f9;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" style="padding-bottom: 10px; color: #94a3b8; font-size: 11px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                    Este correo es automático. Por favor no respondas a esta dirección.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center" style="padding-bottom: 10px; color: #94a3b8; font-size: 11px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
                                                    Desarrollado por © {{ date('Y') }} <a href="https://softlinkia.com" target="_blank" style="color: #7C3AED; text-decoration: none; font-weight: 600;">Nexus Academy</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center" style="color: #94a3b8; font-size: 11px; line-height: 1.6; font-family: Arial, Helvetica, sans-serif;">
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
</html>