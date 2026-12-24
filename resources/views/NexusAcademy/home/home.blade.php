<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nexus Academy - Solución de Inteligencia de Negocios - Nexus Academy</title>
    <meta name="description" content="Transforma tus datos en decisiones inteligentes con Nexus Academy Business Intelligence. La plataforma más avanzada para análisis de datos empresariales.">

    <!-- Favicon -->



    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Atropos.js para efectos 3D parallax -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/atropos@1.0.2/atropos.css">
    <script src="https://cdn.jsdelivr.net/npm/atropos@1.0.2/atropos.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nexus_academy': {
                            'primary': '#7C3AED',
                            'secondary': '#FACC15',
                            'accent': '#5B21B6',
                            'highlight': '#FACC15'
                        }
                    }
                }
            }
        }
    </script>

           <!-- Fonts -->
           <link rel="preconnect" href="https://fonts.googleapis.com">
           <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
           <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

           <!-- Fuente Personalizada Piala -->
           <style>
               @font-face {
                   font-family: 'Piala';
                   src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-Regular.woff2') format('woff2'),
                        url('/nexus-academy-fonts/Piala/Web-TT/Piala-Regular.woff') format('woff'),
                        url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-Regular.otf') format('opentype'),
                        url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Regular.ttf') format('truetype');
                   font-weight: 400;
                   font-style: normal;
                   font-display: swap;
               }

               @font-face {
                   font-family: 'Piala';
                   src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-Italic.woff2') format('woff2'),
                        url('/nexus-academy-fonts/Piala/Web-TT/Piala-Italic.woff') format('woff'),
                        url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-Italic.otf') format('opentype'),
                        url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Italic.ttf') format('truetype');
                   font-weight: 400;
                   font-style: italic;
                   font-display: swap;
               }

               @font-face {
                   font-family: 'Piala Outline';
                   src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-Outline.woff2') format('woff2'),
                        url('/nexus-academy-fonts/Piala/Web-TT/Piala-Outline.woff') format('woff'),
                        url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-Outline.otf') format('opentype'),
                        url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Outline.ttf') format('truetype');
                   font-weight: 400;
                   font-style: normal;
                   font-display: swap;
               }

               @font-face {
                   font-family: 'Piala Outline';
                   src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-OutlineItalic.woff2') format('woff2'),
                        url('/nexus-academy-fonts/Piala/Web-TT/Piala-OutlineItalic.woff') format('woff'),
                        url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-OutlineItalic.otf') format('opentype'),
                        url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-OutlineItalic.ttf') format('truetype');
                   font-weight: 400;
                   font-style: italic;
                   font-display: swap;
               }
           </style>

    <!-- Styles -->
    <style>
        @include('NexusAcademy.home.components.styles.kibi-styles')
        @include('NexusAcademy.home.components.styles.piala-fonts')

    body.landing-page {
        --brand-ink: #080611;
        --brand-purple: #9b5de5;
        --brand-deep-purple: #221331;
        --brand-magenta: #e843b5;
        --brand-violet: #9b5de5;
        --brand-cyan: #22c8e8;
        --brand-gradient: linear-gradient(105deg, var(--brand-magenta) 0%, var(--brand-violet) 52%, var(--brand-cyan) 100%);
        background-color: var(--brand-ink) !important;
        color: #f8fafc;
    }

    body.landing-page img[src*="/nexus-academy-images/"] {
        filter: brightness(0) invert(1) drop-shadow(0 1px 3px rgba(76, 29, 149, 0.6));
    }

    body.landing-page section {
        padding-block: clamp(3rem, 6vw, 4.5rem) !important;
    }

    body.landing-page h1 {
        font-size: clamp(2rem, 4vw, 3.5rem) !important;
        line-height: 1.15;
    }

    body.landing-page h2 {
        font-size: clamp(1.6rem, 3vw, 2.5rem) !important;
        line-height: 1.2;
    }

    body.landing-page h3 {
        font-size: clamp(1.2rem, 2vw, 1.65rem) !important;
    }

    body.landing-page h5,
    body.landing-page h6 {
        font-size: clamp(1rem, 1.4vw, 1.2rem) !important;
    }

    body.landing-page section p {
        font-size: clamp(0.9rem, 1.1vw, 1.05rem) !important;
        line-height: 1.65;
    }

    body.landing-page [class*="floating-decorative-image"] {
        width: clamp(3rem, 7vw, 5.5rem) !important;
        height: clamp(3rem, 7vw, 5.5rem) !important;
    }

    body.landing-page #multimedia .landing-decoration {
        width: clamp(3rem, 5vw, 4.5rem) !important;
        height: clamp(3rem, 5vw, 4.5rem) !important;
    }

    body.landing-page .hero-floating-pincel,
    body.landing-page .hero-floating-sombrero {
        width: clamp(6rem, 10vw, 9rem) !important;
        height: clamp(6rem, 10vw, 9rem) !important;
    }

    body.landing-page .feature-hero-card {
        width: min(100%, 22rem) !important;
        height: auto !important;
        min-height: 14rem;
        padding: 1.5rem !important;
    }

    body.landing-page .feature-hero-card a > div:first-child {
        width: 6rem !important;
        height: 6rem !important;
        margin-bottom: 0.75rem !important;
    }

           /* Estilos modernos inspirados en Edifice */
           body {
               font-family: 'Piala', 'Inter', sans-serif;
           }

           h1, h2, h3, h4, h5, h6 {
               font-family: 'Piala', 'Poppins', sans-serif;
               font-weight: 600;
               letter-spacing: 0.05em;
           }

           /* Títulos principales con fuente outline para mayor impacto */
           .hero-title, .section-title {
               font-family: 'Piala Outline', 'Piala', sans-serif;
               font-weight: 400;
               letter-spacing: 0.05em;
           }

           /* Textos especiales con cursiva */
           .accent-text, .highlight-text {
               font-family: 'Piala', sans-serif;
               font-style: italic;
               letter-spacing: 0.05em;
           }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Animaciones suaves */
        * {
            transition: all 0.3s ease;
        }

        /* Efectos hover mejorados */
        .hover-lift:hover {
            transform: translateY(-2px);
        }

        /* Gradientes modernos */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Sombras modernas */
        .shadow-modern {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Botones modernos */
        .btn-modern {
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        /* Animaciones de scroll */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in {
            opacity: 0;
            transition: opacity 0.8s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scale-in.visible {
            opacity: 1;
            transform: scale(1);
        }

        /* Delay para animaciones escalonadas */
        .delay-100 {
            transition-delay: 0.1s;
        }

        .delay-200 {
            transition-delay: 0.2s;
        }

        .delay-300 {
            transition-delay: 0.3s;
        }

        .delay-400 {
            transition-delay: 0.4s;
        }

        .delay-500 {
            transition-delay: 0.5s;
        }

        @keyframes nexusGradientFlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        body.landing-page > section {
            background-color: var(--brand-ink) !important;
            background-image:
                radial-gradient(ellipse at 12% 0%, rgba(232, 67, 181, 0.16), transparent 38%),
                radial-gradient(ellipse at 92% 76%, rgba(34, 200, 232, 0.12), transparent 34%),
                linear-gradient(155deg, #080611 0%, #10091c 100%) !important;
            color: #f8fafc;
        }

        body.landing-page #main-header,
        body.landing-page #mobile-menu {
            background: rgba(8, 6, 17, 0.94) !important;
            border-color: rgba(232, 67, 181, 0.3) !important;
            box-shadow: 0 8px 30px rgba(3, 2, 10, 0.35);
        }

        body.landing-page #main-header a > span > span:first-child {
            background: var(--brand-gradient) !important;
            color: #fff !important;
        }

        body.landing-page #main-header a > span > span:last-child,
        body.landing-page > footer > div > div:first-child > div:first-child > span:last-child {
            background-image: var(--brand-gradient);
            background-size: 200% 200%;
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent !important;
            -webkit-text-fill-color: transparent;
            animation: nexusGradientFlow 8s ease-in-out infinite;
        }

        body.landing-page #main-header nav a:hover,
        body.landing-page #main-header .mobile-menu-link:hover {
            color: var(--brand-cyan) !important;
        }

        body.landing-page #main-header nav a > span {
            background: var(--brand-gradient) !important;
        }

        body.landing-page > section h1,
        body.landing-page > section h2 {
            background-image: var(--brand-gradient) !important;
            background-size: 220% 220%;
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent !important;
            -webkit-text-fill-color: transparent !important;
            animation: nexusGradientFlow 9s ease-in-out infinite;
        }

        body.landing-page > section h1 span,
        body.landing-page > section h2 span {
            background-image: var(--brand-gradient) !important;
            background-size: 220% 220%;
            background-clip: text !important;
            -webkit-background-clip: text !important;
            color: transparent !important;
            -webkit-text-fill-color: transparent !important;
            animation: nexusGradientFlow 9s ease-in-out infinite;
        }

        body.landing-page .feature-hero-card h1,
        body.landing-page .feature-hero-card h2,
        body.landing-page .feature-hero-card h3,
        body.landing-page .feature-hero-card h4,
        body.landing-page .feature-hero-card h5,
        body.landing-page .feature-hero-card p,
        body.landing-page .feature-hero-card span {
            background: none !important;
            color: #fff !important;
            -webkit-text-fill-color: #fff !important;
            animation: none;
        }

        body.landing-page .feature-hero-card,
        body.landing-page .bg-yellow-400,
        body.landing-page .bg-yellow-300 {
            background: var(--brand-gradient) !important;
            color: #fff !important;
        }

        body.landing-page .feature-hero-card {
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 18px 50px rgba(155, 93, 229, 0.24), 0 8px 30px rgba(34, 200, 232, 0.14);
        }

        body.landing-page [class*="text-yellow-"] {
            color: var(--brand-cyan) !important;
        }

        body.landing-page [class*="border-yellow-"] {
            border-color: rgba(232, 67, 181, 0.55) !important;
        }

        body.landing-page .hero-section button,
        body.landing-page .plan-button,
        body.landing-page #subscription-btn {
            background: var(--brand-gradient) !important;
            background-size: 220% 220% !important;
            color: #fff !important;
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 28px rgba(155, 93, 229, 0.28), 0 4px 18px rgba(34, 200, 232, 0.16);
            animation: nexusGradientFlow 7s ease-in-out infinite;
        }

        body.landing-page .professional-header,
        body.landing-page .professional-badge,
        body.landing-page .ultimate-header,
        body.landing-page .ultimate-badge {
            background: var(--brand-gradient) !important;
            color: #fff !important;
        }

        body.landing-page .ultimate-header h3 {
            background: var(--brand-gradient) !important;
            background-size: 220% 220% !important;
            background-clip: text !important;
            -webkit-background-clip: text !important;
            color: transparent !important;
            -webkit-text-fill-color: transparent !important;
            animation: nexusGradientFlow 7s ease-in-out infinite !important;
        }

        body.landing-page .ultimate-card-wrapper::before {
            background: var(--brand-gradient) !important;
        }

        body.landing-page .plan-card .feature-item[class*="from-amber-100"] {
            background: linear-gradient(105deg, rgba(232, 67, 181, 0.08), rgba(155, 93, 229, 0.08), rgba(34, 200, 232, 0.08)) !important;
            border-left-color: var(--brand-magenta) !important;
        }

        body.landing-page .hero-section img.hero-brand-art {
            filter: drop-shadow(0 0 20px rgba(232, 67, 181, 0.3)) drop-shadow(0 0 34px rgba(34, 200, 232, 0.2)) !important;
        }

        body.landing-page > footer {
            background-color: var(--brand-ink) !important;
            background-image:
                radial-gradient(ellipse at 12% 0%, rgba(232, 67, 181, 0.18), transparent 40%),
                radial-gradient(ellipse at 92% 80%, rgba(34, 200, 232, 0.14), transparent 36%) !important;
        }

        body.landing-page > footer .bg-yellow-400 {
            background: var(--brand-gradient) !important;
            color: #fff !important;
        }

        body.landing-page img[src*="/nexus-academy-images/"] {
            filter:
                brightness(0) invert(1)
                drop-shadow(0 0 6px rgba(232, 67, 181, 0.65))
                drop-shadow(0 0 13px rgba(34, 200, 232, 0.48));
        }

        body.landing-page svg [stroke="white"] {
            stroke: var(--brand-cyan) !important;
        }

        body.landing-page svg [fill="white"] {
            fill: var(--brand-magenta) !important;
        }

        body.landing-page svg[stroke="currentColor"],
        body.landing-page svg [stroke="currentColor"],
        body.landing-page svg[fill="currentColor"],
        body.landing-page svg [fill="currentColor"] {
            color: var(--brand-cyan) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            body.landing-page #main-header a > span > span:last-child,
            body.landing-page > footer > div > div:first-child > div:first-child > span:last-child,
            body.landing-page > section h1,
            body.landing-page > section h2,
            body.landing-page > section h1 span,
            body.landing-page > section h2 span,
            body.landing-page .hero-section button,
            body.landing-page .plan-button,
            body.landing-page #subscription-btn,
            body.landing-page .ultimate-header h3 {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="landing-page bg-white text-gray-900">
    <!-- Loader Component -->
    @include('NexusAcademy.home.components.loader')

    <!-- Header Moderno -->
    @include('NexusAcademy.home.components.modern-header')

    <!-- Modal de Formulario de Contacto -->
    @include('NexusAcademy.home.components.contact-form-modal')

    <!-- Hero Section Moderno -->
    @include('NexusAcademy.home.components.modern-hero')

    <!-- Sección Plataforma Nexus Academy -->
    @include('NexusAcademy.home.components.kibi-platform-section')

    <!-- Multimedia -->
    @include('NexusAcademy.home.components.multimedia-section')

    <!-- Funcionalidades Educativas -->
    @include('NexusAcademy.home.components.educational-features-section')

    <!-- Funcionalidades Administrativas -->
    @include('NexusAcademy.home.components.administrative-features-section')

    <!-- Experiencia Nexus Academy VR -->
    @include('NexusAcademy.home.components.kibi-vr-experience-section')

    <!-- Planes de Precios -->
    @include('NexusAcademy.home.components.pricing-plans-section')

    <!-- Sección de Contacto -->
    @include('NexusAcademy.home.components.contact-section')

    <!-- Footer Moderno -->
    @include('NexusAcademy.home.components.modern-footer')

    <!-- Botón flotante de WhatsApp -->
    @include('NexusAcademy.home.components.whatsapp-float')

           <!-- SweetAlert2 -->
           <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

           <!-- Scripts específicos de Nexus Academy -->
           @include('NexusAcademy.home.components.styles.scripts')

           <!-- Lluvia de Emojis -->
           <div id="emoji-rain-container" class="fixed inset-0 pointer-events-none z-10 overflow-hidden"></div>

           <script>
               // Lluvia de Emojis
               document.addEventListener('DOMContentLoaded', function() {
                   const emojis = ['😊', '😊', '🙂', '🎓', '🎓'];
                   const container = document.getElementById('emoji-rain-container');
                   let animationId;

                   function createEmoji() {
                       const emoji = document.createElement('div');
                       emoji.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                       emoji.style.position = 'absolute';
                       emoji.style.left = Math.random() * window.innerWidth + 'px';
                       emoji.style.top = '-50px';
                       emoji.style.fontSize = (Math.random() * 20 + 15) + 'px';
                       emoji.style.opacity = Math.random() * 0.8 + 0.2;
                       emoji.style.zIndex = '1000';
                       emoji.style.pointerEvents = 'none';
                       emoji.style.userSelect = 'none';

                       // Animación de caída
                       emoji.style.animation = `fall ${Math.random() * 3 + 2}s linear forwards`;

                       container.appendChild(emoji);

                       // Remover emoji después de la animación
                       setTimeout(() => {
                           if (emoji.parentNode) {
                               emoji.parentNode.removeChild(emoji);
                           }
                       }, 5000);
                   }

                   function startEmojiRain() {
                       createEmoji();
                       setTimeout(startEmojiRain, Math.random() * 1000 + 500);
                   }

                   // CSS para la animación de caída
                   const style = document.createElement('style');
                   style.textContent = `
                       @keyframes fall {
                           to {
                               transform: translateY(${window.innerHeight + 100}px) rotate(360deg);
                               opacity: 0;
                           }
                       }
                   `;
                   document.head.appendChild(style);

                   // Iniciar lluvia después de 2 segundos
                   setTimeout(startEmojiRain, 2000);

                   // Pausar lluvia cuando el usuario no está interactuando
                   let isUserActive = true;
                   let inactivityTimer;

                   function resetInactivityTimer() {
                       isUserActive = true;
                       clearTimeout(inactivityTimer);
                       inactivityTimer = setTimeout(() => {
                           isUserActive = false;
                       }, 10000); // 10 segundos de inactividad
                   }

                   // Detectar actividad del usuario
                   ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
                       document.addEventListener(event, resetInactivityTimer, true);
                   });

                   // Controlar la lluvia basado en la actividad
                   function controlledEmojiRain() {
                       if (isUserActive) {
                           createEmoji();
                       }
                       setTimeout(controlledEmojiRain, Math.random() * 2000 + 1000);
                   }

                   // Iniciar lluvia controlada después de 5 segundos
                   setTimeout(controlledEmojiRain, 5000);
               });

               // Intersection Observer para animaciones al hacer scroll
               const observerOptions = {
                   threshold: 0.1,
                   rootMargin: '0px 0px -50px 0px'
               };

               const observer = new IntersectionObserver((entries) => {
                   entries.forEach(entry => {
                       if (entry.isIntersecting) {
                           entry.target.classList.add('visible');
                       } else {
                           // Remover la clase visible al salir del viewport para re-animación al hacer scroll hacia arriba
                           // Solo si no es un elemento del hero section
                           if (!entry.target.closest('.hero-section')) {
                               entry.target.classList.remove('visible');
                           }
                       }
                   });
               }, observerOptions);

               // Observar todos los elementos con clases de animación
               const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in, .fade-in-left, .fade-in-right, .scale-in');
               animatedElements.forEach(el => {
                   observer.observe(el);
               });

               // Animar elementos del hero inmediatamente al cargar y mantenerlos siempre visibles
               window.addEventListener('load', () => {
                   const heroElements = document.querySelectorAll('.hero-section .fade-in-up, .hero-section .fade-in');
                   heroElements.forEach(el => {
                       setTimeout(() => {
                           el.classList.add('visible');
                       }, 100);
                   });
               });
           </script>
       </body>
       </html>
