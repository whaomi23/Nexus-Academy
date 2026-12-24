<!-- Hero Section Premium con Animación AOS -->
<div class="relative overflow-hidden min-h-[60vh] flex items-center">
    <!-- Background Image from Unsplash -->
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2072&q=80" 
             alt="Background" 
             class="w-full h-full object-cover">
        <!-- Overlay gradient for better text readability -->
        <div class="absolute inset-0 bg-gradient-to-br from-kibi-primary/80 via-kibi-primary/70 to-kibi-secondary/80"></div>
        <!-- Additional overlay for depth -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/30"></div>
        <!-- Decorative elements -->
        <div class="absolute top-20 left-20 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-60 h-60 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Breadcrumb -->
    <div class="absolute top-0 left-0 right-0 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 md:pt-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li>
                    <a href="{{ route('nexus_academy.dashboard') }}" class="flex items-center text-white/80 hover:text-white transition-colors font-medium drop-shadow-md">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Inicio
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li>
                    <a href="{{ route('nexus_academy.dashboard') }}" class="text-white/80 hover:text-white transition-colors font-medium drop-shadow-md">
                        Dashboard
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li class="text-white font-semibold drop-shadow-md" aria-current="page">
                    Artículos
                </li>
            </ol>
        </nav>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 lg:px-8 py-32 text-center">
        <!-- Título -->
        <h1 data-aos="fade-down" data-aos-duration="900"
            class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6 drop-shadow-lg">
            Gestión de Artículos - Nexus Academy
        </h1>

        <!-- Descripción -->
        <p data-aos="fade-down" data-aos-delay="150"
           class="text-xl text-white/90 max-w-3xl mx-auto mb-8 leading-relaxed drop-shadow-md">
            Administra todos tus artículos de Nexus Academy con control total, organiza contenidos y mantén tu plataforma actualizada.
        </p>

        <!-- Rol -->
        @php
            $user = auth('nexus_academy')->user();
            $nombreRol = $user ? $user->nombre_rol : 'Usuario';
        @endphp
        <div data-aos="fade-up" data-aos-delay="250" class="mb-14">
            <span class="inline-flex items-center px-6 py-2 bg-white/20 backdrop-blur-lg border border-white/30 rounded-full text-white shadow-lg">
                <span class="material-icons text-white text-sm mr-2">admin_panel_settings</span>
                {{ $nombreRol }} – Panel Nexus Academy
            </span>
        </div>

        <!-- Stats -->
        <div class="flex flex-col sm:flex-row justify-center gap-6 mb-16" data-aos="fade-up" data-aos-delay="350">
            <div class="px-6 py-4 bg-white/90 backdrop-blur-md rounded-xl shadow-lg border border-white/30 flex items-center gap-2">
                <span class="material-icons text-kibi-primary">analytics</span>
                <span class="font-medium text-slate-700">{{ $articulos->total() }} Artículos</span>
            </div>
            <div class="px-6 py-4 bg-white/90 backdrop-blur-md rounded-xl shadow-lg border border-white/30 flex items-center gap-2">
                <span class="material-icons text-kibi-secondary">visibility</span>
                <span class="font-medium text-slate-700">{{ $articulos->where('status', 'publicado')->count() }} Publicados</span>
            </div>
        </div>

        <!-- Botón -->
        <div data-aos="zoom-in" data-aos-delay="450">
            <button onclick="openCreateModal()"
                    class="group relative inline-flex items-center px-12 py-5 bg-gradient-to-r from-kibi-primary via-kibi-accent to-kibi-secondary text-white font-bold rounded-xl shadow-lg hover:scale-[1.05] transition duration-300">
                <span class="material-icons mr-2">add_circle_outline</span>
                Nuevo Artículo Nexus Academy
            </button>
        </div>
    </div>
</div>
