@extends('KIBI.layouts.public')

@section('title', 'Blog y Descargas - KIBI SoftLinkIA')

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

        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto py-20">
            <div class="mb-6">
                <span class="text-kibi-primary text-sm font-medium uppercase tracking-wider">KIBI RESOURCES</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-slate-800 mb-6 leading-tight">
                <span class="bg-gradient-to-r from-slate-800 via-kibi-primary to-kibi-accent bg-clip-text text-transparent">
                    Blog y Descargas
                </span>
            </h1>
            <p class="text-lg md:text-xl text-gray-700 max-w-2xl mx-auto">
                Explora artículos técnicos, guías prácticas y recursos descargables para potenciar tu conocimiento
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Tabs Navigation -->
        <div class="flex justify-center mb-12">
            <div class="inline-flex bg-white rounded-xl p-1 shadow-lg border border-gray-200">
                <button onclick="showSection('blog')" id="tab-blog" class="tab-button active px-8 py-3 rounded-lg font-semibold text-sm md:text-base transition-all duration-300 flex items-center gap-2">
                    <span class="material-icons text-lg">article</span>
                    <span>Blog</span>
                </button>
                <button onclick="showSection('descargas')" id="tab-descargas" class="tab-button px-8 py-3 rounded-lg font-semibold text-sm md:text-base transition-all duration-300 flex items-center gap-2">
                    <span class="material-icons text-lg">download</span>
                    <span>Descargas</span>
                </button>
            </div>
        </div>

        <!-- Blog Section -->
        <div id="section-blog" class="section-content">
            <!-- Search and Filters -->
            <div class="mb-8">
                <form method="GET" action="{{ route('kibi.blog-descargas') }}" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Buscar artículos..." 
                                class="w-full px-4 py-3 pl-12 rounded-xl border border-gray-300 focus:border-kibi-primary focus:ring-2 focus:ring-kibi-primary/20 outline-none transition-all"
                            >
                            <span class="material-icons absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">search</span>
                        </div>
                    </div>
                    <div class="md:w-64">
                        <select name="categoria" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-kibi-primary focus:ring-2 focus:ring-kibi-primary/20 outline-none transition-all">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias ?? [] as $categoria)
                                <option value="{{ $categoria }}" {{ request('categoria') == $categoria ? 'selected' : '' }}>
                                    {{ $categoria }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-kibi-primary text-white rounded-xl font-semibold hover:bg-kibi-accent transition-colors flex items-center justify-center gap-2">
                        <span class="material-icons">filter_list</span>
                        <span>Filtrar</span>
                    </button>
                </form>
            </div>

            <!-- Articles Grid -->
            @if(isset($articulos) && $articulos->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($articulos as $articulo)
                        <article class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02] cursor-pointer bg-white">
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
                                            <span class="px-2 py-1 bg-kibi-primary/10 text-kibi-primary text-xs font-medium rounded-lg">
                                                {{ $categoria }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Title -->
                                <h3 class="text-xl font-bold text-slate-800 mb-2 line-clamp-2 group-hover:text-kibi-primary transition-colors">
                                    {{ $articulo->titulo }}
                                </h3>

                                <!-- Subtitle -->
                                <p class="text-gray-600 text-sm line-clamp-2 mb-4">
                                    {{ $articulo->subtitulo ?? 'Sin descripción disponible' }}
                                </p>

                                <!-- Footer -->
                                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                    <span class="text-xs text-gray-500">{{ $articulo->created_at->format('d M Y') }}</span>
                                    <a href="{{ route('kibi.articulos.ver', $articulo) }}" class="text-kibi-primary font-semibold text-sm hover:text-kibi-accent transition-colors flex items-center gap-1">
                                        Leer más
                                        <span class="material-icons text-sm">arrow_forward</span>
                                    </a>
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
                    <h3 class="text-2xl font-bold text-slate-800 mb-3">No se encontraron artículos</h3>
                    <p class="text-gray-600 max-w-md mx-auto">Intenta ajustar tus filtros de búsqueda</p>
                </div>
            @endif
        </div>

        <!-- Descargas Section -->
        <div id="section-descargas" class="section-content hidden">
            <div class="text-center py-20">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-kibi-primary/20 to-kibi-secondary/20 rounded-3xl mb-6">
                    <span class="material-icons text-4xl text-kibi-primary">download</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-3">Recursos Descargables</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    Próximamente estarán disponibles recursos descargables como guías, plantillas y documentos útiles
                </p>
                
                <!-- Placeholder for future downloads -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                    <!-- Example Download Card -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-kibi-primary/10 rounded-xl flex items-center justify-center mb-4 mx-auto">
                            <span class="material-icons text-kibi-primary text-3xl">description</span>
                        </div>
                        <h4 class="font-bold text-slate-800 mb-2">Guía de Inicio</h4>
                        <p class="text-sm text-gray-600 mb-4">Próximamente</p>
                        <button disabled class="w-full px-4 py-2 bg-gray-200 text-gray-500 rounded-lg font-medium cursor-not-allowed">
                            Próximamente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .tab-button {
        color: #64748b;
    }
    .tab-button.active {
        background: linear-gradient(135deg, #02AFC9 0%, #0087AD 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(2, 175, 201, 0.3);
    }
    .section-content {
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function showSection(section) {
        // Hide all sections
        document.querySelectorAll('.section-content').forEach(el => {
            el.classList.add('hidden');
        });
        
        // Remove active class from all tabs
        document.querySelectorAll('.tab-button').forEach(el => {
            el.classList.remove('active');
        });
        
        // Show selected section
        document.getElementById('section-' + section).classList.remove('hidden');
        
        // Add active class to selected tab
        document.getElementById('tab-' + section).classList.add('active');
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Check if URL has hash for descargas
        if (window.location.hash === '#descargas') {
            showSection('descargas');
        } else {
            showSection('blog');
        }
    });
</script>
@endpush
@endsection

