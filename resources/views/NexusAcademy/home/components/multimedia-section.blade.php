<!-- Sección Multimedia -->
<section id="multimedia" class="relative overflow-hidden py-12 sm:py-16 md:py-20" style="background: linear-gradient(to bottom, #7C3AED 0%, #5B21B6 100%);">
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0 hidden md:block">
        <!-- Libro abierto -->
        <div class="landing-decoration absolute top-20 left-20 w-24 h-24 opacity-40">
            <img src="/nexus-academy-images/libro.png" alt="Libro" class="w-full h-full object-contain">
        </div>
        
        <!-- Lápiz -->
        <div class="landing-decoration absolute top-32 right-32 w-20 h-20 opacity-35 transform rotate-45">
            <img src="/nexus-academy-images/lapiz.png" alt="Lápiz" class="w-full h-full object-contain">
        </div>
        
        <!-- Mochila -->
        <div class="landing-decoration absolute bottom-20 left-32 w-28 h-28 opacity-40">
            <img src="/nexus-academy-images/mochila.png" alt="Mochila" class="w-full h-full object-contain">
        </div>
        
        <!-- Libros -->
        <div class="landing-decoration absolute bottom-32 right-20 w-22 h-22 opacity-35 transform -rotate-12">
            <img src="/nexus-academy-images/libros2.png" alt="Libros" class="w-full h-full object-contain">
        </div>
        
        <!-- Estrellas -->
        <div class="landing-decoration absolute top-1/3 right-1/4 w-16 h-16 opacity-30">
            <img src="/nexus-academy-images/estrellas.png" alt="Estrellas" class="w-full h-full object-contain">
        </div>
        
        <!-- Flecha hacia abajo -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 opacity-70">
            <svg class="w-full h-full text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-2 sm:px-4 md:px-6 lg:px-8">
        <!-- Header de la sección -->
        <div class="text-center mb-8 sm:mb-12 md:mb-16 fade-in-up">
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 sm:mb-6" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.08em;">
                CONOCE Nexus Academy
            </h2>
        </div>

        <!-- Contenedor del video -->
        <div class="relative fade-in-up delay-200">
            <!-- Contenedor principal del video -->
            <div class="relative bg-white rounded-xl sm:rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden max-w-4xl mx-auto">
                <!-- Navegación del carrusel -->
                <div class="flex border-b border-gray-200 bg-gradient-to-r from-slate-50 to-gray-50 overflow-x-auto">
                    <button class="video-tab active flex-1 min-w-0 px-2 sm:px-4 md:px-6 py-2 sm:py-3 md:py-4 text-center font-medium text-white bg-gradient-to-r from-[#7C3AED] to-[#5B21B6] border-b-2 border-[#7C3AED] transition-all group" data-video="comercial">
                        <span class="flex items-center justify-center space-x-1 sm:space-x-2">
                            <div class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-xs sm:text-sm md:text-base whitespace-nowrap">Comercial Oficial</span>
                        </span>
                    </button>
                    <button class="video-tab flex-1 min-w-0 px-2 sm:px-4 md:px-6 py-2 sm:py-3 md:py-4 text-center font-medium text-slate-500 bg-white hover:text-slate-700 transition-all hover:bg-gradient-to-r hover:from-[#7C3AED] hover:to-[#5B21B6] hover:text-white group" data-video="accion">
                        <span class="flex items-center justify-center space-x-1 sm:space-x-2">
                            <div class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 bg-gradient-to-br from-[#7C3AED] to-[#5B21B6] rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-xs sm:text-sm md:text-base whitespace-nowrap">Nexus Academy en Acción</span>
                        </span>
                    </button>
                    <button class="video-tab flex-1 min-w-0 px-2 sm:px-4 md:px-6 py-2 sm:py-3 md:py-4 text-center font-medium text-slate-500 bg-white hover:text-slate-700 transition-all hover:bg-gradient-to-r hover:from-[#7C3AED] hover:to-[#5B21B6] hover:text-white group" data-video="tutorial">
                        <span class="flex items-center justify-center space-x-1 sm:space-x-2">
                            <div class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 bg-gradient-to-br from-[#7C3AED] to-[#5B21B6] rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-xs sm:text-sm md:text-base whitespace-nowrap">Tutorial</span>
                        </span>
                    </button>
                </div>

                <!-- Contenido de videos -->
                <div class="video-content">
                    <!-- Video 1: Comercial Oficial -->
                    <div class="video-panel active" id="comercial">
                        <div class="relative aspect-video bg-black rounded-lg overflow-hidden shadow-lg m-2 sm:m-4 md:m-6">
                            <iframe
                                width="100%"
                                height="100%"
                                src="https://www.youtube.com/embed/CGoQiJ1hIeM?si=a9rN1C38541VWYXW&amp;start=1"
                                title="Nexus Academy - Comercial Oficial"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="p-3 sm:p-4 md:p-6">
                            <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-slate-800 mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">Nexus Academy - Comercial Oficial</h3>
                            <p class="text-sm sm:text-base text-slate-600 mb-4">
                                Descubre cómo Nexus Academy revoluciona la inteligencia de negocios con tecnología de vanguardia.
                                Ve testimonios reales de nuestros clientes y conoce las capacidades de nuestra plataforma.
                            </p>
                        </div>
                    </div>

                    <!-- Video 2: Nexus Academy en Acción -->
                    <div class="video-panel hidden" id="accion">
                        <div class="relative aspect-video bg-black rounded-lg overflow-hidden shadow-lg m-2 sm:m-4 md:m-6">
                            <video
                                id="kibi-accion-video"
                                class="w-full h-full object-contain"
                                controls
                                preload="metadata"
                                poster="">
                                <source src="/video/Nexus Academy en acción.mp4" type="video/mp4">
                                Tu navegador no soporta la reproducción de videos.
                            </video>
                        </div>
                        <div class="p-3 sm:p-4 md:p-6">
                            <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-slate-800 mb-2" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.05em;">Nexus Academy en Acción</h3>
                            <p class="text-sm sm:text-base text-slate-600 mb-4">
                                Ve cómo Nexus Academy transforma la forma en que las empresas analizan sus datos y toman decisiones estratégicas.
                            </p>
                        </div>
                    </div>

                    <!-- Video 3: Tutorial -->
                    <div class="video-panel hidden" id="tutorial">
                        <div class="relative aspect-video bg-gradient-to-br from-[#7C3AED] via-[#5B21B6] to-[#7C3AED] rounded-lg overflow-hidden shadow-lg m-2 sm:m-4 md:m-6">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative h-full flex items-center justify-center p-4">
                                <div class="text-center text-white">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 backdrop-blur-sm">
                                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold mb-2 sm:mb-3" style="font-family: 'Piala', sans-serif; font-style: italic;">Tutorial Próximamente</h3>
                                    <p class="text-xs sm:text-sm md:text-base text-purple-100 mb-3 sm:mb-4 max-w-md mx-auto" style="font-family: 'Gotham', sans-serif;">Estamos preparando un tutorial completo y detallado para que puedas aprovechar al máximo todas las funcionalidades de Nexus Academy</p>
                                    <div class="flex items-center justify-center space-x-2 text-xs sm:text-sm" style="font-family: 'Gotham', sans-serif;">
                                        <div class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></div>
                                        <span>En desarrollo</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 sm:p-4 md:p-6">
                            <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-slate-800 mb-2" style="font-family: 'Gotham', sans-serif;">Tutorial: Primeros Pasos</h3>
                            <p class="text-sm sm:text-base text-slate-600 mb-4" style="font-family: 'Gotham', sans-serif;">
                                Aprende a configurar tu primera dashboard en Nexus Academy. Este tutorial te guiará paso a paso.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- JavaScript para el carrusel -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const tabs = document.querySelectorAll('.video-tab');
                const panels = document.querySelectorAll('.video-panel');

                tabs.forEach(tab => {
                    tab.addEventListener('click', function() {
                        const targetVideo = this.getAttribute('data-video');

                        // Remover clases activas de todas las pestañas
                        tabs.forEach(t => {
                            t.classList.remove('active', 'bg-gradient-to-r', 'from-[#7C3AED]', 'to-[#5B21B6]', 'text-white', 'border-[#7C3AED]');
                            t.classList.add('text-slate-500', 'bg-white');
                            
                            // Restaurar icono original en pestañas inactivas
                            const iconDiv = t.querySelector('div');
                            if (iconDiv) {
                                iconDiv.classList.remove('bg-white', 'bg-opacity-20');
                                iconDiv.classList.add('bg-gradient-to-br', 'from-[#7C3AED]', 'to-[#5B21B6]');
                                // Asegurar que el icono tenga flex-shrink-0
                                iconDiv.classList.add('flex-shrink-0');
                            }
                        });

                        panels.forEach(p => {
                            p.classList.add('hidden');
                            p.classList.remove('active');
                        });

                        // Activar tab y panel seleccionados
                        this.classList.add('active', 'bg-gradient-to-r', 'from-[#7C3AED]', 'to-[#5B21B6]', 'text-white', 'border-[#7C3AED]');
                        this.classList.remove('text-slate-500', 'bg-white');
                        
                        // Cambiar icono de la pestaña activa
                        const activeIconDiv = this.querySelector('div');
                        if (activeIconDiv) {
                            activeIconDiv.classList.remove('bg-gradient-to-br', 'from-[#7C3AED]', 'to-[#5B21B6]');
                            activeIconDiv.classList.add('bg-white', 'bg-opacity-20');
                        }

                        const targetPanel = document.getElementById(targetVideo);
                        if (targetPanel) {
                            targetPanel.classList.remove('hidden');
                            targetPanel.classList.add('active');
                        }
                    });
                });

                // Ocultar icono de play cuando el video se reproduce
                const videoAccion = document.getElementById('kibi-accion-video');
                if (videoAccion) {
                    // Ocultar controles nativos cuando se reproduce (opcional)
                    videoAccion.addEventListener('play', function() {
                        // El navegador maneja automáticamente el icono de play en los controles
                        // Si hay un overlay personalizado, se ocultaría aquí
                        const videoContainer = this.closest('.relative');
                        if (videoContainer) {
                            // Buscar cualquier overlay de play personalizado
                            const playOverlay = videoContainer.querySelector('.play-overlay, .video-play-overlay');
                            if (playOverlay) {
                                playOverlay.style.display = 'none';
                            }
                        }
                    });
                    
                    videoAccion.addEventListener('pause', function() {
                        const videoContainer = this.closest('.relative');
                        if (videoContainer) {
                            const playOverlay = videoContainer.querySelector('.play-overlay, .video-play-overlay');
                            if (playOverlay) {
                                playOverlay.style.display = 'flex';
                            }
                        }
                    });
                }
            });
        </script>
    </div>
</section>
