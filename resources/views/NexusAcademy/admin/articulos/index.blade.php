@extends('NexusAcademy.layouts.auth')

@section('title', 'Artículos Nexus Academy - Nexus Academy')

@section('content')
    <div class="min-h-screen bg-white">
        <!-- Hero Section -->
        @include('NexusAcademy.admin.articulos.components.admin.admin-hero', ['articulos' => $articulos])

        <!-- Content Section -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <!-- Espaciado adicional para acercar el filtro al contenido -->
            <div class="relative z-20 mb-8"></div>
            <!-- Elementos de parallax -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="parallax-element" data-speed="0.3" style="top: 10%; left: 10%;">
                    <div class="w-32 h-32 bg-kibi-primary/10 rounded-full blur-xl animate-pulse"></div>
                </div>
                <div class="parallax-element" data-speed="0.7" style="top: 60%; right: 15%;">
                    <div class="w-24 h-24 bg-kibi-secondary/10 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
                </div>
                <div class="parallax-element" data-speed="0.4" style="bottom: 20%; left: 20%;">
                    <div class="w-40 h-40 bg-kibi-highlight/10 rounded-full blur-xl animate-pulse" style="animation-delay: 2s;"></div>
                </div>
            </div>

            <!-- Category Filters Carousel -->
            @include('NexusAcademy.admin.articulos.components.catalog.category-filters', ['categorias' => $categorias ?? []])

            <!-- Success Message - Se mostrará con SweetAlert -->
            @if(session('success'))
                <div id="success-message" data-message="{{ session('success') }}" class="hidden"></div>
            @endif

            <!-- Articles Grid -->
            @include('NexusAcademy.admin.articulos.components.admin.admin-articles-grid', ['articulos' => $articulos])
        </div>
    </div>

    <!-- Incluir modales como componentes -->
    @include('NexusAcademy.admin.articulos.components.modals.articulo-create')
    @include('NexusAcademy.admin.articulos.components.modals.articulo-edit')
    @include('NexusAcademy.admin.articulos.components.modals.articulo-delete')

@endsection
<!-- Scripts -->
@push('scripts')
    <script src="{{ asset('js/nexus-academy/summernote-config.js') }}"></script>
    <script src="{{ asset('js/nexus-academy/articulos-admin.js') }}"></script>
    <script src="{{ asset('js/nexus-academy/creador-category-carousel.js') }}"></script>
    <script>
        // Mostrar mensaje de éxito de la sesión con SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                const message = successMessage.getAttribute('data-message');
                Swal.fire({
                    title: '¡Éxito!',
                    text: message,
                    icon: 'success',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#10b981',
                    timer: 3000,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl'
                    }
                });
            }
        });
    </script>
@endpush
