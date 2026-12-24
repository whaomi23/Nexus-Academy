<!-- Sección de Características Administrativas -->
<section class="relative py-20 overflow-hidden">
    <style>
        @keyframes tileFloat {
            0%, 100% { transform: translateY(0) rotate(-1deg); }
            50% { transform: translateY(-14px) rotate(1deg); }
        }
        @keyframes tileGlow {
            0%, 100% { box-shadow: 0 18px 50px rgba(0,0,0,0.20); }
            50% { box-shadow: 0 32px 80px rgba(0,0,0,0.30); }
        }
        .feature-hero-card {
            animation: tileFloat 5.5s ease-in-out infinite, tileGlow 5.5s ease-in-out infinite;
            will-change: transform, box-shadow;
            transition: all .35s ease;
            position: relative;
            cursor: pointer;
        }
        .feature-hero-card:hover { 
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 25px 60px rgba(250, 204, 21, 0.5);
        }
        
        /* Animación de pulso para indicar que es clicable */
        @keyframes clickablePulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        /* Animación de brillo que se mueve */
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        /* Efecto de brillo en el borde */
        .feature-hero-card-administrative::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                rgba(255, 255, 255, 0.1) 0%,
                rgba(255, 255, 255, 0.3) 25%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0.3) 75%,
                rgba(255, 255, 255, 0.1) 100%);
            background-size: 200% 200%;
            border-radius: 1rem;
            opacity: 0;
            z-index: -1;
            animation: shimmer 3s linear infinite;
            transition: opacity 0.3s ease;
        }
        
        .feature-hero-card-administrative:hover::before {
            opacity: 1;
        }
        
        /* Animación de rebote sutil */
        @keyframes gentleBounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        /* Efectos de onda para la tarjeta administrativa */
        @keyframes rippleWave-administrative {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(250, 204, 21, 0.8);
            }
            50% {
                transform: scale(1.005);
                box-shadow: 0 0 0 5px rgba(250, 204, 21, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(250, 204, 21, 0);
            }
        }

        .feature-hero-card-administrative {
            animation: tileFloat 5.5s ease-in-out infinite, 
                       tileGlow 5.5s ease-in-out infinite, 
                       rippleWave-administrative 3s ease-in-out infinite,
                       gentleBounce 2s ease-in-out infinite;
        }
        
        /* Efecto de brillo en la imagen al hacer hover */
        .feature-hero-card-administrative a:hover img {
            filter: brightness(1.2) drop-shadow(0 0 15px rgba(255, 255, 255, 0.6));
            transform: scale(1.1);
            transition: all 0.3s ease;
        }
        
        /* Efecto de brillo en el texto al hacer hover */
        .feature-hero-card-administrative a:hover h5 {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.8),
                         0 0 30px rgba(255, 255, 255, 0.5);
            transform: scale(1.05);
            transition: all 0.3s ease;
        }

        @keyframes ping-administrative {
            75%, 100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        .ripple-ring-administrative {
            position: absolute;
            inset: 0;
            border-radius: 2rem;
            background: rgba(250, 204, 21, 0.4);
            animation: ping-administrative 2s cubic-bezier(0, 0, 0.2, 1) infinite;
            z-index: 0;
        }

        .ripple-ring-administrative:nth-child(2) {
            animation-delay: 0.5s;
            background: rgba(250, 204, 21, 0.3);
        }

        /* Animaciones para imágenes decorativas administrativas */
        @keyframes float1-administrative {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            33% { transform: translateY(-25px) translateX(15px) rotate(10deg); }
            66% { transform: translateY(-10px) translateX(-12px) rotate(-8deg); }
        }

        @keyframes float2-administrative {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            50% { transform: translateY(-30px) translateX(-18px) rotate(-12deg); }
        }

        @keyframes float3-administrative {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            25% { transform: translateY(-20px) translateX(20px) rotate(8deg); }
            75% { transform: translateY(-25px) translateX(-10px) rotate(-10deg); }
        }

        @keyframes float4-administrative {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            33% { transform: translateY(-22px) translateX(-14px) rotate(-9deg); }
            66% { transform: translateY(-12px) translateX(16px) rotate(11deg); }
        }

        /* Animación de brillo/glow para administrativas */
        @keyframes decorativeGlow-administrative {
            0%, 100% { 
                filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.4)) brightness(1);
            }
            50% { 
                filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.7)) brightness(1.2);
            }
        }

        /* Animación de parpadeo suave para administrativas */
        @keyframes decorativePulse-administrative {
            0%, 100% { 
                opacity: 0.6;
            }
            50% { 
                opacity: 0.85;
            }
        }

        /* Rotación continua suave */
        @keyframes decorativeRotate-administrative {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .floating-decorative-image-administrative {
            will-change: transform, filter, opacity;
            transition: transform 0.3s ease;
            pointer-events: none;
            z-index: 1;
        }

        .floating-decorative-image-administrative img {
            animation: decorativeRotate-administrative 20s linear infinite;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        .floating-decorative-image-administrative:hover {
            transform: scale(1.15) !important;
            animation: decorativeGlow-administrative 1s ease-in-out infinite, decorativePulse-administrative 1s ease-in-out infinite !important;
        }
        
        .floating-decorative-image-administrative:hover img {
            filter: drop-shadow(0 0 25px rgba(255, 255, 255, 0.9));
        }
        
        /* Diferentes velocidades de rotación para cada imagen */
        .floating-decorative-image-administrative:nth-of-type(1) img {
            animation-duration: 25s;
            animation-delay: 0s;
        }
        
        .floating-decorative-image-administrative:nth-of-type(2) img {
            animation-duration: 30s;
            animation-delay: -5s;
        }
        
        .floating-decorative-image-administrative:nth-of-type(3) img {
            animation-duration: 35s;
            animation-delay: -10s;
        }
        
        .floating-decorative-image-administrative:nth-of-type(4) img {
            animation-duration: 28s;
            animation-delay: -7s;
        }

        /* Ocultar estrellas decorativas en móvil */
        @media (max-width: 1023px) {
            .administrative-stars-container {
                display: none !important;
            }
        }
    </style>
    <!-- Fondo sólido -->
    <div class="absolute inset-0 bg-[#4C1D95]"></div>
    
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Imágenes decorativas flotantes -->
        <!-- Libros2 - Centro superior izquierda -->
        <div class="hidden md:block absolute top-16 left-[10%] md:left-[12%] w-24 h-24 md:w-32 md:h-32 floating-decorative-image-administrative z-10" style="animation: float1-administrative 8s ease-in-out infinite, decorativeGlow-administrative 3s ease-in-out infinite, decorativePulse-administrative 4s ease-in-out infinite;">
            <img src="/nexus-academy-images/libros2.png" alt="Libros" class="w-full h-full object-contain drop-shadow-lg">
        </div>
        
        <!-- Mochila - Centro superior derecha -->
        <div class="hidden md:block absolute top-20 right-[10%] md:right-[12%] w-28 h-28 md:w-36 md:h-36 floating-decorative-image-administrative z-10" style="animation: float2-administrative 9s ease-in-out infinite, decorativeGlow-administrative 3.5s ease-in-out infinite, decorativePulse-administrative 4.5s ease-in-out infinite;">
            <img src="/nexus-academy-images/mochila.png" alt="Mochila" class="w-full h-full object-contain drop-shadow-lg">
        </div>
        
        <!-- Estrellas - Centro inferior derecha -->
        <div class="absolute bottom-20 right-[12%] md:right-[15%] w-20 h-20 md:w-28 md:h-28 floating-decorative-image-administrative z-10 administrative-stars-container" style="animation: float4-administrative 8.5s ease-in-out infinite, decorativeGlow-administrative 3.3s ease-in-out infinite, decorativePulse-administrative 4.3s ease-in-out infinite;">
            <img src="/nexus-academy-images/estrellas.png" alt="Estrellas" class="w-full h-full object-contain drop-shadow-lg">
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Título principal con imagen -->
        <div class="text-center mb-16 fade-in-up">
            <div class="relative inline-block">
                <!-- Fondo amarillo redondeado -->
                <div class="absolute inset-0 bg-yellow-400 rounded-2xl transform rotate-2"></div>
                
                <!-- Contenedor del contenido -->
                <div class="relative bg-[#FACC15] rounded-2xl p-8 transform -rotate-1 feature-hero-card feature-hero-card-administrative w-80 h-64 md:w-96 md:h-72 mx-auto flex flex-col items-center justify-center" style="overflow: visible;">
                    <!-- Anillos de onda -->
                    <div class="ripple-ring-administrative"></div>
                    <div class="ripple-ring-administrative"></div>
                    
                    <!-- Contenido -->
                    <a href="{{ route('nexus_academy.administrative.features') }}" class="relative z-10 block cursor-pointer group">
                        <!-- Imagen de libros con sombrero -->
                        <div class="mb-6">
                            <div class="w-24 h-24 mx-auto transition-transform duration-300 group-hover:scale-105">
                                <img src="/nexus-academy-images/libros2.png" alt="Libros con sombrero de graduación" class="w-full h-full object-contain transition-all duration-300">
                            </div>
                        </div>
                        
                        <!-- Texto ADMINISTRATIVAS -->
                        <h5 class="text-3xl lg:text-4xl font-bold text-[#4C1D95] uppercase text-center transition-all duration-300" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.1em;">
                            ADMINISTRATIVAS
                        </h5>
                    </a>
                </div>
            </div>
        </div>

        <!-- Características administrativas -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 fade-in-up delay-200">
            <!-- Gestión de pagos -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Gestión de pagos
                </h6>
            </div>

            <!-- Módulo de comunicación -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2M9 9h6m-6 4h6m-6 4h4"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Módulo de comunicación
                </h6>
            </div>

            <!-- Gestión académica -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5zM12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Gestión académica
                </h6>
            </div>

            <!-- Gestión de indicadores -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Gestión de indicadores
                </h6>
            </div>
        </div>
    </div>
</section>
