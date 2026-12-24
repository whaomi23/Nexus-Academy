<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Materias Educativas - Nexus Academy</title>
    <meta name="description" content="Nexus Academy se adapta a las necesidades por escuela, grupo e incluso las habilidades de los alumnos">
    
    <!-- Favicon -->

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nexus_academy': {
                            'primary': '#7C3AED',
                            'secondary': '#FACC15',
                            'accent': '#7C3AED',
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
                 url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Italic.woff') format('truetype');
            font-weight: 400;
            font-style: italic;
            font-display: swap;
        }

        body {
            font-family: 'Piala', 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Piala', 'Poppins', sans-serif;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        html {
            scroll-behavior: smooth;
        }

        .subject-card {
            transition: all 0.3s ease;
            overflow: visible;
            position: relative;
            height: 140px;
            width: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding-bottom: 15px;
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
        }

        .subject-card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(255, 255, 255, 0.3),
                        0 0 60px rgba(255, 255, 255, 0.2),
                        0 0 80px rgba(255, 255, 255, 0.1);
            filter: brightness(1.15);
        }

        /* Efectos de iluminación específicos por color de fondo */
        .subject-card.bg-indigo-600:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(99, 102, 241, 0.6),
                        0 0 60px rgba(99, 102, 241, 0.4),
                        0 0 80px rgba(99, 102, 241, 0.2);
        }

        .subject-card.bg-green-600:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(22, 163, 74, 0.6),
                        0 0 60px rgba(22, 163, 74, 0.4),
                        0 0 80px rgba(22, 163, 74, 0.2);
        }

        .subject-card.bg-red-600:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(220, 38, 38, 0.6),
                        0 0 60px rgba(220, 38, 38, 0.4),
                        0 0 80px rgba(220, 38, 38, 0.2);
        }

        .subject-card.bg-cyan-400:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(34, 211, 238, 0.6),
                        0 0 60px rgba(34, 211, 238, 0.4),
                        0 0 80px rgba(34, 211, 238, 0.2);
        }

        .subject-card.bg-yellow-400:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(250, 204, 21, 0.6),
                        0 0 60px rgba(250, 204, 21, 0.4),
                        0 0 80px rgba(250, 204, 21, 0.2);
        }

        /* Efecto de iluminación para colores personalizados usando selectores de atributo */
        .subject-card[class*="bg-[#7C3AED]"]:hover,
        .subject-card[style*="background-color: rgb(91, 100, 226)"]:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(91, 100, 226, 0.6),
                        0 0 60px rgba(91, 100, 226, 0.4),
                        0 0 80px rgba(91, 100, 226, 0.2);
        }

        .subject-card[class*="bg-[#FACC15]"]:hover,
        .subject-card[style*="background-color: rgb(251, 191, 36)"]:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25),
                        0 0 40px rgba(251, 191, 36, 0.6),
                        0 0 60px rgba(251, 191, 36, 0.4),
                        0 0 80px rgba(251, 191, 36, 0.2);
        }

        .subject-icon {
            position: absolute;
            top: -75px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            width: 180px;
            height: 180px;
            animation: float 3s ease-in-out infinite;
            transition: transform 0.3s ease;
        }

        .subject-icon img {
            width: 180px !important;
            height: 180px !important;
            object-fit: contain;
            transition: filter 0.3s ease;
        }

        .subject-card:hover .subject-icon img {
            filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.6)) 
                    drop-shadow(0 0 30px rgba(255, 255, 255, 0.4))
                    brightness(1.2);
        }

        @keyframes float {
            0%, 100% {
                transform: translateX(-50%) translateY(0px);
            }
            50% {
                transform: translateX(-50%) translateY(-10px);
            }
        }

        .subject-card:hover .subject-icon {
            animation: floatHover 3s ease-in-out infinite;
        }

        @keyframes floatHover {
            0%, 100% {
                transform: translateX(-50%) translateY(0px) scale(1.1);
            }
            50% {
                transform: translateX(-50%) translateY(-10px) scale(1.1);
            }
        }

        /* Animación de flotamiento para iconos del hero */
        .hero-icon-float img {
            animation: floatHero 4s ease-in-out infinite;
        }

        @keyframes floatHero {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        .subject-card h3 {
            position: relative;
            z-index: 20;
            margin-top: auto;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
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

        /* Estilos para el reproductor de video */
        #kibi-video {
            background-color: #000;
            object-fit: contain;
        }
    </style>
</head>
<body class="bg-[#7C3AED] min-h-screen">
    <!-- Header -->
    @include('NexusAcademy.home.components.modern-header')

    <!-- Hero Section -->
    <section class="hero-section relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-visible">
        <div class="max-w-7xl mx-auto">
            <!-- Contenido principal con elementos superpuestos -->
            <div class="relative flex items-center justify-center min-h-[400px] md:min-h-[500px]">
                <!-- Lápiz a la izquierda, detrás del texto -->
                <div class="hero-icon-float absolute left-[-5%] md:left-[0%] lg:left-[5%] top-1/2 transform -translate-y-1/2 z-0 w-64 h-64 md:w-80 md:h-80 lg:w-[28rem] lg:h-[28rem] pointer-events-none">
                    <img src="/nexus-academy-images/lapiz.png" alt="Lápiz" class="w-full h-full object-contain drop-shadow-2xl">
                </div>
                
                <!-- Texto principal -->
                <div class="relative z-10 text-center max-w-5xl mx-auto px-8 md:px-12 fade-in-up">
                    <h1 class="text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-bold uppercase leading-tight" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.08em;">
                        <span class="text-white block">¡TODO EN UN</span>
                        <span class="text-white block opacity-70">SOLO LUGAR!</span>
                    </h1>
                </div>
                
                <!-- Bombilla y libro a la derecha, detrás del texto -->
                <div class="hero-icon-float absolute right-[-5%] md:right-[2%] lg:right-[5%] top-[25%] md:top-[22%] transform -translate-y-1/2 z-0 w-56 h-56 md:w-72 md:h-72 lg:w-96 lg:h-96 pointer-events-none">
                    <img src="/nexus-academy-images/focos.png" alt="Bombilla educativa" class="w-full h-full object-contain drop-shadow-2xl">
                </div>
            </div>
            
            <!-- Texto secundario -->
            <div class="relative z-10 text-center mt-2 md:mt-4 max-w-5xl mx-auto fade-in-up delay-200">
                <p class="text-xl md:text-2xl lg:text-3xl xl:text-4xl text-white uppercase leading-tight" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    <span class="block">CLASES QUE DESPIERTAN TALENTOS</span>
                    <span class="block">Y POTENCIAN SU FUTURO</span>
                </p>
            </div>
        </div>
    </section>

    <!-- Sección de adaptación -->
    <section class="pt-4 pb-12 px-4 sm:px-6 lg:px-8 fade-in-up">
        <div class="max-w-5xl mx-auto">
            <div class="border-t-2 border-white border-opacity-30 pt-4">
                <p class="text-center text-white text-lg md:text-xl lg:text-2xl" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Nexus Academy se adapta las necesidades por escuela, grupo e incluso las habilidades de los alumnos
                </p>
            </div>
        </div>
    </section>

    <!-- Primera Sección de Materias (5 materias: 3 arriba, 2 abajo) -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 overflow-visible">
        <div class="max-w-6xl mx-auto overflow-visible">
            <!-- Fila superior: 3 materias -->
            <div class="flex flex-wrap justify-center gap-8 md:gap-12 lg:gap-16 mb-20 md:mb-24">
                <!-- Matemáticas -->
                <div class="subject-card bg-indigo-600 fade-in-up delay-100">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/matematicas.png" alt="Matemáticas" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        MATEMÁTICAS
                    </h3>
                </div>

                <!-- Ciencias Naturales -->
                <div class="subject-card bg-green-600 fade-in-up delay-200">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/ciencias.png" alt="Ciencias Naturales" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        CIENCIA<br>NATURALES
                    </h3>
                </div>

                <!-- Español -->
                <div class="subject-card bg-red-600 fade-in-up delay-300">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/espanol.png" alt="Español" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        ESPAÑOL
                    </h3>
                </div>
            </div>

            <!-- Fila inferior: 2 materias centradas -->
            <div class="flex flex-wrap justify-center gap-8 md:gap-12 lg:gap-16">
                <!-- Geografía -->
                <div class="subject-card bg-cyan-400 fade-in-up delay-400">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/geografia.png" alt="Geografía" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        GEOGRAFÍA
                    </h3>
                </div>

                <!-- Historia -->
                <div class="subject-card bg-yellow-400 fade-in-up delay-500">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/historia.png" alt="Historia" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        HISTORIA
                    </h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de texto intermedio -->
    <section class="pt-4 pb-12 px-4 sm:px-6 lg:px-8 fade-in-up">
        <div class="max-w-5xl mx-auto">
            <p class="text-center text-white text-lg md:text-xl lg:text-2xl" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                Brinda modulos, clases extreacurriculares que se asignan a los alumnos
            </p>
        </div>
    </section>

    <!-- Segunda Sección de Materias (4 materias en grid 2x2) -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 overflow-visible">
        <div class="max-w-4xl mx-auto overflow-visible flex justify-center">
            <div class="grid grid-cols-2 gap-8 md:gap-12 lg:gap-16" style="row-gap: 3rem;">
                <!-- Arte - Verde -->
                <div class="subject-card bg-green-600 fade-in-up delay-100">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/arte.png" alt="Arte" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        ARTE
                    </h3>
                </div>

                <!-- Fotografía - Púrpura vibrante -->
                <div class="subject-card bg-[#7C3AED] fade-in-up delay-200">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/foto.png" alt="Fotografía" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        FOTOGRAFÍA
                    </h3>
                </div>

                <!-- Ajedrez - Cyan brillante -->
                <div class="subject-card bg-cyan-400 fade-in-up delay-300">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/ajedrez.png" alt="Ajedrez" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        AJEDREZ
                    </h3>
                </div>

                <!-- Música - Amarillo brillante -->
                <div class="subject-card bg-[#FACC15] fade-in-up delay-400">
                    <div class="subject-icon">
                        <img src="/nexus-academy-images/musica.png" alt="Música" class="w-full h-full object-contain">
                    </div>
                    <h3 style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.15em;">
                        MÚSICA
                    </h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de texto final -->
    <section class="py-6 px-4 sm:px-6 lg:px-8 fade-in-up">
        <div class="max-w-5xl mx-auto">
            <p class="text-center text-white text-lg md:text-xl lg:text-2xl" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                La única solución ediucativa que vuelve divertido e interactivo el aprerndizaje, mejorando significativamente el rendimiento de nuestros alumnos
            </p>
        </div>
    </section>

    <!-- Sección de Video Player / Demo -->
    <section class="py-8 px-4 sm:px-6 lg:px-8 fade-in-up">
        <div class="max-w-4xl mx-auto">
            <!-- Video Player con borde simple -->
            <div class="relative w-full mb-8 scale-in border-4 border-white rounded-3xl p-4 md:p-6">
                <div class="relative w-full" style="aspect-ratio: 16/9;">
                    <video 
                        id="kibi-video" 
                        class="w-full h-full rounded-xl bg-black" 
                        controls 
                        controlsList="nodownload"
                        preload="metadata"
                        poster="">
                        <source src="{{ asset('video/Nexus Academy en acción.mp4') }}" type="video/mp4">
                        Tu navegador no soporta la reproducción de video.
                    </video>
                </div>
            </div>

            <!-- Botón CTA -->
            <div class="text-center fade-in-up delay-200">
                <button onclick="openContactModal()" class="inline-block bg-[#FACC15] hover:bg-[#E5B224] text-white font-bold py-4 px-8 md:py-5 md:px-12 rounded-xl text-lg md:text-xl uppercase transition-all transform hover:scale-105 shadow-lg flex items-center justify-center gap-2 mx-auto" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.12em;">
                    QUIERO UNA DEMO
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @php
        $isEducationalPage = request()->routeIs('nexus_academy.educational.subjects');
        $footerBgColor = $isEducationalPage ? 'bg-[#FACC15]' : 'bg-[#7C3AED]';
    @endphp
    @include('NexusAcademy.home.components.modern-footer', ['footerBgColor' => $footerBgColor])

    <!-- Modal de Formulario de Contacto -->
    @include('NexusAcademy.home.components.contact-form-modal')

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('NexusAcademy.home.components.styles.scripts')


    <!-- Scripts -->
    <script>
        // Smooth scroll para enlaces internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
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

        // Lluvia de Emojis
        document.addEventListener('DOMContentLoaded', function() {
            const emojis = ['😊', '😊', '🙂', '🎓', '🎓', '📚', '✏️', '🎓', '📝', '🌟', '💡', '🎯', '📖', '🎨', '🎵', '🧮'];
            const container = document.createElement('div');
            container.id = 'emoji-rain-container';
            container.className = 'fixed inset-0 pointer-events-none z-10 overflow-hidden';
            document.body.appendChild(container);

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
                const fallDuration = Math.random() * 3 + 2;
                emoji.style.animation = `emojiFall ${fallDuration}s linear forwards`;

                container.appendChild(emoji);

                // Remover emoji después de la animación
                setTimeout(() => {
                    if (emoji.parentNode) {
                        emoji.parentNode.removeChild(emoji);
                    }
                }, fallDuration * 1000 + 100);
            }

            // CSS para la animación de caída
            const style = document.createElement('style');
            style.textContent = `
                @keyframes emojiFall {
                    to {
                        transform: translateY(${window.innerHeight + 100}px) rotate(360deg);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);

            // Función para iniciar la lluvia continuamente
            function startEmojiRain() {
                createEmoji();
                setTimeout(startEmojiRain, Math.random() * 1000 + 500);
            }

            // Iniciar lluvia después de 2 segundos
            setTimeout(startEmojiRain, 2000);
        });
    </script>
</body>
</html>