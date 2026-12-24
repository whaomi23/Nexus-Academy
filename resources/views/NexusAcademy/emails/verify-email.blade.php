<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Verifica tu correo electrónico - Nexus Academy Educación</title>
</head>

<body
    style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f7fa; width: 100% !important;">

    <!-- Container principal -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
        style="background-color: #f5f7fa;">
        <tr>
            <td align="center" style="padding: 40px 15px;">

                <!-- Tarjeta principal con ancho de 900px -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="900"
                    style="background: #ffffff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08); overflow: hidden; max-width: 900px; width: 100%; margin: 0 auto;">

                    <!-- Header con diseño premium -->
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%); padding: 60px 80px; text-align: center;">

                            <!-- Logo Nexus Academy -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center"
                                style="margin-bottom: 25px;">
                                <tr>
                                    <td
                                        style="background: rgba(255, 255, 255, 0.2); border-radius: 14px; padding: 12px; width: 70px; height: 70px; text-align: center;">
                                        <span
                                            style="color: #ffffff; font-size: 32px; font-weight: 900; line-height: 46px;">K</span>
                                    </td>
                                </tr>
                            </table>

                            <!-- Título -->
                            <h1
                                style="margin: 0 0 10px 0; padding: 0; color: #ffffff; font-size: 36px; font-weight: 800; letter-spacing: -0.5px; line-height: 1.2;">
                                ¡Bienvenido a Nexus Academy Educación!
                            </h1>
                            <p
                                style="margin: 0 0 20px 0; padding: 0; color: rgba(255, 255, 255, 0.95); font-size: 17px; font-weight: 500;">
                                Tu cuenta está lista, solo falta un paso
                            </p>

                            <!-- Badge decorativo -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center">
                                <tr>
                                    <td
                                        style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 20px; padding: 8px 20px;">
                                        <span
                                            style="color: #ffffff; font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">✨
                                            VERIFICACIÓN REQUERIDA</span>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Contenido principal con más padding horizontal -->
                    <tr>
                        <td style="padding: 50px 80px;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">

                                <!-- Saludo personalizado -->
                                <tr>
                                    <td style="padding-bottom: 30px;">
                                        <h2
                                            style="margin: 0; padding: 0; color: #1a202c; font-size: 26px; font-weight: 700; letter-spacing: -0.5px; line-height: 1.3;">
                                            Hola, <span style="color: #7C3AED;">{{ $userName }}{{ !empty($apellido_paterno) ? ' ' . $apellido_paterno : '' }}{{ !empty($apellido_materno) ? ' ' . $apellido_materno : '' }}</span> 👋
                                        </h2>
                                    </td>
                                </tr>

                                <!-- Mensaje principal -->
                                <tr>
                                    <td style="padding-bottom: 30px;">
                                        <p
                                            style="margin: 0 0 16px 0; padding: 0; color: #4a5568; font-size: 17px; line-height: 1.7; font-weight: 400;">
                                            Estamos <strong
                                                style="color: #1a202c; font-weight: 600;">emocionados</strong> de
                                            tenerte en nuestra plataforma educativa. Tu cuenta ha sido
                                            creada exitosamente y estás a un paso de comenzar tu viaje de aprendizaje.
                                        </p>
                                        <p
                                            style="margin: 0; padding: 0; color: #4a5568; font-size: 17px; line-height: 1.7; font-weight: 400;">
                                            Para comenzar a disfrutar de todos nuestros cursos, artículos educativos y funcionalidades, necesitamos
                                            confirmar tu identidad. Es rápido y seguro.
                                        </p>
                                    </td>
                                </tr>

                                <!-- Características en grid horizontal -->
                                <tr>
                                    <td style="padding-bottom: 35px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%">
                                            <tr>
                                                <!-- Feature 1 -->
                                                <td width="32%" style="padding-right: 12px;" valign="top">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%"
                                                        style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 12px; border: 1px solid #bae6fd;">
                                                        <tr>
                                                            <td style="padding: 25px 20px; text-align: center;">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0" width="100%">
                                                                    <tr>
                                                                        <td
                                                                            style="font-size: 36px; padding-bottom: 10px;">
                                                                            🎓</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="color: #0c4a6e; font-size: 14px; font-weight: 600; line-height: 1.4;">
                                                                            Cursos y contenido educativo</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <!-- Feature 2 -->
                                                <td width="32%" style="padding: 0 6px;" valign="top">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%"
                                                        style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 12px; border: 1px solid #bbf7d0;">
                                                        <tr>
                                                            <td style="padding: 25px 20px; text-align: center;">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0" width="100%">
                                                                    <tr>
                                                                        <td
                                                                            style="font-size: 36px; padding-bottom: 10px;">
                                                                            📚</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="color: #14532d; font-size: 14px; font-weight: 600; line-height: 1.4;">
                                                                            Seguimiento de progreso</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <!-- Feature 3 -->
                                                <td width="32%" style="padding-left: 12px;" valign="top">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%"
                                                        style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 12px; border: 1px solid #fcd34d;">
                                                        <tr>
                                                            <td style="padding: 25px 20px; text-align: center;">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0" width="100%">
                                                                    <tr>
                                                                        <td
                                                                            style="font-size: 36px; padding-bottom: 10px;">
                                                                            🏆</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="color: #78350f; font-size: 14px; font-weight: 600; line-height: 1.4;">
                                                                            Certificados y logros</td>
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

                                <!-- Timer card premium -->
                                <tr>
                                    <td style="padding-bottom: 35px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); border-radius: 14px; border: 2px solid #fed7aa;">
                                            <tr>
                                                <td style="padding: 25px 30px;">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%">
                                                        <tr>
                                                            <td width="60" valign="middle">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0">
                                                                    <tr>
                                                                        <td
                                                                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #fb923c 0%, #f97316 100%); border-radius: 12px; text-align: center; vertical-align: middle;">
                                                                            <span
                                                                                style="font-size: 26px; line-height: 50px;">⏰</span>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td valign="middle" style="padding-left: 20px;">
                                                                <p
                                                                    style="margin: 0 0 6px 0; padding: 0; color: #7c2d12; font-size: 17px; font-weight: 700;">
                                                                    Enlace de verificación temporal
                                                                </p>
                                                                <p
                                                                    style="margin: 0; padding: 0; color: #9a3412; font-size: 15px; line-height: 1.5;">
                                                                    Este enlace expirará automáticamente en <strong
                                                                        style="color: #7c2d12;">60 minutos</strong> para
                                                                    proteger tu cuenta.
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Botón de verificación premium -->
                                <tr>
                                    <td align="center" style="padding-bottom: 35px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td align="center"
                                                    style="border-radius: 14px; background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%); box-shadow: 0 8px 24px rgba(2, 175, 201, 0.35);">
                                                    <a href="{{ $verificationUrl }}" target="_blank"
                                                        style="display: inline-block; padding: 20px 70px; color: #ffffff; text-decoration: none; font-size: 18px; font-weight: 700; letter-spacing: 0.3px; border-radius: 14px;">
                                                        ✓ Verificar mi cuenta ahora
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                        <p
                                            style="margin: 16px 0 0 0; padding: 0; color: #718096; font-size: 14px; font-style: italic;">
                                            Proceso de verificación en un solo clic
                                        </p>
                                    </td>
                                </tr>

                                <!-- Separador elegante -->
                                <tr>
                                    <td style="padding: 35px 0;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%">
                                            <tr>
                                                <td width="44%" style="border-top: 2px solid #e2e8f0;"></td>
                                                <td width="12%" align="center" valign="middle">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" align="center">
                                                        <tr>
                                                            <td
                                                                style="background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%); width: 40px; height: 40px; border-radius: 50%; text-align: center; vertical-align: middle;">
                                                                <span
                                                                    style="color: #ffffff; font-size: 16px; font-weight: 700; line-height: 40px;">o</span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td width="44%" style="border-top: 2px solid #e2e8f0;"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Enlace manual mejorado -->
                                <tr>
                                    <td style="padding-bottom: 35px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: #fafbfc; border: 2px solid #e2e8f0; border-radius: 14px;">
                                            <tr>
                                                <td style="padding: 28px 32px;">
                                                    <p
                                                        style="margin: 0 0 12px 0; padding: 0; color: #2d3748; font-size: 16px; font-weight: 700;">
                                                        🔗 Método alternativo de verificación
                                                    </p>
                                                    <p
                                                        style="margin: 0 0 16px 0; padding: 0; color: #718096; font-size: 15px; line-height: 1.6;">
                                                        Si el botón no funciona, copia y pega este enlace en tu
                                                        navegador:
                                                    </p>
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%"
                                                        style="background: #ffffff; border-radius: 10px; border: 2px dashed #cbd5e0;">
                                                        <tr>
                                                            <td style="padding: 16px 20px;">
                                                                <p
                                                                    style="margin: 0; padding: 0; color: #5B21B6; font-size: 13px; word-break: break-all; font-family: 'Courier New', Courier, monospace; line-height: 1.7; font-weight: 500;">
                                                                    {{ $verificationUrl }}
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Card de seguridad premium -->
                                <tr>
                                    <td style="padding-bottom: 30px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%"
                                            style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-radius: 14px; border-left: 5px solid #ef4444;">
                                            <tr>
                                                <td style="padding: 28px 32px;">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%">
                                                        <tr>
                                                            <td width="54" valign="top">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0">
                                                                    <tr>
                                                                        <td
                                                                            style="width: 46px; height: 46px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 10px; text-align: center; vertical-align: middle;">
                                                                            <span
                                                                                style="font-size: 24px; line-height: 46px;">🛡️</span>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td valign="top" style="padding-left: 16px;">
                                                                <p
                                                                    style="margin: 0 0 16px 0; padding: 0; color: #7f1d1d; font-size: 17px; font-weight: 700;">
                                                                    Información de seguridad importante
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </table>

                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0" width="100%" style="margin-top: 12px;">
                                                        <tr>
                                                            <td width="28" valign="top" style="padding-top: 2px;">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0">
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20px; height: 20px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 50%; text-align: center; vertical-align: middle;">
                                                                            <span
                                                                                style="color: #ffffff; font-size: 10px; font-weight: 700; line-height: 20px;">✓</span>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td valign="top" style="padding-left: 10px;">
                                                                <p
                                                                    style="margin: 0 0 14px 0; padding: 0; color: #991b1b; font-size: 15px; line-height: 1.6;">
                                                                    Este enlace expirará el <strong
                                                                        style="color: #7f1d1d;">{{ $expiresAt }}</strong>
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="28" valign="top" style="padding-top: 2px;">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0">
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20px; height: 20px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 50%; text-align: center; vertical-align: middle;">
                                                                            <span
                                                                                style="color: #ffffff; font-size: 10px; font-weight: 700; line-height: 20px;">✓</span>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td valign="top" style="padding-left: 10px;">
                                                                <p
                                                                    style="margin: 0 0 14px 0; padding: 0; color: #991b1b; font-size: 15px; line-height: 1.6;">
                                                                    Si no solicitaste esta verificación, ignora este
                                                                    correo
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="28" valign="top" style="padding-top: 2px;">
                                                                <table role="presentation" cellspacing="0"
                                                                    cellpadding="0" border="0">
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20px; height: 20px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 50%; text-align: center; vertical-align: middle;">
                                                                            <span
                                                                                style="color: #ffffff; font-size: 10px; font-weight: 700; line-height: 20px;">✓</span>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td valign="top" style="padding-left: 10px;">
                                                                <p
                                                                    style="margin: 0; padding: 0; color: #991b1b; font-size: 15px; line-height: 1.6;">
                                                                    Nunca compartas este enlace con terceros
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Mensaje de ayuda -->
                                <tr>
                                    <td style="padding-top: 20px; border-top: 1px solid #e2e8f0;">
                                        <p
                                            style="margin: 0; padding: 0; color: #718096; font-size: 15px; line-height: 1.7; text-align: center;">
                                            ¿Necesitas ayuda? Nuestro equipo está disponible 24/7<br>
                                            <a href="#"
                                                style="color: #7C3AED; text-decoration: none; font-weight: 600;">Contactar
                                                soporte →</a>
                                        </p>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Barra decorativa -->
                    <tr>
                        <td style="padding: 0;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td height="4"
                                        style="background: linear-gradient(90deg, #7C3AED 0%, #5B21B6 50%, #7C3AED 100%);">
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer con más padding -->
                    <tr>
                        <td style="background: #1a202c; padding: 45px 80px;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">

                                <!-- Logo y marca -->
                                <tr>
                                    <td align="center" style="padding-bottom: 25px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            align="center">
                                            <tr>
                                                <td valign="middle">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0">
                                                        <tr>
                                                            <td
                                                                style="background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%); width: 48px; height: 48px; border-radius: 12px; text-align: center; vertical-align: middle; border: 2px solid rgba(255, 255, 255, 0.1);">
                                                                <span
                                                                    style="font-size: 26px; font-weight: 900; color: #ffffff; line-height: 48px;">K</span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="padding-left: 15px; vertical-align: middle;">
                                                    <table role="presentation" cellspacing="0" cellpadding="0"
                                                        border="0">
                                                        <tr>
                                                            <td>
                                                                <p
                                                                    style="margin: 0 0 3px 0; padding: 0; color: #ffffff; font-size: 22px; font-weight: 800; letter-spacing: -0.5px; line-height: 1;">
                                                                    Nexus Academy
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <p
                                                                    style="margin: 0; padding: 0; color: #a0aec0; font-size: 12px; font-weight: 500; letter-spacing: 0.5px;">
                                                                    EDUCACIÓN
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Descripción -->
                                <tr>
                                    <td align="center" style="padding-bottom: 28px;">
                                        <p
                                            style="margin: 0 0 6px 0; padding: 0; color: #cbd5e0; font-size: 15px; line-height: 1.6; font-weight: 500;">
                                            Plataforma Educativa Integral
                                        </p>
                                        <p style="margin: 0; padding: 0; color: #718096; font-size: 13px;">
                                            Powered by <strong style="color: #a0aec0;">Nexus Academy</strong>
                                        </p>
                                    </td>
                                </tr>

                                <!-- Separador -->
                                <tr>
                                    <td style="padding: 22px 0;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            width="100%">
                                            <tr>
                                                <td height="1" style="background: #4a5568;"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Enlaces de navegación -->
                                <tr>
                                    <td align="center" style="padding-bottom: 25px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            align="center">
                                            <tr>
                                                <td style="padding: 0 15px;">
                                                    <a href="{{ route('nexus_academy.home') }}"
                                                        style="color: #7C3AED; text-decoration: none; font-size: 14px; font-weight: 600;">
                                                        🌐 Sitio Web
                                                    </a>
                                                </td>
                                                <td style="padding: 0 5px;">
                                                    <span style="color: #4a5568; font-size: 14px;">•</span>
                                                </td>
                                                <td style="padding: 0 15px;">
                                                    <a href="#"
                                                        style="color: #cbd5e0; text-decoration: none; font-size: 14px; font-weight: 500;">
                                                        💬 Soporte
                                                    </a>
                                                </td>
                                                <td style="padding: 0 5px;">
                                                    <span style="color: #4a5568; font-size: 14px;">•</span>
                                                </td>
                                                <td style="padding: 0 15px;">
                                                    <a href="#"
                                                        style="color: #cbd5e0; text-decoration: none; font-size: 14px; font-weight: 500;">
                                                        📄 Privacidad
                                                    </a>
                                                </td>
                                                <td style="padding: 0 5px;">
                                                    <span style="color: #4a5568; font-size: 14px;">•</span>
                                                </td>
                                                <td style="padding: 0 15px;">
                                                    <a href="#"
                                                        style="color: #cbd5e0; text-decoration: none; font-size: 14px; font-weight: 500;">
                                                        📋 Términos
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Redes sociales -->
                                <tr>
                                    <td align="center" style="padding-bottom: 25px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                            align="center">
                                            <tr>
                                                <td style="padding: 0 8px;">
                                                    <a href="#" style="text-decoration: none;">
                                                        <table role="presentation" cellspacing="0" cellpadding="0"
                                                            border="0">
                                                            <tr>
                                                                <td
                                                                    style="width: 36px; height: 36px; background: rgba(255, 255, 255, 0.1); border-radius: 8px; text-align: center; vertical-align: middle; border: 1px solid rgba(255, 255, 255, 0.1);">
                                                                    <span
                                                                        style="font-size: 16px; line-height: 36px;">🐦</span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </a>
                                                </td>
                                                <td style="padding: 0 8px;">
                                                    <a href="#" style="text-decoration: none;">
                                                        <table role="presentation" cellspacing="0" cellpadding="0"
                                                            border="0">
                                                            <tr>
                                                                <td
                                                                    style="width: 36px; height: 36px; background: rgba(255, 255, 255, 0.1); border-radius: 8px; text-align: center; vertical-align: middle; border: 1px solid rgba(255, 255, 255, 0.1);">
                                                                    <span
                                                                        style="font-size: 16px; line-height: 36px;">💼</span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </a>
                                                </td>
                                                <td style="padding: 0 8px;">
                                                    <a href="#" style="text-decoration: none;">
                                                        <table role="presentation" cellspacing="0" cellpadding="0"
                                                            border="0">
                                                            <tr>
                                                                <td
                                                                    style="width: 36px; height: 36px; background: rgba(255, 255, 255, 0.1); border-radius: 8px; text-align: center; vertical-align: middle; border: 1px solid rgba(255, 255, 255, 0.1);">
                                                                    <span
                                                                        style="font-size: 16px; line-height: 36px;">📸</span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Copyright y legal -->
                                <tr>
                                    <td align="center">
                                        <p
                                            style="margin: 0 0 8px 0; padding: 0; color: #a0aec0; font-size: 13px; line-height: 1.6;">
                                            © {{ date('Y') }} Nexus Academy. Todos los derechos reservados.
                                        </p>
                                        <p
                                            style="margin: 0; padding: 0; color: #718096; font-size: 12px; line-height: 1.5;">
                                            Este es un correo automático, por favor no respondas a este mensaje.
                                        </p>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                </table>

                <!-- Texto adicional fuera de la tarjeta -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="900"
                    style="max-width: 900px; width: 100%; margin: 0 auto;">
                    <tr>
                        <td align="center" style="padding: 30px 20px 20px 20px;">
                            <p
                                style="margin: 0 0 8px 0; padding: 0; color: #4a5568; font-size: 14px; line-height: 1.7;">
                                <strong>¿Tienes preguntas?</strong> Estamos aquí para ayudarte 24/7
                            </p>
                            <p style="margin: 0; padding: 0; color: #718096; font-size: 13px;">
                                Responde a este correo o visita nuestro centro de ayuda
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>

</html>