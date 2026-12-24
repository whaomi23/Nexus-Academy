<!-- Sección de Contacto -->
<section class="relative py-20 overflow-hidden bg-[#7C3AED]">
    <style>
        /* Animaciones para imágenes decorativas de contacto */
        @keyframes float1-contact {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            33% { transform: translateY(-25px) translateX(15px) rotate(10deg); }
            66% { transform: translateY(-10px) translateX(-12px) rotate(-8deg); }
        }

        @keyframes float2-contact {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            50% { transform: translateY(-30px) translateX(-18px) rotate(-12deg); }
        }

        @keyframes float3-contact {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            25% { transform: translateY(-20px) translateX(20px) rotate(8deg); }
            75% { transform: translateY(-25px) translateX(-10px) rotate(-10deg); }
        }

        @keyframes float4-contact {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            33% { transform: translateY(-22px) translateX(-14px) rotate(-9deg); }
            66% { transform: translateY(-12px) translateX(16px) rotate(11deg); }
        }

        /* Animación de brillo/glow para contacto */
        @keyframes decorativeGlow-contact {
            0%, 100% {
                filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.4)) brightness(1);
            }
            50% {
                filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.7)) brightness(1.2);
            }
        }

        /* Animación de parpadeo suave para contacto */
        @keyframes decorativePulse-contact {
            0%, 100% {
                opacity: 0.5;
            }
            50% {
                opacity: 0.75;
            }
        }

        /* Rotación continua suave */
        @keyframes decorativeRotate-contact {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .floating-decorative-image-contact {
            will-change: transform, filter, opacity;
            transition: transform 0.3s ease;
            pointer-events: none;
            z-index: 1;
        }

        .floating-decorative-image-contact img {
            animation: decorativeRotate-contact 20s linear infinite;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        .floating-decorative-image-contact:hover {
            transform: scale(1.15) !important;
            animation: decorativeGlow-contact 1s ease-in-out infinite, decorativePulse-contact 1s ease-in-out infinite !important;
        }

        .floating-decorative-image-contact:hover img {
            filter: drop-shadow(0 0 25px rgba(255, 255, 255, 0.9));
        }

        /* Diferentes velocidades de rotación para cada imagen */
        .floating-decorative-image-contact:nth-of-type(1) img {
            animation-duration: 25s;
            animation-delay: 0s;
        }

        .floating-decorative-image-contact:nth-of-type(2) img {
            animation-duration: 30s;
            animation-delay: -5s;
        }

        .floating-decorative-image-contact:nth-of-type(3) img {
            animation-duration: 35s;
            animation-delay: -10s;
        }

        .floating-decorative-image-contact:nth-of-type(4) img {
            animation-duration: 28s;
            animation-delay: -7s;
        }

        /* Ocultar estrellas decorativas en móvil */
        @media (max-width: 1023px) {
            .contact-stars-container {
                display: none !important;
            }
        }
    </style>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="text-center relative z-20 fade-in-up">
            <div class="space-y-6">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white uppercase leading-tight" style="font-family: 'Piala', sans-serif; letter-spacing: 0.08em;">
                    ¿LISTO PARA TRANSFORMAR TU ESCUELA?
                </h1>
                <p class="text-xl lg:text-2xl text-white opacity-90 max-w-4xl mx-auto" style="font-family: 'Montserrat', sans-serif; font-weight: 500; font-style: normal; letter-spacing: 0.02em;">
                    Contáctanos y descubre cómo Nexus Academy puede revolucionar el análisis de datos en tu empresa.
                </p>
                <div class="mt-8">
                    <button onclick="openContactModal(); return false;" class="bg-yellow-400 hover:bg-yellow-300 text-[#4C1D95] font-bold py-3 px-6 rounded-lg text-base uppercase transition-colors duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl" style="font-family: 'Piala', sans-serif; letter-spacing: 0.1em;">
                        QUIERO UNA DEMO
                    </button>
                </div>
            </div>
        </div>

        <!-- Estrellas decorativas de fondo -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none contact-stars-container">
            <!-- Estrella 1 - Superior izquierda -->
            <div class="absolute top-16 left-20 w-8 h-8 opacity-60 transform rotate-12">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 2 - Superior derecha -->
            <div class="absolute top-24 right-32 w-6 h-6 opacity-50 transform -rotate-45">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 3 - Centro izquierda -->
            <div class="absolute top-1/2 left-16 w-10 h-10 opacity-70 transform rotate-90">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 4 - Centro derecha -->
            <div class="absolute top-1/3 right-20 w-7 h-7 opacity-55 transform -rotate-12">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 5 - Inferior izquierda -->
            <div class="absolute bottom-20 left-24 w-9 h-9 opacity-65 transform rotate-45">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 6 - Inferior derecha -->
            <div class="absolute bottom-16 right-16 w-5 h-5 opacity-60 transform -rotate-90">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 7 - Centro superior -->
            <div class="absolute top-32 left-1/2 transform -translate-x-1/2 w-8 h-8 opacity-50 transform rotate-180">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
            <!-- Estrella 8 - Centro inferior -->
            <div class="absolute bottom-32 left-1/2 transform -translate-x-1/2 w-6 h-6 opacity-45 transform rotate-30">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrella" class="w-full h-full object-contain">
            </div>
        </div>

        <!-- Imágenes decorativas flotantes -->
        <!-- Ajedrez - Arriba izquierda -->
        <div class="absolute top-24 left-4 md:left-8 lg:left-12 w-20 h-20 md:w-28 md:h-28 floating-decorative-image-contact z-10" style="animation: float1-contact 8s ease-in-out infinite, decorativeGlow-contact 3s ease-in-out infinite, decorativePulse-contact 4s ease-in-out infinite;">
            <img src="/nexus-academy-images/ajedrez.png" alt="Ajedrez" class="w-full h-full object-contain drop-shadow-lg">
        </div>

        <!-- Arte - Arriba derecha -->
        <div class="absolute top-24 right-4 md:right-8 lg:right-12 w-24 h-24 md:w-32 md:h-32 floating-decorative-image-contact z-10" style="animation: float2-contact 9s ease-in-out infinite, decorativeGlow-contact 3.5s ease-in-out infinite, decorativePulse-contact 4.5s ease-in-out infinite;">
            <!-- Imagen para móvil: estrella -->
            <img src="/nexus-academy-images/estrella.png" alt="Estrella" class="w-full h-full object-contain drop-shadow-lg block md:hidden">
            <!-- Imagen para desktop: arte -->
            <img src="/nexus-academy-images/arte.png" alt="Arte" class="w-full h-full object-contain drop-shadow-lg hidden md:block">
        </div>

        <!-- Matemáticas - Más arriba y más a la izquierda -->
        <div class="absolute top-[35%] left-2 md:left-4 lg:left-6 xl:left-8 w-20 h-20 md:w-28 md:h-28 floating-decorative-image-contact z-10" style="animation: float3-contact 7s ease-in-out infinite, decorativeGlow-contact 3.2s ease-in-out infinite, decorativePulse-contact 4.2s ease-in-out infinite;">
            <img src="/nexus-academy-images/matematicas.png" alt="Matemáticas" class="w-full h-full object-contain drop-shadow-lg">
        </div>

        <!-- Música - Más arriba y más a la derecha -->
        <div class="absolute top-[35%] right-2 md:right-4 lg:right-6 xl:right-8 w-20 h-20 md:w-28 md:h-28 floating-decorative-image-contact z-10" style="animation: float4-contact 8.5s ease-in-out infinite, decorativeGlow-contact 3.3s ease-in-out infinite, decorativePulse-contact 4.3s ease-in-out infinite;">
            <img src="/nexus-academy-images/musica.png" alt="Música" class="w-full h-full object-contain drop-shadow-lg">
        </div>

    </div>
</section>
