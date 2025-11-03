<!-- Hero Section para Sobre Nosotros -->
<section class="relative bg-gradient-to-br from-kibi-primary via-kibi-secondary to-kibi-accent overflow-hidden">
    <!-- Fondo con gradiente simple -->
    <div class="absolute inset-0 bg-gradient-to-br from-kibi-primary/90 via-kibi-secondary/80 to-kibi-accent/90"></div>

    <!-- Contenido principal -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center min-h-[500px] md:min-h-[600px]">
            <!-- Contenido de texto -->
            <div class="space-y-6 md:space-y-8 text-white text-center lg:text-left">

                <!-- Título principal -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
                    Sobre
                    <span class="bg-gradient-to-r from-kibi-highlight to-white bg-clip-text text-transparent">Nosotros</span>
                </h1>

                <!-- Subtítulo -->
                <p class="text-lg md:text-xl text-gray-100 max-w-lg mx-auto lg:mx-0">
                    Descubre la historia, misión y valores que impulsan nuestra pasión por la educación empresarial y la inteligencia de negocios.
                    Más de 5 años transformando empresas con tecnología de vanguardia.
                </p>

                <!-- Botones CTA -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#mision" class="inline-flex items-center justify-center space-x-3 px-6 md:px-8 py-3 md:py-4 bg-white text-kibi-primary rounded-lg hover:bg-gray-100 transition-all text-base md:text-lg font-medium shadow-lg hover:shadow-xl">
                        <span>Nuestra Misión</span>
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>

                <!-- Indicadores de confianza -->
                <div class="flex items-center justify-center lg:justify-start space-x-6 md:space-x-8 pt-6 md:pt-8">
                    <div class="text-center">
                        <div class="text-xl md:text-2xl font-bold text-kibi-highlight">5+</div>
                        <div class="text-xs md:text-sm text-gray-200">Años</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl md:text-2xl font-bold text-white">500+</div>
                        <div class="text-xs md:text-sm text-gray-200">Empresas</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl md:text-2xl font-bold text-kibi-highlight">4.9★</div>
                        <div class="text-xs md:text-sm text-gray-200">Rating</div>
                    </div>
                </div>
            </div>

                    <!-- Video Comercial de KIBI -->
                    <div class="relative">
                        <!-- Contenedor del video -->
                        <div class="relative bg-white rounded-xl md:rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
                            <!-- Header del video -->
                            <div class="flex items-center justify-between p-3 md:p-4 bg-gradient-to-r from-kibi-primary to-kibi-secondary">
                                <div class="flex items-center space-x-2 md:space-x-3">
                                    <div class="w-2 h-2 md:w-3 md:h-3 bg-white rounded-full"></div>
                                    <div class="w-2 h-2 md:w-3 md:h-3 bg-white bg-opacity-60 rounded-full"></div>
                                    <div class="w-2 h-2 md:w-3 md:h-3 bg-white bg-opacity-40 rounded-full"></div>
                                </div>
                                <div class="text-xs md:text-sm text-white font-medium">KIBI - Comercial Oficial</div>
                            </div>

                            <!-- Video Container -->
                            <div class="relative" style="aspect-ratio: 16 / 9;">
                                <!-- Video Local -->
                                <video
                                    id="kibi-video"
                                    class="w-full h-full object-cover"
                                    controls
                                    preload="metadata"
                                    poster="/kibbi-images/kibi-logo.webp"
                                    style="display: block;">
                                    <source src="/images/KIBI comercial 2.mp4" type="video/mp4">
                                    <source src="/public/images/KIBI comercial 2.mp4" type="video/mp4">
                                    <source src="{{ asset('images/KIBI comercial 2.mp4') }}" type="video/mp4">
                                    Tu navegador no soporta el elemento de video.
                                </video>

                                <!-- Fallback iframe si el video local no está disponible -->
                                <iframe
                                    id="fallback-iframe"
                                    style="width:100%; height:100%; display: none;"
                                    src="https://odysee.com/%24/embed/Comericial-M%3A7?r=7oSRpo2SkJdCqcpDhj6LztP9RKcN3BvX"
                                    allowfullscreen
                                    class="w-full h-full">
                                </iframe>

                                <!-- Overlay con información del video -->
                                <div class="absolute top-2 left-2 md:top-4 md:left-4 bg-black bg-opacity-70 text-white px-2 py-1 md:px-3 md:py-1 rounded-full text-xs md:text-sm font-medium">
                                    <span class="text-kibi-highlight">▶</span> Comercial Oficial
                                </div>
                            </div>

                            <!-- Información del video -->
                            <div class="p-4 md:p-6">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                                    <div class="mb-3 md:mb-0">
                                        <h3 class="text-lg md:text-xl font-bold text-slate-800 mb-2">KIBI - Comercial Oficial</h3>
                                        <p class="text-slate-600 text-sm">
                                            Descubre cómo KIBI revoluciona la inteligencia de negocios con tecnología de vanguardia.
                                        </p>
                                    </div>

                                    <!-- Botones de acción -->
                                    <div class="flex space-x-2">
                                        <button class="p-2 bg-gradient-to-r from-kibi-primary to-kibi-secondary text-white rounded-lg hover:from-kibi-secondary hover:to-kibi-highlight transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </button>
                                        <button class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Tags -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span class="px-2 py-1 bg-gradient-to-r from-kibi-primary to-kibi-accent text-white text-xs rounded-full">#KIBI</span>
                                    <span class="px-2 py-1 bg-gradient-to-r from-kibi-secondary to-kibi-highlight text-white text-xs rounded-full">#Comercial</span>
                                    <span class="px-2 py-1 bg-gradient-to-r from-kibi-accent to-kibi-primary text-white text-xs rounded-full">#SoftLinkIA</span>
                                </div>

                                <!-- Métricas del video -->
                                <div class="grid grid-cols-3 gap-2 md:gap-4">
                                    <div class="text-center p-2 bg-white rounded-lg border-2 border-kibi-primary shadow-sm">
                                        <div class="text-xs md:text-sm font-bold text-kibi-primary">2:30</div>
                                        <div class="text-xs text-slate-600">Duración</div>
                                    </div>
                                    <div class="text-center p-2 bg-white rounded-lg border-2 border-kibi-secondary shadow-sm">
                                        <div class="text-xs md:text-sm font-bold text-kibi-secondary">HD</div>
                                        <div class="text-xs text-slate-600">Calidad</div>
                                    </div>
                                    <div class="text-center p-2 bg-white rounded-lg border-2 border-kibi-highlight shadow-sm">
                                        <div class="text-xs md:text-sm font-bold text-kibi-highlight">1.2K</div>
                                        <div class="text-xs text-slate-600">Vistas</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Elementos flotantes - Solo en desktop -->
                        <div class="hidden lg:block absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-kibi-highlight to-kibi-secondary rounded-full opacity-95 flex items-center justify-center shadow-lg">
                            <span class="text-white text-xl drop-shadow-md">⭐</span>
                        </div>
                        <div class="hidden lg:block absolute -bottom-4 -left-4 w-12 h-12 bg-gradient-to-br from-kibi-accent to-kibi-primary rounded-full opacity-90 flex items-center justify-center shadow-lg">
                            <span class="text-white text-lg drop-shadow-md">⭐</span>
                        </div>
                    </div>
        </div>
    </div>
</section>

<!-- Script para manejo de video -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const localVideo = document.getElementById('kibi-video');
        const fallbackIframe = document.getElementById('fallback-iframe');
        
        console.log('Iniciando carga de video...');
        console.log('Video element:', localVideo);
        console.log('Fallback iframe:', fallbackIframe);
        
        // Intentar cargar el video local primero
        if (localVideo) {
            // Verificar si el video se puede cargar
            localVideo.addEventListener('loadeddata', function() {
                console.log('✅ Video local cargado exitosamente');
                localVideo.style.display = 'block';
                fallbackIframe.style.display = 'none';
            });
            
            localVideo.addEventListener('canplay', function() {
                console.log('✅ Video local puede reproducirse');
                localVideo.style.display = 'block';
                fallbackIframe.style.display = 'none';
            });
            
            localVideo.addEventListener('error', function(e) {
                console.log('❌ Error al cargar video local:', e);
                console.log('🔄 Cambiando a video fallback');
                localVideo.style.display = 'none';
                fallbackIframe.style.display = 'block';
            });
            
            // Verificar si el video puede cargar
            localVideo.addEventListener('loadstart', function() {
                console.log('🔄 Iniciando carga del video local...');
            });
            
            // Intentar cargar el video
            try {
                localVideo.load();
                console.log('🔄 Video.load() ejecutado');
            } catch (error) {
                console.log('❌ Error en video.load():', error);
                localVideo.style.display = 'none';
                fallbackIframe.style.display = 'block';
            }
            
            // Timeout de seguridad - si no carga en 3 segundos, usar fallback
            setTimeout(() => {
                if (localVideo.style.display === 'none' || localVideo.readyState === 0) {
                    console.log('⏰ Timeout: usando video fallback');
                    localVideo.style.display = 'none';
                    fallbackIframe.style.display = 'block';
                } else {
                    console.log('✅ Video local cargado correctamente');
                }
            }, 3000);
        } else {
            console.log('❌ No se encontró el elemento video');
        }
    });
</script>
