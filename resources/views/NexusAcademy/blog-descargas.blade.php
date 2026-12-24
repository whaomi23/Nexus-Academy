@extends('NexusAcademy.layouts.public')

@section('title', 'Blog y Descargas - Nexus Academy')

@section('description', 'Explora nuestro blog con artículos técnicos y descarga recursos útiles para tu desarrollo profesional.')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
    <!-- Hero Section -->
    <section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden bg-gradient-to-br from-kibi-primary/10 via-white to-kibi-secondary/10">
        <!-- Background Effects -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-kibi-primary/15 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-kibi-secondary/15 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>
        
        <!-- Elementos decorativos flotantes -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <!-- Libro flotante - Superior izquierda -->
            <div class="absolute top-20 left-[8%] w-20 h-20 md:w-28 md:h-28 floating-decorative-blog z-10" style="animation: float1-blog 8s ease-in-out infinite, decorativeGlow-blog 3s ease-in-out infinite, decorativePulse-blog 4s ease-in-out infinite;">
                <img src="/nexus-academy-images/libro.png" alt="Libro" class="w-full h-full object-contain drop-shadow-lg opacity-60">
            </div>
            
            <!-- Lápiz flotante - Superior derecha -->
            <div class="absolute top-24 right-[10%] w-16 h-16 md:w-24 md:h-24 floating-decorative-blog z-10" style="animation: float2-blog 9s ease-in-out infinite, decorativeGlow-blog 3.5s ease-in-out infinite, decorativePulse-blog 4.5s ease-in-out infinite;">
                <img src="/nexus-academy-images/lapiz.png" alt="Lápiz" class="w-full h-full object-contain drop-shadow-lg opacity-50">
            </div>
            
            <!-- Estrellas flotantes - Centro inferior -->
            <div class="absolute bottom-32 left-1/2 -translate-x-1/2 w-24 h-24 md:w-32 md:h-32 floating-decorative-blog z-10" style="animation: float3-blog 7s ease-in-out infinite, decorativeGlow-blog 3.2s ease-in-out infinite, decorativePulse-blog 4.2s ease-in-out infinite;">
                <img src="/nexus-academy-images/estrellas.png" alt="Estrellas" class="w-full h-full object-contain drop-shadow-lg opacity-40">
            </div>
            
            <!-- Libros flotantes - Inferior derecha -->
            <div class="absolute bottom-20 right-[12%] w-20 h-20 md:w-28 md:h-28 floating-decorative-blog z-10" style="animation: float4-blog 8.5s ease-in-out infinite, decorativeGlow-blog 3.3s ease-in-out infinite, decorativePulse-blog 4.3s ease-in-out infinite;">
                <img src="/nexus-academy-images/libros2.png" alt="Libros" class="w-full h-full object-contain drop-shadow-lg opacity-55">
            </div>
        </div>

        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto py-20">
            <div class="mb-6">
                <span class="text-kibi-primary text-sm font-medium uppercase tracking-wider" style="font-family: 'Gotham', sans-serif;">Nexus Academy RESOURCES</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-slate-800 mb-6 leading-tight" style="font-family: 'Piala', sans-serif; font-style: italic;">
                <span class="bg-gradient-to-r from-slate-800 via-kibi-primary to-kibi-accent bg-clip-text text-transparent">
                    Blog y Descargas
                </span>
            </h1>
            <p class="text-lg md:text-xl text-gray-700 max-w-2xl mx-auto" style="font-family: 'Gotham', sans-serif;">
                Explora artículos técnicos, guías prácticas y recursos descargables para potenciar tu conocimiento
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Elementos decorativos flotantes en el contenido -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none hidden lg:block">
            <!-- Pincel flotante - Izquierda -->
            <div class="absolute top-1/4 left-4 w-16 h-16 floating-decorative-blog z-0" style="animation: float1-blog 10s ease-in-out infinite, decorativeGlow-blog 3s ease-in-out infinite, decorativePulse-blog 4s ease-in-out infinite;">
                <img src="/nexus-academy-images/pincel.png" alt="Pincel" class="w-full h-full object-contain opacity-30">
            </div>
            
            <!-- Mochila flotante - Derecha -->
            <div class="absolute top-1/3 right-4 w-20 h-20 floating-decorative-blog z-0" style="animation: float2-blog 11s ease-in-out infinite, decorativeGlow-blog 3.5s ease-in-out infinite, decorativePulse-blog 4.5s ease-in-out infinite;">
                <img src="/nexus-academy-images/mochila.png" alt="Mochila" class="w-full h-full object-contain opacity-25">
            </div>
        </div>
        <!-- Blog Section -->
        <div>
            <!-- Artículos Destacados -->
            @if(isset($articulosDestacados) && $articulosDestacados->count() > 0)
                <div class="mb-12">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-3xl font-bold text-slate-800 flex items-center gap-3" style="font-family: 'Piala', sans-serif; font-style: italic;">
                            <span class="material-icons text-kibi-primary text-4xl">star</span>
                            Artículos Destacados
                        </h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                        @foreach($articulosDestacados as $articulo)
                            <article class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02] bg-white border-2 border-kibi-primary/20 animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                                <!-- Badge Destacado -->
                                <div class="absolute top-4 right-4 z-10">
                                    <span class="px-3 py-1 bg-kibi-primary text-white text-xs font-bold rounded-full flex items-center gap-1">
                                        <span class="material-icons text-sm">star</span>
                                        Destacado
                                    </span>
                                </div>
                                
                                <!-- Image -->
                                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                                    @php
                                        $cardImg = $articulo->url_imagen
                                            ? asset('storage/' . ltrim($articulo->url_imagen, '/'))
                                            : $articulo->url_imagen_banner;
                                    @endphp
                                    @if($cardImg)
                                        <img src="{{ $cardImg }}" alt="{{ $articulo->titulo }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-kibi-primary/20 to-kibi-secondary/20">
                                            <span class="material-icons text-kibi-primary text-5xl opacity-80">article</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>

                                <!-- Content -->
                                <div class="p-6">
                                    <!-- Categories -->
                                    @php
                                        $categorias = $articulo->categoria ? array_unique(array_filter(array_map('trim', explode(',', $articulo->categoria)))) : [];
                                    @endphp
                                    @if(count($categorias) > 0)
                                        <div class="flex flex-wrap gap-2 mb-3">
                                            @foreach(array_slice($categorias, 0, 2) as $categoria)
                                                <span class="article-content px-2 py-1 bg-kibi-primary/10 text-kibi-primary text-xs font-medium rounded-lg" style="font-family: 'Gotham', sans-serif;">
                                                    {{ $categoria }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Title -->
                                    <h3 class="article-title text-xl font-bold text-slate-800 mb-2 line-clamp-2 group-hover:text-kibi-primary transition-colors" style="font-family: 'Piala', sans-serif;">
                                        {{ $articulo->titulo }}
                                    </h3>

                                    <!-- Subtitle -->
                                    <p class="article-content text-gray-600 text-sm line-clamp-2 mb-4" style="font-family: 'Gotham', sans-serif;">
                                        {{ $articulo->subtitulo ?? 'Sin descripción disponible' }}
                                    </p>

                                    <!-- Footer with Buttons -->
                                    <div class="pt-4 border-t border-gray-200 space-y-3">
                                        <div class="flex justify-between items-center">
                                            <span class="article-content text-xs text-gray-500" style="font-family: 'Gotham', sans-serif;">{{ $articulo->created_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="flex gap-2">
                                            <a href="{{ route('nexus_academy.articulos.ver', $articulo) }}" class="flex-1 px-4 py-2 bg-kibi-primary text-white rounded-lg font-semibold text-sm hover:bg-kibi-accent transition-colors flex items-center justify-center gap-2" style="font-family: 'Gotham', sans-serif;">
                                                <span class="material-icons text-sm">visibility</span>
                                                Ver más
                                            </a>
                                            <a href="{{ route('nexus_academy.articulos.descargar-pdf', $articulo) }}" class="px-4 py-2 bg-white border-2 border-kibi-primary text-kibi-primary rounded-lg font-semibold text-sm hover:bg-kibi-primary hover:text-white transition-colors flex items-center justify-center gap-2" title="Descargar PDF" style="font-family: 'Gotham', sans-serif;">
                                                <span class="material-icons text-sm">download</span>
                                                <span class="hidden sm:inline">PDF</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Divider -->
            @if(isset($articulosDestacados) && $articulosDestacados->count() > 0)
                <div class="border-t border-gray-300 my-8"></div>
            @endif

            <!-- Todos los Artículos -->
            <div class="mb-6">
                <h2 class="text-3xl font-bold text-slate-800 mb-6 flex items-center gap-3" style="font-family: 'Piala', sans-serif; font-style: italic;">
                    <span class="material-icons text-kibi-primary text-4xl">article</span>
                    Todos los Artículos
                </h2>
            </div>

            <!-- Search and Filters -->
            <div class="mb-8">
                <form method="GET" action="{{ route('nexus_academy.blog.descargas') }}" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Buscar artículos..." 
                                class="w-full px-4 py-3 pl-12 rounded-xl border border-gray-300 focus:border-kibi-primary focus:ring-2 focus:ring-kibi-primary/20 outline-none transition-all"
                                style="font-family: 'Gotham', sans-serif;"
                            >
                            <span class="material-icons absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">search</span>
                        </div>
                    </div>
                    <div class="md:w-64">
                        <select name="categoria" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-kibi-primary focus:ring-2 focus:ring-kibi-primary/20 outline-none transition-all" style="font-family: 'Gotham', sans-serif;">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias ?? [] as $categoria)
                                <option value="{{ $categoria }}" {{ request('categoria') == $categoria ? 'selected' : '' }}>
                                    {{ $categoria }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-kibi-primary text-white rounded-xl font-semibold hover:bg-kibi-accent transition-colors flex items-center justify-center gap-2" style="font-family: 'Gotham', sans-serif;">
                        <span class="material-icons">filter_list</span>
                        <span>Filtrar</span>
                    </button>
                </form>
            </div>

            <!-- Articles Grid -->
            @if(isset($articulos) && $articulos->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($articulos as $articulo)
                        <article class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02] cursor-pointer bg-white animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                            <!-- Image -->
                            <div class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                                @php
                                    $cardImg = $articulo->url_imagen
                                        ? asset('storage/' . ltrim($articulo->url_imagen, '/'))
                                        : $articulo->url_imagen_banner;
                                @endphp
                                @if($cardImg)
                                    <img src="{{ $cardImg }}" alt="{{ $articulo->titulo }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-kibi-primary/20 to-kibi-secondary/20">
                                        <span class="material-icons text-kibi-primary text-5xl opacity-80">article</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <!-- Categories -->
                                @php
                                    $categorias = $articulo->categoria ? array_unique(array_filter(array_map('trim', explode(',', $articulo->categoria)))) : [];
                                @endphp
                                @if(count($categorias) > 0)
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        @foreach(array_slice($categorias, 0, 2) as $categoria)
                                            <span class="px-2 py-1 bg-kibi-primary/10 text-kibi-primary text-xs font-medium rounded-lg" style="font-family: 'Gotham', sans-serif;">
                                                {{ $categoria }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Title -->
                                <h3 class="article-title text-xl font-bold text-slate-800 mb-2 line-clamp-2 group-hover:text-kibi-primary transition-colors" style="font-family: 'Piala', sans-serif;">
                                    {{ $articulo->titulo }}
                                </h3>

                                <!-- Subtitle -->
                                <p class="article-content text-gray-600 text-sm line-clamp-2 mb-4" style="font-family: 'Gotham', sans-serif;">
                                    {{ $articulo->subtitulo ?? 'Sin descripción disponible' }}
                                </p>

                                <!-- Footer -->
                                <div class="pt-4 border-t border-gray-200 space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="article-content text-xs text-gray-500" style="font-family: 'Gotham', sans-serif;">{{ $articulo->created_at->format('d M Y') }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('nexus_academy.articulos.ver', $articulo) }}" class="flex-1 px-4 py-2 bg-kibi-primary text-white rounded-lg font-semibold text-sm hover:bg-kibi-accent transition-colors flex items-center justify-center gap-2" style="font-family: 'Gotham', sans-serif;">
                                            <span class="material-icons text-sm">visibility</span>
                                            Ver más
                                        </a>
                                        <a href="{{ route('nexus_academy.articulos.descargar-pdf', $articulo) }}" class="px-4 py-2 bg-white border-2 border-kibi-primary text-kibi-primary rounded-lg font-semibold text-sm hover:bg-kibi-primary hover:text-white transition-colors flex items-center justify-center gap-2" title="Descargar PDF" style="font-family: 'Gotham', sans-serif;">
                                            <span class="material-icons text-sm">download</span>
                                            <span class="hidden sm:inline">PDF</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($articulos->hasPages())
                    <div class="mt-12">
                        {{ $articulos->links('pagination::tailwind') }}
                    </div>
                @endif
            @else
                <div class="text-center py-20">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-kibi-primary/20 to-kibi-secondary/20 rounded-3xl mb-6">
                        <span class="material-icons text-4xl text-kibi-primary">article</span>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-3" style="font-family: 'Piala', sans-serif; font-style: italic;">No se encontraron artículos</h3>
                    <p class="text-gray-600 max-w-md mx-auto" style="font-family: 'Gotham', sans-serif;">Intenta ajustar tus filtros de búsqueda</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Estilos de fuentes para artículos */
    .article-title {
        font-family: 'Piala', sans-serif !important;
        font-weight: 600;
    }
    
    .article-content {
        font-family: 'Gotham', sans-serif !important;
    }
    
    /* Asegurar que los títulos de secciones también usen Piala */
    h1, h2, h3 {
        font-family: 'Piala', sans-serif !important;
        font-style: italic;
    }
    
    /* Animaciones para elementos decorativos */
    @keyframes float1-blog {
        0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
        33% { transform: translateY(-25px) translateX(15px) rotate(10deg); }
        66% { transform: translateY(-10px) translateX(-12px) rotate(-8deg); }
    }

    @keyframes float2-blog {
        0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
        50% { transform: translateY(-30px) translateX(-18px) rotate(-12deg); }
    }

    @keyframes float3-blog {
        0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
        25% { transform: translateY(-20px) translateX(20px) rotate(8deg); }
        75% { transform: translateY(-25px) translateX(-10px) rotate(-10deg); }
    }

    @keyframes float4-blog {
        0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
        33% { transform: translateY(-22px) translateX(-14px) rotate(-9deg); }
        66% { transform: translateY(-12px) translateX(16px) rotate(11deg); }
    }

    /* Animación de brillo/glow */
    @keyframes decorativeGlow-blog {
        0%, 100% { 
            filter: drop-shadow(0 0 8px rgba(1, 139, 176, 0.3)) brightness(1);
        }
        50% { 
            filter: drop-shadow(0 0 20px rgba(1, 139, 176, 0.5)) brightness(1.2);
        }
    }

    /* Animación de parpadeo suave */
    @keyframes decorativePulse-blog {
        0%, 100% { 
            opacity: 0.4;
        }
        50% { 
            opacity: 0.7;
        }
    }

    /* Rotación continua suave */
    @keyframes decorativeRotate-blog {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .floating-decorative-blog {
        will-change: transform, filter, opacity;
        transition: transform 0.3s ease;
        pointer-events: none;
        z-index: 1;
    }

    .floating-decorative-blog img {
        animation: decorativeRotate-blog 25s linear infinite;
        filter: drop-shadow(0 0 10px rgba(1, 139, 176, 0.3));
    }

    /* Diferentes velocidades de rotación */
    .floating-decorative-blog:nth-of-type(1) img {
        animation-duration: 30s;
        animation-delay: 0s;
    }
    
    .floating-decorative-blog:nth-of-type(2) img {
        animation-duration: 35s;
        animation-delay: -5s;
    }
    
    .floating-decorative-blog:nth-of-type(3) img {
        animation-duration: 28s;
        animation-delay: -7s;
    }
    
    .floating-decorative-blog:nth-of-type(4) img {
        animation-duration: 32s;
        animation-delay: -10s;
    }

    /* Animación de entrada para las tarjetas */
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.6s ease-out forwards;
        opacity: 0;
    }

    /* Animación para el icono de estrella */
    @keyframes star-pulse {
        0%, 100% {
            transform: scale(1) rotate(0deg);
        }
        50% {
            transform: scale(1.2) rotate(180deg);
        }
    }

    .material-icons.text-kibi-primary.text-4xl {
        animation: star-pulse 3s ease-in-out infinite;
    }

    /* Efecto de brillo en las tarjetas al hover */
    article.group:hover {
        box-shadow: 0 20px 40px rgba(1, 139, 176, 0.15) !important;
    }

    /* Animación suave para el badge destacado */
    @keyframes badge-bounce {
        0%, 100% {
            transform: translateY(0) scale(1);
        }
        50% {
            transform: translateY(-5px) scale(1.05);
        }
    }

    article .absolute.top-4.right-4 span {
        animation: badge-bounce 2s ease-in-out infinite;
    }

    /* Animación para el icono de artículo */
    @keyframes article-icon-float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-10px) rotate(5deg);
        }
    }

    .material-icons.text-kibi-primary.text-5xl {
        animation: article-icon-float 4s ease-in-out infinite;
    }

    /* Efecto de ondas en las tarjetas */
    @keyframes card-ripple {
        0% {
            box-shadow: 0 0 0 0 rgba(1, 139, 176, 0.4);
        }
        100% {
            box-shadow: 0 0 0 20px rgba(1, 139, 176, 0);
        }
    }

    article.group:hover::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 1rem;
        animation: card-ripple 1.5s ease-out infinite;
        pointer-events: none;
        z-index: 0;
    }

    /* Animación para el input de búsqueda */
    .relative input:focus {
        animation: input-glow 2s ease-in-out infinite;
    }

    @keyframes input-glow {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(1, 139, 176, 0.2);
        }
        50% {
            box-shadow: 0 0 0 4px rgba(1, 139, 176, 0.1);
        }
    }
</style>
@endpush
@endsection

