<!-- Sección Funcionalidades Educativas -->
<section class="relative overflow-hidden py-20" style="background: #5B21B6;">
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
            box-shadow: 0 20px 45px rgba(124, 58, 237, 0.28);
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
        .feature-hero-card-educational::before {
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
        
        .feature-hero-card-educational:hover::before {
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

        /* Efectos de onda para la tarjeta educativa */
        @keyframes rippleWave-educational {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(124, 58, 237, 0.45);
            }
            50% {
                transform: scale(1.005);
                box-shadow: 0 0 0 5px rgba(124, 58, 237, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(124, 58, 237, 0);
            }
        }
        
        .feature-hero-card-educational {
            animation: tileFloat 5.5s ease-in-out infinite, 
                       tileGlow 5.5s ease-in-out infinite, 
                       rippleWave-educational 3s ease-in-out infinite,
                       gentleBounce 2s ease-in-out infinite;
        }
        
        /* Efecto de brillo en la imagen al hacer hover */
        .feature-hero-card-educational a:hover img {
            filter: brightness(1.2) drop-shadow(0 0 15px rgba(255, 255, 255, 0.6));
            transform: scale(1.1);
            transition: all 0.3s ease;
        }
        
        /* Efecto de brillo en el texto al hacer hover */
        .feature-hero-card-educational a:hover h5 {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.8),
                         0 0 30px rgba(255, 255, 255, 0.5);
            transform: scale(1.05);
            transition: all 0.3s ease;
        }


        @keyframes ping-educational {
            75%, 100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        .ripple-ring-educational {
            position: absolute;
            inset: 0;
            border-radius: 2rem;
            background: rgba(124, 58, 237, 0.4);
            animation: ping-educational 2s cubic-bezier(0, 0, 0.2, 1) infinite;
            z-index: 0;
        }

        .ripple-ring-educational:nth-child(2) {
            animation-delay: 0.5s;
            background: rgba(124, 58, 237, 0.3);
        }

        /* Animaciones para imágenes decorativas educativas */
        @keyframes float1-educational {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            33% { transform: translateY(-25px) translateX(15px) rotate(10deg); }
            66% { transform: translateY(-10px) translateX(-12px) rotate(-8deg); }
        }

        @keyframes float2-educational {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            50% { transform: translateY(-30px) translateX(-18px) rotate(-12deg); }
        }

        @keyframes float3-educational {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            25% { transform: translateY(-20px) translateX(20px) rotate(8deg); }
            75% { transform: translateY(-25px) translateX(-10px) rotate(-10deg); }
        }

        @keyframes float4-educational {
            0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
            33% { transform: translateY(-22px) translateX(-14px) rotate(-9deg); }
            66% { transform: translateY(-12px) translateX(16px) rotate(11deg); }
        }

        /* Animación de brillo/glow para educativas */
        @keyframes decorativeGlow-educational {
            0%, 100% { 
                filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.4)) brightness(1);
            }
            50% { 
                filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.7)) brightness(1.2);
            }
        }

        /* Animación de parpadeo suave para educativas */
        @keyframes decorativePulse-educational {
            0%, 100% { 
                opacity: 0.6;
            }
            50% { 
                opacity: 0.85;
            }
        }

        /* Rotación continua suave */
        @keyframes decorativeRotate-educational {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .floating-decorative-image-educational {
            will-change: transform, filter, opacity;
            transition: transform 0.3s ease;
            pointer-events: none;
            z-index: 1;
        }

        .floating-decorative-image-educational img {
            animation: decorativeRotate-educational 20s linear infinite;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        .floating-decorative-image-educational:hover {
            transform: scale(1.15) !important;
            animation: decorativeGlow-educational 1s ease-in-out infinite, decorativePulse-educational 1s ease-in-out infinite !important;
        }
        
        .floating-decorative-image-educational:hover img {
            filter: drop-shadow(0 0 25px rgba(255, 255, 255, 0.9));
        }
        
        /* Diferentes velocidades de rotación para cada imagen */
        .floating-decorative-image-educational:nth-of-type(1) img {
            animation-duration: 25s;
            animation-delay: 0s;
        }
        
        .floating-decorative-image-educational:nth-of-type(2) img {
            animation-duration: 30s;
            animation-delay: -5s;
        }
        
        .floating-decorative-image-educational:nth-of-type(3) img {
            animation-duration: 35s;
            animation-delay: -10s;
        }
    </style>
    
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Imágenes decorativas flotantes -->
        <!-- Lápiz - Centro superior izquierda -->
        <div class="absolute top-16 left-[8%] md:left-[10%] w-24 h-24 md:w-32 md:h-32 floating-decorative-image-educational z-10" style="animation: float1-educational 8s ease-in-out infinite, decorativeGlow-educational 3s ease-in-out infinite, decorativePulse-educational 4s ease-in-out infinite;">
            <img src="/nexus-academy-images/lapiz.png" alt="Lápiz" class="w-full h-full object-contain drop-shadow-lg">
        </div>
        
        <!-- Libro - Centro izquierda -->
        <div class="hidden md:block absolute top-1/2 -translate-y-1/2 left-[8%] md:left-[10%] w-28 h-28 md:w-36 md:h-36 floating-decorative-image-educational z-10" style="animation: float2-educational 9s ease-in-out infinite, decorativeGlow-educational 3.5s ease-in-out infinite, decorativePulse-educational 4.5s ease-in-out infinite;">
            <img src="/nexus-academy-images/libro.png" alt="Libro" class="w-full h-full object-contain drop-shadow-lg">
        </div>
        
        <!-- Pincel - Centro superior derecha -->
        <div class="absolute top-24 right-[8%] md:right-[10%] w-20 h-20 md:w-28 md:h-28 floating-decorative-image-educational z-10" style="animation: float3-educational 7s ease-in-out infinite, decorativeGlow-educational 3.2s ease-in-out infinite, decorativePulse-educational 4.2s ease-in-out infinite;">
            <img src="/nexus-academy-images/pincel.png" alt="Pincel" class="w-full h-full object-contain drop-shadow-lg">
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Contenido principal -->
        <div class="text-center mb-16 fade-in-up">
            <!-- Título principal -->
            <div class="space-y-4 mb-8 max-w-5xl mx-auto">
                <h2 class="text-4xl lg:text-5xl xl:text-6xl font-bold text-white uppercase leading-tight" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.08em;">
                    Nexus Academy ES UNA PLATAFORMA MULTIFUNCIONAL
                </h2>
                <p class="text-2xl lg:text-3xl text-white uppercase mt-4" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.08em;">
                    CON 2 GRANDES FUNCIONALIDADES:
                </p>
            </div>
        </div>

        <!-- Sección central con libro y bombilla -->
        <div class="text-center mb-16 fade-in-up delay-200">
            <div class="relative inline-block">
                <!-- Fondo azul redondeado -->
                <div class="absolute inset-0 bg-yellow-400 rounded-2xl transform rotate-2"></div>
                
                <!-- Contenedor del contenido -->
                <div class="relative bg-yellow-400 rounded-2xl p-8 transform -rotate-1 feature-hero-card feature-hero-card-educational w-80 h-64 md:w-96 md:h-72 mx-auto flex flex-col items-center justify-center" style="overflow: visible;">
                    <!-- Anillos de onda -->
                    <div class="ripple-ring-educational"></div>
                    <div class="ripple-ring-educational"></div>
                    
                    <!-- Contenido -->
                    <a href="{{ route('nexus_academy.educational.subjects') }}" class="relative z-10 block cursor-pointer group">
                        <!-- Imagen de bombilla -->
                        <div class="mb-6">
                            <div class="w-32 h-32 mx-auto transition-transform duration-300 group-hover:scale-110">
                                <img src="/nexus-academy-images/focos.png" alt="Bombilla educativa" class="w-full h-full object-contain transition-all duration-300">
                            </div>
                        </div>
                        
                        <!-- Texto EDUCATIVAS -->
                        <h5 class="text-3xl lg:text-4xl font-bold text-[#4C1D95] uppercase text-center transition-all duration-300" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.1em;">
                            EDUCATIVAS
                        </h5>
                    </a>
                </div>
            </div>
        </div>

        <!-- Características educativas -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 fade-in-up delay-300">
            <!-- Clases extracurriculares -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Clases extracurriculares
                </h6>
            </div>

            <!-- Material didáctico -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Material didáctico e interactivo
                </h6>
            </div>

            <!-- Libros y material digital -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Libros y material digital
                </h6>
            </div>

            <!-- Juegos educativos -->
            <div class="text-center group">
                <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-full h-full text-white group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16h8V4M9 8h2m-2 4h2m-2 4h2"></path>
                    </svg>
                </div>
                <h6 class="text-lg font-semibold text-white mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">
                    Juegos educativos
                </h6>
            </div>
        </div>
    </div>
</section>
