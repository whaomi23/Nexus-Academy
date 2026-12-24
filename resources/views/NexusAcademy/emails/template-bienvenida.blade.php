<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a Nexus Academy - Nexus Academy</title>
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
                            style="background:linear-gradient(135deg,#7C3AED,#A855F7); padding:30px 20px; color:#ffffff;">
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
                                👋 ¡Bienvenido a Nexus Academy!</h1>
                            <p
                                style="margin:8px 0 0; font-size:15px; text-align:center; color:#ffffff; opacity:0.95; font-family:Arial,Helvetica,sans-serif;">
                                Estamos emocionados de tenerte como parte de nuestra comunidad educativa</p>
                        </td>
                    </tr>

                    <!-- Mensaje de Bienvenida Principal -->
                    <tr>
                        <td style="padding:20px 20px 10px; font-family:Arial,Helvetica,sans-serif; color:#0f172a;">
                            <h2 style="margin:0; font-size:20px; color:#7C3AED;">🌟 Tu Aventura Educativa Comienza Aquí
                            </h2>
                            <p style="margin:8px 0 0; font-size:14px; color:#334155; line-height:1.6;">
                                Te damos la más cordial <b>bienvenida a Nexus Academy</b>, la plataforma que está revolucionando
                                la gestión escolar. Estamos aquí para acompañarte en cada paso y ayudarte a
                                <b>transformar
                                    la experiencia educativa</b> de tu institución. 🎓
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
                                        style="background:#fff; border-radius:8px; border-left:4px solid #7C3AED; padding:16px;">
                                        <h2 style="margin:0; color:#7C3AED; font-size:28px;">100+</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Instituciones</p>
                                    </td>
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #EC4899; padding:16px;">
                                        <h2 style="margin:0; color:#EC4899; font-size:28px;">50K+</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Estudiantes</p>
                                    </td>
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #F59E0B; padding:16px;">
                                        <h2 style="margin:0; color:#F59E0B; font-size:28px;">24/7</h2>
                                        <p style="margin:4px 0 0; font-size:12px; color:#64748b;">Soporte</p>
                                    </td>
                                    <td width="25%"
                                        style="background:#fff; border-radius:8px; border-left:4px solid #10B981; padding:16px;">
                                        <h2 style="margin:0; color:#10B981; font-size:28px;">100%</h2>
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
                                Descubre lo que Nexus Academy Tiene para Ti</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📚 Biblioteca Digital Completa</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Accede a libros digitales, materiales didácticos y recursos educativos
                                            ilimitados</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #EC4899; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🎮 Aprendizaje Interactivo</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Juegos educativos y actividades lúdicas que hacen el aprendizaje más
                                            divertido</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #F59E0B; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📊 Análisis Inteligente</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Dashboards con métricas y reportes que te ayudan a tomar mejores decisiones
                                        </div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #10B981; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            💬 Comunicación Eficiente</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Mantén a toda tu comunidad educativa conectada e informada en tiempo real
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🥽 Experiencia Inmersiva</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Explora el aprendizaje con realidad virtual y experiencias educativas únicas
                                        </div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #EC4899; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🔐 Seguridad Garantizada</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Tus datos y los de tu institución están protegidos con los más altos
                                            estándares</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Beneficios Clave -->
                    <tr>
                        <td style="padding:20px; background:linear-gradient(135deg,#7C3AED,#A855F7);">
                            <h2 style="margin:0 0 16px; font-size:22px; color:#ffffff; text-align:center;">💡 Por Qué
                                Elegir Nexus Academy</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Todo en Un Solo Lugar</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Gestiona académicos, administrativos, comunicaciones y recursos desde una
                                            sola plataforma</div>
                                    </td>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Fácil de Usar</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Interfaz intuitiva diseñada para que cualquier persona pueda utilizarla sin
                                            complicaciones</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Soporte Dedicado</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Nuestro equipo está disponible para ayudarte cuando lo necesites, sin
                                            importar la hora</div>
                                    </td>
                                    <td width="50%"
                                        style="background:rgba(255,255,255,0.15); border-radius:8px; padding:14px; border-left:4px solid #ffffff;">
                                        <div style="font-size:16px; color:#ffffff; font-weight:700; margin-bottom:6px;">
                                            ✓ Actualizaciones Constantes</div>
                                        <div style="font-size:13px; color:#ffffff; opacity:0.95; line-height:1.4;">
                                            Mejoras continuas y nuevas funcionalidades que se agregan regularmente</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- Características Avanzadas -->
                    <tr>
                        <td style="padding:20px; background:#ffffff;">
                            <h2 style="margin:0 0 16px; font-size:20px; color:#7C3AED; text-align:center;">🚀
                                Comienza a Explorar</h2>
                            <table width="100%" cellpadding="20" cellspacing="0" border="0">
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📈 Reportes Personalizados</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Genera reportes detallados sobre el rendimiento académico y administrativo
                                        </div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #EC4899; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📅 Calendario Integrado</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Organiza eventos, actividades y fechas importantes de manera centralizada
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #F59E0B; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            💳 Gestión Financiera</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Controla pagos, facturación y finanzas escolares de forma automatizada</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #10B981; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            👥 Gestión de Usuarios</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Administra estudiantes, docentes y personal con roles y permisos
                                            personalizados</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #7C3AED; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            🎯 Evaluaciones Automáticas</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Crea y califica evaluaciones de manera rápida y eficiente</div>
                                    </td>
                                    <td width="50%"
                                        style="background:#f8fafc; border-radius:8px; border-left:4px solid #EC4899; padding:14px;">
                                        <div style="font-size:16px; color:#7C3AED; font-weight:700; margin-bottom:6px;">
                                            📱 App Móvil</div>
                                        <div style="font-size:13px; color:#475569; line-height:1.4;">
                                            Accede a Nexus Academy desde tu smartphone o tablet, estés donde estés</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- CTA -->
                    <tr>
                        <td align="center" style="padding:20px;">
                            <a href="{{ ($app_url ?? url('/')) . '/nexus-academy' }}"
                                style="background:linear-gradient(135deg,#7C3AED,#A855F7); color:#fff; text-decoration:none; padding:14px 28px; border-radius:8px; font-size:16px; display:inline-block; font-weight:700; font-family:Arial,Helvetica,sans-serif;">
                                🚀 Comenzar con Nexus Academy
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
                                                style="color:#7C3AED; text-decoration:none;">soporte@nexus_academy.edu.mx</a>
                                        </div>
                                        <div>
                                            <a href="{{ ($app_url ?? url('/')) . '/#contacto' }}"
                                                style="color:#7C3AED; text-decoration:none; font-weight:600;">
                                                Solicitar una demo →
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