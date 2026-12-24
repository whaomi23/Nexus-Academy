<!-- Sección Plataforma Nexus Academy -->
<section class="relative bg-[#7C3AED] overflow-hidden py-12 sm:py-16 lg:py-20">
    <!-- Google Fonts: Montserrat (similar a Gotham) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        @keyframes kibiFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-18px) rotate(3deg); }
        }
        @keyframes kibiGlow {
            0%, 100% { box-shadow: 0 30px 80px rgba(0,0,0,0.18); }
            50% { box-shadow: 0 50px 120px rgba(0,0,0,0.32); }
        }
        .kibi-hero-card {
            animation: kibiFloat 5s ease-in-out infinite, kibiGlow 5s ease-in-out infinite;
            will-change: transform, box-shadow;
            transition: transform .4s ease;
        }
        .kibi-hero-card:hover {
            transform: translateY(-10px) scale(1.04);
        }
    </style>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 sm:gap-10 lg:gap-12 items-center">
            <!-- Imagen Nexus Academy -->
            <div class="relative order-2 lg:order-1 hidden md:block fade-in-left">
                <div class="relative scroll-ornament" data-direction="right" data-distance="200" style="will-change: transform, opacity;">
                    <!-- Marca principal de Nexus Academy -->
                    <div class="relative w-full h-64 lg:h-80 kibi-hero-card rounded-3xl">
                    </div>
                    
                    <!-- Elementos decorativos de fondo -->
                    <div class="absolute inset-0 pointer-events-none">
                        <!-- Forma abstracta blanca detrás de la imagen -->
                        <div class="absolute top-0 left-0 w-full h-full bg-white bg-opacity-10 rounded-3xl transform rotate-3"></div>
                        <div class="absolute top-2 left-2 w-full h-full bg-white bg-opacity-5 rounded-3xl transform rotate-6">
                            <img src="/image/nexus-academy-mark.png" alt="Logotipo Nexus Academy" class="absolute inset-0 w-full h-full object-contain p-2 -rotate-6">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenido de texto -->
            <div class="order-1 lg:order-2 space-y-6 sm:space-y-8 fade-in-right">
                <!-- Título principal -->
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-3xl xl:text-4xl font-bold text-white leading-tight px-2 sm:px-0" style="font-family: 'Piala', sans-serif; font-weight: 400; font-style: normal; word-wrap: break-word; overflow-wrap: break-word; letter-spacing: 0.05em;">
                    Nexus Academy es la plataforma que está revolucionando la gestión escolar en instituciones privadas de educación básica.
                </h2>

                <!-- Párrafos descriptivos -->
                <div class="space-y-4 sm:space-y-6 text-base sm:text-lg text-white opacity-90 px-2 sm:px-0" style="font-family: 'Montserrat', sans-serif; font-weight: 500;">
                    <p>
                        Con un sistema integral, fácil de usar y totalmente digital, Nexus Academy transforma la manera en que las escuelas organizan, enseñan y se comunican.
                    </p>
                    
                    <p>
                        Convierte tu escuela en un entorno más eficiente, conectado y enfocado en lo que realmente importa: el desarrollo de cada estudiante.
                    </p>
                    
                    <p>
                        Con Nexus Academy, tu institución gana control, simplicidad y resultados, fortaleciendo el trabajo de directivos, docentes y la relación con las familias.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Elementos decorativos adicionales -->
    <div class="absolute inset-0 pointer-events-none">
        <!-- Formas abstractas flotantes -->
        <div class="absolute top-20 right-20 w-32 h-32 bg-white bg-opacity-5 rounded-full"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-white bg-opacity-10 rounded-full"></div>
        <div class="absolute top-1/2 right-10 w-16 h-16 bg-white bg-opacity-5 rounded-full"></div>
    </div>

    <!-- Flecha de scroll hacia abajo -->
    <div class="hidden md:flex justify-center pb-16 pt-16">
        <a href="#multimedia" onclick="event.preventDefault(); document.getElementById('multimedia').scrollIntoView({ behavior: 'smooth', block: 'start' });" class="group animate-bounce cursor-pointer">
            <div class="w-12 h-12 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110 backdrop-blur-sm">
                <svg class="w-6 h-6 text-white group-hover:text-yellow-300 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </a>
    </div>
</section>
