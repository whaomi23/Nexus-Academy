<!-- Hero Section Moderno -->
<section class="hero-section relative bg-[#7C3AED] overflow-hidden min-h-[70vh] sm:min-h-[80vh] lg:min-h-screen flex items-center">
    <style>
        /* Animaciones de flotación para el hero (aplicadas a la imagen interna) */
        @keyframes heroFloat1 {
            0%, 100% { 
                transform: translateY(0px) translateX(0px);
            }
            50% { 
                transform: translateY(-25px) translateX(12px);
            }
        }
        
        @keyframes heroFloat2 {
            0%, 100% { 
                transform: translateY(0px) translateX(0px);
            }
            50% { 
                transform: translateY(-22px) translateX(-12px);
            }
        }
        
        .hero-floating-pincel img {
            animation: heroFloat1 6s ease-in-out infinite;
        }
        
        .hero-floating-sombrero img {
            animation: heroFloat2 7s ease-in-out infinite;
        }

        @keyframes heroArtFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero-brand-art {
            animation: heroArtFloat 7s ease-in-out infinite;
            filter: drop-shadow(0 24px 28px rgba(31, 16, 68, 0.28));
        }
    </style>
    
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0">
        <!-- Pincel en posición superior izquierda (más abajo) -->
        <div class="hidden md:block scroll-ornament hero-floating-pincel h-32 w-32 lg:h-48 lg:w-48 xl:h-60 xl:w-60" data-direction="right" data-distance="120" style="position: absolute; top: 80px; left: 24px; opacity: 0.45; transform: rotate(12deg); z-index: 0; will-change: transform, opacity;">
            <img src="/nexus-academy-images/pincel.png" alt="Pincel" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        
        <!-- Sombrero de graduación en posición inferior derecha (más arriba) -->
        <div class="hidden md:block scroll-ornament hero-floating-sombrero h-32 w-32 lg:h-48 lg:w-48 xl:h-60 xl:w-60" data-direction="left" data-distance="120" style="position: absolute; bottom: 80px; right: 24px; opacity: 0.45; transform: rotate(-12deg); z-index: 0; will-change: transform, opacity;">
            <img src="/nexus-academy-images/sombrero.png" alt="Sombrero de graduación" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 z-10">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <div class="space-y-6 sm:space-y-8 max-w-2xl mx-auto lg:mx-0 text-center lg:text-left">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-tight px-2 sm:px-0 fade-in-up" style="font-family: 'Piala', sans-serif; font-style: normal; word-wrap: break-word; overflow-wrap: break-word; letter-spacing: 0.05em;">
                    La plataforma que moderniza
                    <span class="text-yellow-300">la gestión escolar</span> y transforma
                    <span class="text-yellow-300">el aprendizaje</span>
                </h1>

                <div class="text-base sm:text-lg md:text-xl lg:text-2xl text-white space-y-2 opacity-90 px-4 sm:px-0 fade-in-up delay-200" style="font-family: 'Montserrat', sans-serif; font-weight: 500; font-style: normal; letter-spacing: 0.02em;">
                    <p>Descubre cómo Nexus Academy revoluciona la educación con tecnología de vanguardia.</p>
                </div>

                <div class="pt-2 sm:pt-4 px-4 sm:px-0 fade-in-up delay-300">
                    <button onclick="openContactModal(); return false;" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 sm:space-x-3 px-6 sm:px-10 py-4 bg-yellow-400 hover:bg-yellow-300 text-[#4C1D95] rounded-xl transition-all duration-300 text-base sm:text-lg font-bold shadow-xl hover:shadow-2xl transform hover:scale-105 hover:-translate-y-1 group" style="font-family: 'Piala', sans-serif; letter-spacing: 0.08em;">
                        <span class="transition-transform duration-300 group-hover:scale-105">QUIERO UNA DEMO</span>
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="w-full max-w-xl mx-auto fade-in-up delay-200">
                <img src="/image/nexus-academy-hero.png" alt="Estudiante aprendiendo con Nexus Academy" class="hero-brand-art block w-full h-auto object-contain">
            </div>
        </div>
    </div>
</section>
