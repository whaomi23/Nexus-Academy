<!-- Hero Section Moderno -->
<section class="hero-section relative bg-[#018BB0] overflow-hidden min-h-[70vh] sm:min-h-[80vh] lg:min-h-screen flex items-center">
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
    </style>
    
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0">
        <!-- Pincel en posición superior izquierda (más abajo) -->
        <div class="hidden md:block scroll-ornament hero-floating-pincel" data-direction="right" data-distance="260" style="position: absolute; top: 80px; left: 16px; width: 400px; height: 400px; opacity: 0.9; transform: rotate(12deg); z-index: 0; will-change: transform, opacity;">
            <img src="/kibbi-images/pincel.png" alt="Pincel" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        
        <!-- Sombrero de graduación en posición inferior derecha (más arriba) -->
        <div class="hidden md:block scroll-ornament hero-floating-sombrero" data-direction="left" data-distance="260" style="position: absolute; bottom: 80px; right: 16px; width: 400px; height: 400px; opacity: 0.9; transform: rotate(-12deg); z-index: 0; will-change: transform, opacity;">
            <img src="/kibbi-images/sombrero.png" alt="Sombrero de graduación" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 text-center z-10">
        <!-- Contenido Principal -->
        <div class="space-y-6 sm:space-y-8 max-w-4xl mx-auto">
            <!-- Título Principal -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-tight px-2 sm:px-0 fade-in-up" style="font-family: 'Piala', sans-serif; font-style: normal; word-wrap: break-word; overflow-wrap: break-word; letter-spacing: 0.05em;">
                La plataforma que moderniza<br class="hidden sm:block">
                <span class="text-white" style="font-family: 'Piala', sans-serif; font-style: normal; letter-spacing: 0.05em;">la gestión escolar</span> y transforma<br class="hidden sm:block">
                <span class="text-white" style="font-family: 'Piala', sans-serif; font-style: normal; letter-spacing: 0.05em;">el aprendizaje</span>
            </h1>

            <!-- Subtítulo -->
            <div class="text-base sm:text-lg md:text-xl lg:text-2xl text-white space-y-2 opacity-90 px-4 sm:px-0 fade-in-up delay-200" style="font-family: 'Montserrat', sans-serif; font-weight: 500; font-style: normal; letter-spacing: 0.02em;">
                <p>Descubre cómo KIBI revoluciona la educación con tecnología de vanguardia</p>
            </div>

            <!-- Botón CTA Principal -->
            <div class="pt-4 sm:pt-6 lg:pt-8 px-4 sm:px-0 fade-in-up delay-300">
                <button onclick="openContactModal(); return false;" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 sm:space-x-3 px-6 sm:px-10 lg:px-12 py-4 sm:py-5 lg:py-6 bg-yellow-400 hover:bg-yellow-300 text-[#3f9872] rounded-xl hover:rounded-2xl transition-all duration-300 text-base sm:text-lg lg:text-xl font-bold shadow-2xl hover:shadow-3xl transform hover:scale-105 hover:-translate-y-1 group" style="font-family: 'Piala', sans-serif; letter-spacing: 0.1em;">
                    <span class="transition-transform duration-300 group-hover:scale-105 text-white">QUIERO UNA DEMO</span>
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 transition-transform duration-300 group-hover:translate-x-1 group-hover:scale-110 text-white" fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>
