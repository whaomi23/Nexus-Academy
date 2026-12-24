@extends('NexusAcademy.layouts.auth')

@section('title', 'Nexus Academy - Detalle de Contacto')

@push('styles')
<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: .5;
        }
    }
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .animate-fadeIn {
        animation: fadeIn 0.3s ease-out;
    }
    .animate-pulse-slow {
        animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    .animate-slideIn {
        animation: slideIn 0.4s ease-out;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .metric-card {
        background: linear-gradient(135deg, rgba(255,255,255,1) 0%, rgba(249,250,251,1) 100%);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .progress-bar {
        position: relative;
        overflow: hidden;
    }
    .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background-image: linear-gradient(
            -45deg,
            rgba(255, 255, 255, .2) 25%,
            transparent 25%,
            transparent 50%,
            rgba(255, 255, 255, .2) 50%,
            rgba(255, 255, 255, .2) 75%,
            transparent 75%,
            transparent
        );
        background-size: 1rem 1rem;
        animation: progress-bar-stripes 1s linear infinite;
    }
    @keyframes progress-bar-stripes {
        0% {
            background-position: 1rem 0;
        }
        100% {
            background-position: 0 0;
        }
    }
</style>
@endpush

@section('content')
@php
    // Función para obtener el código de bandera según el estado
    function getFlagCode($estado) {
        $estadosFlags = [
            'CDMX' => 'mx',
            'Ciudad de México' => 'mx',
            'México' => 'mx',
            'Jalisco' => 'mx',
            'Nuevo León' => 'mx',
            'Puebla' => 'mx',
            'Veracruz' => 'mx',
            'Guanajuato' => 'mx',
            'Yucatán' => 'mx',
            'Quintana Roo' => 'mx',
            'Chihuahua' => 'mx',
            'Sonora' => 'mx',
            'Coahuila' => 'mx',
            'Tamaulipas' => 'mx',
            'Michoacán' => 'mx',
            'Oaxaca' => 'mx',
            'Chiapas' => 'mx',
            'Tabasco' => 'mx',
            'Campeche' => 'mx',
            'Durango' => 'mx',
            'Sinaloa' => 'mx',
            'Zacatecas' => 'mx',
            'San Luis Potosí' => 'mx',
            'Aguascalientes' => 'mx',
            'Querétaro' => 'mx',
            'Hidalgo' => 'mx',
            'Tlaxcala' => 'mx',
            'Morelos' => 'mx',
            'Guerrero' => 'mx',
            'Colima' => 'mx',
            'Nayarit' => 'mx',
            'Baja California' => 'mx',
            'Baja California Sur' => 'mx',
        ];

        return $estadosFlags[$estado] ?? 'mx';
    }

    // Configuración de status con iconos
    $statusConfig = [
        'nuevo' => [
            'class' => 'bg-green-100 text-green-800 border-green-200',
            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'text' => 'Nuevo',
            'color' => 'green'
        ],
        'contactado' => [
            'class' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
            'text' => 'Contactado',
            'color' => 'yellow'
        ],
        'interesado' => [
            'class' => 'bg-purple-100 text-purple-800 border-purple-200',
            'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
            'text' => 'Interesado',
            'color' => 'purple'
        ],
        'no_interesado' => [
            'class' => 'bg-red-100 text-red-800 border-red-200',
            'icon' => 'M6 18L18 6M6 6l12 12',
            'text' => 'No Interesado',
            'color' => 'red'
        ],
        'convertido' => [
            'class' => 'bg-blue-100 text-blue-800 border-blue-200',
            'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
            'text' => 'Convertido',
            'color' => 'blue'
        ],
    ];
    $currentStatus = $statusConfig[$contacto->status] ?? $statusConfig['nuevo'];
@endphp

<section class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/20 to-indigo-50/20 py-6 md:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Los mensajes de éxito/error se mostrarán con SweetAlert2 -->

        <!-- Breadcrumb -->
        <nav class="mb-6" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li>
                    <a href="{{ route('nexus_academy.dashboard') }}" class="flex items-center text-slate-600 hover:text-indigo-600 transition-colors font-medium">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Inicio
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li>
                    <a href="{{ route('nexus_academy.dashboard') }}" class="text-slate-600 hover:text-indigo-600 transition-colors font-medium">
                        Dashboard
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li>
                    <a href="{{ route('nexus_academy.contacts.index') }}" class="text-slate-600 hover:text-indigo-600 transition-colors font-medium">
                        Contactanos
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li class="text-slate-900 font-semibold" aria-current="page">
                    Detalle
                </li>
            </ol>
        </nav>

        <!-- Header con Avatar y Info Principal -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-6 md:p-8 mb-8 border border-slate-200/60 relative overflow-hidden">
            <!-- Decoración de fondo mejorada -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-400/10 via-indigo-400/10 to-purple-400/10 rounded-full blur-3xl -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-gradient-to-br from-emerald-400/10 via-teal-400/10 to-cyan-400/10 rounded-full blur-3xl -ml-36 -mb-36"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-gradient-to-br from-purple-400/5 to-pink-400/5 rounded-full blur-3xl"></div>
            
            <div class="relative flex flex-col lg:flex-row items-start lg:items-start justify-between gap-6">
                <div class="flex items-start space-x-6 flex-1 w-full">
                    <!-- Avatar Mejorado -->
                    <div class="relative group flex-shrink-0">
                        <div class="w-28 h-28 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 rounded-3xl flex items-center justify-center text-white text-4xl font-extrabold shadow-2xl hover:shadow-indigo-500/50 transition-all duration-300 transform hover:scale-110 relative z-10 ring-4 ring-white/50">
                            @php
                                $inicialNombre = strtoupper(substr($contacto->nombre, 0, 1));
                                $inicialApellido = $contacto->apellidos ? strtoupper(substr($contacto->apellidos, 0, 1)) : '';
                                echo $inicialNombre . $inicialApellido;
                            @endphp
                        </div>
                        <!-- Anillo decorativo animado -->
                        <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-indigo-400 to-purple-500 opacity-0 group-hover:opacity-30 blur-2xl transition-opacity duration-300"></div>
                        <!-- Status Badge Mejorado -->
                        <div class="absolute -bottom-1 -right-1 w-12 h-12 {{ $currentStatus['class'] }} rounded-2xl border-4 border-white flex items-center justify-center shadow-2xl z-20 ring-2 ring-slate-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $currentStatus['icon'] }}"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Información Principal -->
                    <div class="flex-1 min-w-0">
                        <div class="mb-4">
                            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold bg-gradient-to-r from-slate-900 via-indigo-800 to-slate-900 bg-clip-text text-transparent leading-tight">{{ $contacto->nombre_completo }}</h1>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5 mb-3">
                            <!-- ID Badge -->
                            <div class="flex items-center space-x-2 px-3.5 py-2 bg-gradient-to-br from-slate-50 via-blue-50/60 to-indigo-50/40 backdrop-blur-sm rounded-xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all hover:border-blue-300/60">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                <span class="font-bold text-slate-800 text-sm">{{ $contacto->id }}</span>
                            </div>
                            <div class="flex items-center space-x-2 px-3.5 py-2 bg-gradient-to-r from-slate-50 to-blue-50/50 backdrop-blur-sm rounded-xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
                                </svg>
                                <span class="font-semibold text-slate-800 text-sm">{{ $contacto->puesto }}</span>
                            </div>
                            <div class="flex items-center space-x-2 px-3.5 py-2 bg-gradient-to-r from-slate-50 to-indigo-50/50 backdrop-blur-sm rounded-xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <span class="font-semibold text-slate-800 text-sm">{{ $contacto->institucion }}</span>
                            </div>
                            <!-- Tipo de Solicitud Badge mejorado -->
                            <div class="flex items-center space-x-2 px-3.5 py-2 bg-gradient-to-r {{ $contacto->tipo_solicitud === 'experiencia_vr' ? 'from-blue-600 to-indigo-600' : 'from-emerald-600 to-teal-600' }} text-white rounded-xl border-2 border-white/50 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="font-bold text-xs">{{ $contacto->tipo_solicitud_formateado }}</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="flex items-center space-x-2 px-3.5 py-2 bg-gradient-to-r from-slate-50 to-amber-50/50 backdrop-blur-sm rounded-xl border border-slate-200/60 shadow-sm">
                                <span class="fi fi-{{ getFlagCode($contacto->estado) }} text-xl shadow-sm"></span>
                                <span class="text-slate-700 font-semibold text-sm">{{ $contacto->ciudad }}, {{ $contacto->estado }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Acciones Rápidas Mejoradas - Ahora en el lado derecho -->
                <div class="flex flex-col gap-2.5 lg:flex-shrink-0 w-full lg:w-auto">
                    @if($contacto->email_contact)
                    <a href="{{ route('nexus_academy.contacts.email.show', $contacto) }}"
                       class="flex items-center justify-center px-5 py-3 w-full lg:w-[170px] bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-600 hover:from-blue-700 hover:via-indigo-700 hover:to-blue-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl font-semibold group transform hover:scale-[1.02]">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Email</span>
                    </a>
                    @endif

                    @if($contacto->whatsapp)
                    <a href="{{ route('nexus_academy.contacts.whatsapp.show', $contacto) }}"
                       class="flex items-center justify-center px-5 py-3 w-full lg:w-[170px] bg-gradient-to-r from-emerald-600 via-green-600 to-emerald-600 hover:from-emerald-700 hover:via-green-700 hover:to-emerald-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl font-semibold group transform hover:scale-[1.02]">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                    @endif

                    <a href="tel:{{ $contacto->celular }}"
                       class="flex items-center justify-center px-5 py-3 w-full lg:w-[170px] bg-white hover:bg-slate-50 text-slate-700 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md border-2 border-slate-200 font-semibold group transform hover:scale-[1.02]">
                        <svg class="w-5 h-5 text-slate-600 mr-2 group-hover:text-indigo-600 transition-colors flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                        </svg>
                        <span>Llamar</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Métricas Destacadas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-6 md:mb-8">
            @php
                $diasDesdeContacto = $contacto->contactado_at ? $contacto->contactado_at->diffInDays(now()) : null;
            @endphp
            
            <!-- Status Actual -->
            <div class="metric-card bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border border-slate-200/60 hover-lift transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 {{ $currentStatus['class'] }} rounded-xl shadow-sm">
                        <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $currentStatus['icon'] }}"></path>
                        </svg>
                    </div>
                    <span class="px-3 py-1.5 {{ $currentStatus['class'] }} text-xs font-bold rounded-xl border">{{ $currentStatus['text'] }}</span>
                </div>
                <h3 class="text-lg md:text-xl font-extrabold text-slate-900 mb-1 capitalize">{{ $currentStatus['text'] }}</h3>
                <p class="text-xs md:text-sm text-slate-600 font-medium">Estado del lead</p>
            </div>

            <!-- Último Contacto -->
            <div class="metric-card bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border border-slate-200/60 hover-lift transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-emerald-100 to-green-100 rounded-xl shadow-sm">
                        <svg class="w-6 h-6 md:w-7 md:h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    @if($contacto->contactado_at)
                        <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-200">Activo</span>
                    @else
                        <span class="px-3 py-1.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl border border-slate-200">Pendiente</span>
                    @endif
                </div>
                @if($contacto->contactado_at)
                    <h3 class="text-lg md:text-xl font-extrabold text-slate-900 mb-1">{{ $diasDesdeContacto ?? 0 }}</h3>
                    <p class="text-xs md:text-sm text-slate-600 font-medium">Días desde último contacto</p>
                @else
                    <h3 class="text-lg md:text-xl font-extrabold text-slate-900 mb-1">-</h3>
                    <p class="text-xs md:text-sm text-slate-600 font-medium">Aún no contactado</p>
                @endif
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
            <!-- Información Principal -->
            <div class="lg:col-span-2 space-y-5 md:space-y-6">
                <!-- Información de Contacto -->
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-6 md:p-8 border border-slate-200/60 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-6 md:mb-8">
                        <div class="flex items-center space-x-3 md:space-x-4">
                            <div class="p-3 md:p-4 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 rounded-xl md:rounded-2xl shadow-lg">
                                <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">Información de Contacto</h2>
                                <p class="text-xs md:text-sm text-slate-600 font-medium mt-1">Datos completos del lead</p>
                            </div>
                        </div>
                        <!-- Tags de Información -->
                        <div class="hidden md:flex items-center space-x-2">
                            @if($contacto->whatsapp)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full border border-green-300 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                WhatsApp
                            </span>
                            @endif
                            @if($contacto->email_contact)
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full border border-blue-300 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                                Email
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- Email -->
                        <div class="bg-gradient-to-br from-white to-blue-50/30 rounded-xl md:rounded-2xl p-5 md:p-6 border border-blue-100/60 hover:border-blue-300 hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-md">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                        </svg>
                                    </div>
                                    <label class="text-sm font-bold text-slate-800">Email</label>
                                    <!-- Tag de Email -->
                                    @if($contacto->email_contact)
                                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center shadow-lg">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                @if($contacto->email_contact)
                                <a href="{{ route('nexus_academy.contacts.email.show', $contacto) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-full transition-all shadow-md hover:shadow-lg flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    Enviar
                                </a>
                                @endif
                            </div>
                            <div class="flex items-center justify-between">
                                <a href="mailto:{{ $contacto->email }}" class="text-slate-900 font-bold hover:text-indigo-600 transition-colors text-lg">{{ $contacto->email }}</a>
                                <a href="mailto:{{ $contacto->email }}" class="opacity-0 group-hover:opacity-100 transition-opacity p-2 hover:bg-blue-100 rounded-xl">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Teléfono -->
                        <div class="bg-gradient-to-br from-white to-emerald-50/30 rounded-xl md:rounded-2xl p-5 md:p-6 border border-emerald-100/60 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="p-3 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl shadow-md">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                        </svg>
                                    </div>
                                    <label class="text-sm font-bold text-slate-800">Teléfono</label>
                                    <!-- Tag de WhatsApp -->
                                    @if($contacto->whatsapp)
                                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                @if($contacto->whatsapp)
                                <a href="{{ route('nexus_academy.contacts.whatsapp.show', $contacto) }}" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-full transition-all shadow-md hover:shadow-lg flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                    </svg>
                                    WhatsApp
                                </a>
                                @endif
                            </div>
                            <div class="flex items-center justify-between">
                                <a href="tel:{{ $contacto->celular }}" class="text-slate-900 font-bold hover:text-emerald-600 transition-colors text-lg">{{ $contacto->celular }}</a>
                                <a href="tel:{{ $contacto->celular }}" class="opacity-0 group-hover:opacity-100 transition-opacity p-2 hover:bg-emerald-100 rounded-xl">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Institución -->
                        <div class="bg-gradient-to-br from-white to-purple-50/30 rounded-2xl p-6 border border-purple-100/60 hover:border-purple-300 hover:shadow-xl transition-all">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="p-3 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-slate-800">Institución</label>
                            </div>
                            <p class="text-slate-900 font-extrabold text-xl">{{ $contacto->institucion }}</p>
                            @if($contacto->sitio_web)
                            <a href="{{ $contacto->sitio_web }}" target="_blank" class="mt-2 inline-flex items-center text-xs text-purple-600 hover:text-purple-800 font-semibold">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                Visitar sitio web
                            </a>
                            @endif
                        </div>

                        <!-- Puesto -->
                        <div class="bg-gradient-to-br from-white to-green-50/50 rounded-xl p-5 border-2 border-green-100 hover:border-green-300 hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="p-2 bg-gradient-to-br from-green-400 to-green-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Puesto</label>
                            </div>
                            <p class="text-gray-900 font-bold text-lg">{{ $contacto->puesto }}</p>
                        </div>

                        <!-- Ubicación -->
                        <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-xl p-5 border-2 border-orange-100 hover:border-orange-300 hover:shadow-lg transition-all md:col-span-2">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="p-2 bg-gradient-to-br from-orange-400 to-orange-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Ubicación</label>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="fi fi-{{ getFlagCode($contacto->estado) }} text-2xl shadow-sm"></span>
                                <div>
                                    <p class="text-gray-900 font-bold text-lg">{{ $contacto->ciudad }}</p>
                                    <p class="text-gray-600 text-sm">{{ $contacto->estado }}, México</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pipeline de Ventas Educativas -->
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-6 md:p-8 border border-slate-200/60 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-6 md:mb-8">
                        <div class="flex items-center space-x-3 md:space-x-4">
                            <div class="p-3 md:p-4 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 rounded-xl md:rounded-2xl shadow-lg">
                                <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">Pipeline de Ventas</h2>
                                <p class="text-xs md:text-sm text-slate-600 font-medium mt-1">Progreso del lead educativo</p>
                            </div>
                        </div>
                    </div>

                    <!-- Progreso del Pipeline Mejorado -->
                    <div class="mb-8">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div class="flex flex-col items-center p-4 bg-white rounded-xl border-2 border-green-500 hover:shadow-lg transition-all">
                                <div class="w-4 h-4 bg-green-500 rounded-full mb-2 animate-pulse-slow"></div>
                                <span class="text-xs font-semibold text-center text-gray-700">Lead Calificado</span>
                                <span class="text-xs text-gray-500 mt-1">Completado</span>
                            </div>
                            @php
                                $demoCompletada = false;
                                $fechaDemoTimestamp = null;
                                if($contacto->demo_programada) {
                                    // Parsear la fecha y comparar directamente
                                    $fechaDemo = \Carbon\Carbon::parse($contacto->demo_programada);
                                    $ahora = \Carbon\Carbon::now();
                                    // Verificar si la fecha de demo ya pasó
                                    $demoCompletada = $fechaDemo->lte($ahora);
                                    // Guardar timestamp para JavaScript
                                    $fechaDemoTimestamp = $fechaDemo->timestamp * 1000; // Convertir a milisegundos para JavaScript
                                }
                            @endphp
                            <div id="demo-programada-card" class="flex flex-col items-center p-4 bg-white rounded-xl border-2 {{ $demoCompletada ? 'border-yellow-500' : ($contacto->demo_programada ? 'border-yellow-300' : 'border-gray-200') }} hover:shadow-lg transition-all" 
                                 @if($contacto->demo_programada) data-demo-timestamp="{{ $fechaDemoTimestamp }}" @endif>
                                <div id="demo-indicator" class="w-4 h-4 {{ $demoCompletada ? 'bg-yellow-500 animate-pulse-slow' : ($contacto->demo_programada ? 'bg-yellow-300' : 'bg-gray-300') }} rounded-full mb-2"></div>
                                <span class="text-xs font-semibold text-center text-gray-700">Demo Programada</span>
                                @if($contacto->demo_programada)
                                    @php
                                        $fechaDemoFormato = \Carbon\Carbon::parse($contacto->demo_programada)->timezone('America/Mexico_City')->format('d/m/Y H:i');
                                    @endphp
                                    <span id="demo-fecha" class="text-xs text-yellow-600 mt-1 font-semibold">{{ $fechaDemoFormato }}</span>
                                    <span id="demo-estado" class="text-xs {{ $demoCompletada ? 'text-green-600 font-semibold' : 'text-orange-500' }} mt-1">{{ $demoCompletada ? '✓ Completada' : 'Programada' }}</span>
                                @else
                                    <span class="text-xs text-gray-500 mt-1">Pendiente</span>
                                @endif
                            </div>
                            <div class="flex flex-col items-center p-4 bg-white rounded-xl border-2 {{ $contacto->status == 'interesado' || $contacto->status == 'convertido' ? 'border-purple-500' : 'border-gray-200' }} hover:shadow-lg transition-all">
                                <div class="w-4 h-4 {{ $contacto->status == 'interesado' || $contacto->status == 'convertido' ? 'bg-purple-500 animate-pulse-slow' : 'bg-gray-300' }} rounded-full mb-2"></div>
                                <span class="text-xs font-semibold text-center text-gray-700">Propuesta Enviada</span>
                                <span class="text-xs text-gray-500 mt-1">{{ $contacto->status == 'interesado' || $contacto->status == 'convertido' ? 'Completado' : 'Pendiente' }}</span>
                            </div>
                            <div class="flex flex-col items-center p-4 bg-white rounded-xl border-2 {{ $contacto->status == 'convertido' ? 'border-blue-500' : 'border-gray-200' }} hover:shadow-lg transition-all">
                                <div class="w-4 h-4 {{ $contacto->status == 'convertido' ? 'bg-blue-500 animate-pulse-slow' : 'bg-gray-300' }} rounded-full mb-2"></div>
                                <span class="text-xs font-semibold text-center text-gray-700">Acceso Otorgado</span>
                                <span class="text-xs text-gray-500 mt-1">{{ $contacto->status == 'convertido' ? 'Completado' : 'Pendiente' }}</span>
                            </div>
                        </div>

                        <!-- Barra de Progreso Mejorada -->
                        <div class="w-full bg-slate-200 rounded-full h-5 overflow-hidden progress-bar shadow-inner">
                            @php
                                $progress = 25;
                                $progressColor = 'from-blue-500 to-blue-600';
                                
                                // Si hay fecha de demo programada Y ya pasó la fecha/hora, avanzar a 50%
                                if($contacto->demo_programada) {
                                    // Parsear la fecha y comparar directamente (ambas en UTC)
                                    $fechaDemo = \Carbon\Carbon::parse($contacto->demo_programada);
                                    $ahora = \Carbon\Carbon::now();
                                    
                                    // Solo avanzar si la fecha de demo ya pasó (menor o igual a ahora)
                                    if($fechaDemo->lte($ahora)) {
                                        $progress = 50;
                                        $progressColor = 'from-yellow-500 to-yellow-600';
                                    }
                                }
                                
                                // Si el status es 'interesado', avanzar a 75%
                                if($contacto->status == 'interesado') {
                                    $progress = 75;
                                    $progressColor = 'from-purple-500 to-purple-600';
                                }
                                
                                // Si el status es 'convertido', completar al 100%
                                if($contacto->status == 'convertido') {
                                    $progress = 100;
                                    $progressColor = 'from-green-500 to-green-600';
                                }
                            @endphp
                            <div id="progress-bar-fill" class="bg-gradient-to-r {{ $progressColor }} h-4 rounded-full transition-all duration-1000 ease-out relative" style="width: {{ $progress }}%" 
                                 data-progress="{{ $progress }}" 
                                 data-status="{{ $contacto->status }}"
                                 @if($contacto->demo_programada) data-demo-timestamp="{{ $fechaDemoTimestamp }}" @endif>
                                <div class="absolute inset-0 bg-white opacity-20 animate-pulse-slow"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <p id="progress-text" class="text-sm font-extrabold text-slate-800">{{ $progress }}% completado</p>
                            <div class="flex items-center space-x-1">
                                @for($i = 1; $i <= 4; $i++)
                                    <div id="progress-dot-{{ $i }}" class="w-2 h-2 rounded-full {{ ($i * 25) <= $progress ? 'bg-green-500' : 'bg-gray-300' }} transition-colors"></div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <!-- Próximas Acciones Educativas -->
                    <div class="bg-gradient-to-r from-blue-50 via-purple-50 to-pink-50 rounded-xl p-6 border-2 border-blue-200">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                Próximas Acciones
                            </h3>
                        </div>
                        <div class="space-y-3">
                            @if($contacto->status == 'nuevo')
                            <div class="flex items-center justify-between p-4 bg-white rounded-xl border-2 border-blue-200 shadow-md hover:shadow-lg transition-all hover-lift animate-slideIn">
                                <div class="flex items-center space-x-4">
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-900 block">Llamada inicial</span>
                                        <span class="text-sm text-gray-600">Calificar necesidades del cliente</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Hoy</span>
                            </div>
                            @endif

                            @if($contacto->status == 'contactado')
                            <div class="flex items-center justify-between p-4 bg-white rounded-xl border-2 border-yellow-200 shadow-md hover:shadow-lg transition-all hover-lift animate-slideIn">
                                <div class="flex items-center space-x-4">
                                    <div class="p-2 bg-yellow-100 rounded-lg">
                                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-900 block">Programar demo de Nexus Academy</span>
                                        <span class="text-sm text-gray-600">Mostrar funcionalidades de la plataforma</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Esta semana</span>
                            </div>
                            @endif

                            @if($contacto->status == 'interesado')
                            <div class="flex items-center justify-between p-4 bg-white rounded-xl border-2 border-purple-200 shadow-md hover:shadow-lg transition-all hover-lift animate-slideIn">
                                <div class="flex items-center space-x-4">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-900 block">Enviar propuesta comercial</span>
                                        <span class="text-sm text-gray-600">Incluir precios y condiciones</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full animate-pulse">Urgente</span>
                            </div>
                            @endif

                            @if($contacto->status == 'convertido')
                            <div class="flex items-center justify-between p-4 bg-white rounded-xl border-2 border-green-200 shadow-md hover:shadow-lg transition-all hover-lift animate-slideIn">
                                <div class="flex items-center space-x-4">
                                    <div class="p-2 bg-green-100 rounded-lg">
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-900 block">Configurar acceso a Nexus Academy</span>
                                        <span class="text-sm text-gray-600">Activar cuenta y capacitación</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Completado</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Información Educativa -->
                <div class="bg-gradient-to-br from-white via-green-50/30 to-blue-50/30 rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-6 md:p-8 border-2 border-green-100 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-5 md:mb-6">
                        <div class="flex items-center space-x-3 md:space-x-4">
                            <div class="p-3 bg-gradient-to-br from-green-500 to-blue-600 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl md:text-2xl font-bold text-gray-900">Información Educativa</h2>
                                <p class="text-xs md:text-sm text-gray-600">Análisis del potencial educativo</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $tipoInstitucion = 'Institución Educativa';
                            if(str_contains(strtolower($contacto->institucion), 'universidad') || str_contains(strtolower($contacto->institucion), 'university')) {
                                $tipoInstitucion = 'Universidad';
                            } elseif(str_contains(strtolower($contacto->institucion), 'instituto') || str_contains(strtolower($contacto->institucion), 'institute')) {
                                $tipoInstitucion = 'Instituto Tecnológico';
                            } elseif(str_contains(strtolower($contacto->institucion), 'colegio') || str_contains(strtolower($contacto->institucion), 'school')) {
                                $tipoInstitucion = 'Colegio Privado';
                            } elseif(str_contains(strtolower($contacto->institucion), 'escuela')) {
                                $tipoInstitucion = 'Escuela';
                            }

                            $nivelEducativo = 'Por determinar';
                            if(str_contains(strtolower($contacto->puesto), 'director') || str_contains(strtolower($contacto->puesto), 'rector')) {
                                $nivelEducativo = 'Educación Superior';
                            } elseif(str_contains(strtolower($contacto->puesto), 'coordinador')) {
                                $nivelEducativo = 'Educación Media Superior';
                            } elseif(str_contains(strtolower($contacto->puesto), 'profesor') || str_contains(strtolower($contacto->puesto), 'maestro')) {
                                $nivelEducativo = 'Educación Básica';
                            }

                            $estudiantesPotencial = 'Por evaluar';
                            if(str_contains(strtolower($contacto->institucion), 'universidad')) {
                                $estudiantesPotencial = '500-2000+ estudiantes';
                            } elseif(str_contains(strtolower($contacto->institucion), 'instituto')) {
                                $estudiantesPotencial = '200-1000 estudiantes';
                            } elseif(str_contains(strtolower($contacto->institucion), 'colegio')) {
                                $estudiantesPotencial = '100-500 estudiantes';
                            }

                            $presupuestoEstimado = 'Por determinar';
                            if(str_contains(strtolower($contacto->institucion), 'universidad')) {
                                $presupuestoEstimado = '$50,000 - $200,000/año';
                            } elseif(str_contains(strtolower($contacto->institucion), 'instituto')) {
                                $presupuestoEstimado = '$20,000 - $80,000/año';
                            } elseif(str_contains(strtolower($contacto->institucion), 'colegio')) {
                                $presupuestoEstimado = '$10,000 - $40,000/año';
                            }
                        @endphp

                        <!-- Tipo de Institución -->
                        <div class="bg-gradient-to-br from-white to-blue-50/50 rounded-xl p-5 border-2 border-blue-100 hover:border-blue-300 hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="p-2 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Tipo de Institución</label>
                            </div>
                            <p class="text-gray-900 font-bold text-lg">{{ $tipoInstitucion }}</p>
                        </div>

                        <!-- Nivel Educativo -->
                        <div class="bg-gradient-to-br from-white to-purple-50/50 rounded-xl p-5 border-2 border-purple-100 hover:border-purple-300 hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="p-2 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Nivel Educativo</label>
                            </div>
                            <p class="text-gray-900 font-bold text-lg">{{ $nivelEducativo }}</p>
                        </div>

                        <!-- Potencial de Estudiantes -->
                        <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-xl p-5 border-2 border-orange-100 hover:border-orange-300 hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="p-2 bg-gradient-to-br from-orange-400 to-orange-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Potencial de Estudiantes</label>
                            </div>
                            <p class="text-gray-900 font-bold text-lg">{{ $estudiantesPotencial }}</p>
                        </div>

                        <!-- Presupuesto Estimado -->
                        <div class="bg-gradient-to-br from-white to-green-50/50 rounded-xl p-5 border-2 border-green-100 hover:border-green-300 hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="p-2 bg-gradient-to-br from-green-400 to-green-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Presupuesto Estimado</label>
                            </div>
                            <p class="text-gray-900 font-bold text-lg">{{ $presupuestoEstimado }}</p>
                        </div>
                    </div>
                </div>

                <!-- Timeline de Actividades -->
                <div class="bg-gradient-to-br from-white via-purple-50/30 to-blue-50/30 rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-6 md:p-8 border-2 border-purple-100 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-5 md:mb-6">
                        <div class="flex items-center space-x-3 md:space-x-4">
                            <div class="p-3 bg-gradient-to-br from-purple-500 to-blue-600 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl md:text-2xl font-bold text-gray-900">Historial de Actividades</h2>
                                <p class="text-xs md:text-sm text-gray-600">Timeline del contacto</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 relative">
                        <!-- Línea vertical del timeline -->
                        <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gradient-to-b from-blue-300 via-purple-300 to-green-300 hidden md:block"></div>
                        
                        <!-- Actividad: Registro -->
                        <div class="flex items-start space-x-4 p-5 bg-gradient-to-r from-blue-50 to-white rounded-xl border-l-4 border-blue-500 shadow-md hover:shadow-lg transition-all relative z-10 hover-lift">
                            <div class="flex-shrink-0 relative z-10">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-lg ring-4 ring-white">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <p class="text-base font-bold text-gray-900">Contacto Registrado</p>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Inicio</span>
                                </div>
                                <p class="text-sm text-gray-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $contacto->created_at->setTimezone('America/Mexico_City')->format('d/m/Y') }} a las {{ $contacto->created_at->setTimezone('America/Mexico_City')->format('H:i') }}
                                </p>
                            </div>
                        </div>

                        <!-- Actividad: Status Cambiado -->
                        <div class="flex items-start space-x-4 p-5 bg-gradient-to-r from-purple-50 to-white rounded-xl border-l-4 {{ $contacto->status == 'nuevo' ? 'border-green-500' : ($contacto->status == 'contactado' ? 'border-yellow-500' : ($contacto->status == 'interesado' ? 'border-purple-500' : ($contacto->status == 'convertido' ? 'border-blue-500' : 'border-red-500'))) }} shadow-md hover:shadow-lg transition-all relative z-10 hover-lift">
                            <div class="flex-shrink-0 relative z-10">
                                <div class="w-12 h-12 {{ $currentStatus['class'] }} rounded-full flex items-center justify-center shadow-lg ring-4 ring-white">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $currentStatus['icon'] }}"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <p class="text-base font-bold text-gray-900">Status: {{ $currentStatus['text'] }}</p>
                                    <span class="px-2 py-1 {{ $currentStatus['class'] }} text-xs font-bold rounded-full border">Actual</span>
                                </div>
                                <p class="text-sm text-gray-600">Estado actual del lead en el pipeline</p>
                            </div>
                        </div>

                        <!-- Actividad: Último Contacto -->
                        @if($contacto->contactado_at)
                        <div class="flex items-start space-x-4 p-5 bg-gradient-to-r from-green-50 to-white rounded-xl border-l-4 border-green-500 shadow-md hover:shadow-lg transition-all relative z-10 hover-lift">
                            <div class="flex-shrink-0 relative z-10">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-lg ring-4 ring-white animate-pulse-slow">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <p class="text-base font-bold text-gray-900">Último Contacto</p>
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">{{ $diasDesdeContacto }} {{ $diasDesdeContacto == 1 ? 'día' : 'días' }}</span>
                                </div>
                                <p class="text-sm text-gray-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $contacto->contactado_at->setTimezone('America/Mexico_City')->format('d/m/Y') }} a las {{ $contacto->contactado_at->setTimezone('America/Mexico_City')->format('H:i') }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Información de la Solicitud -->
                <div class="bg-gradient-to-br from-white via-indigo-50/30 to-purple-50/30 rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-6 md:p-8 border-2 border-indigo-100 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-5 md:mb-6">
                        <div class="flex items-center space-x-3 md:space-x-4">
                            <div class="p-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl md:text-2xl font-bold text-gray-900">Solicitud del Cliente</h2>
                                <p class="text-xs md:text-sm text-gray-600">Información de la solicitud enviada</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Tipo de Solicitud -->
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-6 border-2 border-indigo-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg shadow-md">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                        </svg>
                                    </div>
                                    <label class="text-sm font-bold text-gray-800">Tipo de Solicitud</label>
                                </div>
                                <span class="px-4 py-2 bg-gradient-to-r {{ $contacto->tipo_solicitud === 'experiencia_vr' ? 'from-blue-500 to-cyan-600' : 'from-green-500 to-emerald-600' }} text-white rounded-lg font-bold shadow-lg">
                                    {{ $contacto->tipo_solicitud_formateado }}
                                </span>
                            </div>
                            <p class="text-gray-700 font-semibold">
                                @if($contacto->tipo_solicitud === 'experiencia_vr')
                                    El cliente está interesado en conocer la <strong>Experiencia VR</strong> de Nexus Academy
                                @else
                                    El cliente solicita una <strong>Demo</strong> de la plataforma Nexus Academy
                                @endif
                            </p>
                        </div>

                        <!-- Asunto -->
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border-2 border-blue-200">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="p-2 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Asunto</label>
                            </div>
                            <p class="text-gray-900 font-bold text-lg">{{ $contacto->asunto }}</p>
                        </div>

                        <!-- Mensaje/Comentarios -->
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 border-2 border-purple-200">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="p-2 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                    </svg>
                                </div>
                                <label class="text-sm font-bold text-gray-800">Mensaje / Comentarios</label>
                            </div>
                            <div class="bg-white rounded-lg p-5 border-2 border-purple-100">
                                <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $contacto->mensaje ?: 'No se proporcionó mensaje adicional.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notas de Seguimiento -->
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-6 md:p-8 border border-gray-100 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-5 md:mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 md:p-3 bg-yellow-100 rounded-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Notas de Seguimiento</h2>
                        </div>
                    </div>

                    @php
                        // Manejar compatibilidad hacia atrás: si notas es un string, convertirlo a array
                        $notas = $contacto->notas;
                        if (is_string($notas) && !empty($notas)) {
                            $notas = [[
                                'texto' => $notas,
                                'fecha' => $contacto->created_at->toDateTimeString(),
                                'usuario' => 'Sistema',
                            ]];
                        } elseif (!is_array($notas)) {
                            $notas = [];
                        }
                    @endphp

                    @if(count($notas) > 0)
                        <div class="space-y-4">
                            @foreach($notas as $index => $nota)
                                @php
                                    // Manejar diferentes formatos de notas
                                    if (is_string($nota)) {
                                        $fechaNota = $contacto->created_at->setTimezone('America/Mexico_City');
                                        $usuarioNota = 'Sistema';
                                        $textoNota = $nota;
                                    } else {
                                        $fechaNota = isset($nota['fecha']) 
                                            ? \Carbon\Carbon::parse($nota['fecha'])->setTimezone('America/Mexico_City')
                                            : ($contacto->created_at ?? \Carbon\Carbon::now())->setTimezone('America/Mexico_City');
                                        $usuarioNota = $nota['usuario'] ?? 'Sistema';
                                        $textoNota = $nota['texto'] ?? '';
                                    }
                                @endphp
                                @if(!empty($textoNota))
                                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-6 border border-gray-200 hover:shadow-md transition-shadow">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                                {{ strtoupper(substr($usuarioNota, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-800">{{ $usuarioNota }}</p>
                                                <p class="text-xs text-gray-500">
                                                    {{ $fechaNota->format('d/m/Y') }} a las {{ $fechaNota->format('H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="prose max-w-none">
                                        <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $textoNota }}</p>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            <p class="text-gray-500 italic">No hay notas de seguimiento registradas</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Panel Lateral -->
            <div class="space-y-5 md:space-y-6">
                <!-- Status -->
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl md:rounded-3xl shadow-md hover:shadow-xl p-5 md:p-6 border border-slate-200/60 hover-lift transition-all duration-300">
                    <div class="flex items-center space-x-3 mb-5 md:mb-6">
                        <div class="p-3 bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 rounded-xl shadow-lg">
                            <svg class="w-6 h-6 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $currentStatus['icon'] }}"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg md:text-xl font-extrabold text-slate-900">Status Actual</h3>
                            <p class="text-xs text-slate-600 font-medium">Estado del lead</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="inline-flex items-center space-x-3 px-6 py-4 rounded-2xl text-lg font-extrabold {{ $currentStatus['class'] }} border-2 shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $currentStatus['icon'] }}"></path>
                            </svg>
                            <span>{{ $currentStatus['text'] }}</span>
                        </div>
                    </div>

                    <!-- Cambiar Status -->
                    <form id="update-status-form" method="POST" action="{{ route('nexus_academy.contacts.update-status', $contacto) }}" class="bg-slate-50/50 rounded-2xl p-5 border border-slate-200/60">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                    Cambiar Status
                                </label>
                                <select name="status" class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white font-semibold shadow-sm hover:border-indigo-400 transition-colors">
                                    @foreach($statusConfig as $key => $config)
                                        <option value="{{ $key }}" {{ $contacto->status == $key ? 'selected' : '' }}>
                                            {{ $config['text'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Fecha de Demo Programada
                                </label>
                                <input type="datetime-local" id="demo_programada" name="demo_programada" 
                                       value="{{ old('demo_programada', $contacto->demo_programada ? $contacto->demo_programada->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white font-semibold shadow-sm hover:border-emerald-400 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Agregar Notas
                                </label>
                                <textarea id="notas-textarea" name="notas" rows="4" placeholder="Escribe tus notas de seguimiento aquí..."
                                          class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 resize-none shadow-sm hover:border-indigo-400 transition-colors">{{ old('notas') }}</textarea>
                            </div>
                            <button type="submit" class="w-full px-6 py-4 bg-gradient-to-r from-indigo-600 via-blue-600 to-indigo-600 hover:from-indigo-700 hover:via-blue-700 hover:to-indigo-700 text-white rounded-xl transition-all duration-300 font-extrabold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Actualizar Status
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Preferencias de Contacto -->
                <div class="bg-gradient-to-br from-white to-green-50/30 rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border-2 border-green-100 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-5 md:mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="p-3 bg-gradient-to-br from-green-500 to-blue-600 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg md:text-xl font-bold text-gray-900">Preferencias</h3>
                                <p class="text-xs text-gray-600">Métodos de contacto</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-5 {{ $contacto->whatsapp ? 'bg-gradient-to-r from-green-50 to-green-100/50 border-2 border-green-300' : 'bg-gray-50 border-2 border-gray-200' }} rounded-xl hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 {{ $contacto->whatsapp ? 'bg-gradient-to-br from-green-500 to-green-600' : 'bg-gray-300' }} rounded-xl shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-bold {{ $contacto->whatsapp ? 'text-green-800' : 'text-gray-600' }} block">WhatsApp</span>
                                    <span class="text-xs {{ $contacto->whatsapp ? 'text-green-600' : 'text-gray-500' }}">Mensajería instantánea</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                @if($contacto->whatsapp)
                                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                @else
                                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-5 {{ $contacto->email_contact ? 'bg-gradient-to-r from-blue-50 to-blue-100/50 border-2 border-blue-300' : 'bg-gray-50 border-2 border-gray-200' }} rounded-xl hover:shadow-lg transition-all">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 {{ $contacto->email_contact ? 'bg-gradient-to-br from-blue-500 to-blue-600' : 'bg-gray-300' }} rounded-xl shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-bold {{ $contacto->email_contact ? 'text-blue-800' : 'text-gray-600' }} block">Email</span>
                                    <span class="text-xs {{ $contacto->email_contact ? 'text-blue-600' : 'text-gray-500' }}">Correo electrónico</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                @if($contacto->email_contact)
                                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                @else
                                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Registro -->
                <div class="bg-gradient-to-br from-white to-gray-50/30 rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border-2 border-gray-200 hover-lift transition-all duration-300">
                    <div class="flex items-center justify-between mb-5 md:mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="p-3 bg-gradient-to-br from-gray-500 to-gray-600 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg md:text-xl font-bold text-gray-900">Información</h3>
                                <p class="text-xs text-gray-600">Metadatos del contacto</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-white rounded-xl border-2 border-blue-100 hover:border-blue-300 transition-all">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-800 block">Registrado</span>
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-gray-700 bg-white px-3 py-1 rounded-lg border border-gray-200">{{ $contacto->created_at->setTimezone('America/Mexico_City')->format('d/m/Y') }}</span>
                        </div>

                        @if($contacto->contactado_at)
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-white rounded-xl border-2 border-green-100 hover:border-green-300 transition-all">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-800 block">Último contacto</span>
                                    <span class="text-xs text-gray-500">{{ $diasDesdeContacto }} {{ $diasDesdeContacto == 1 ? 'día' : 'días' }} atrás</span>
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-gray-700 bg-white px-3 py-1 rounded-lg border border-gray-200">{{ $contacto->contactado_at->setTimezone('America/Mexico_City')->format('d/m/Y') }}</span>
                        </div>
                        @endif

                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-white rounded-xl border-2 border-purple-100 hover:border-purple-300 transition-all">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-800 block">ID de Contacto</span>
                                    <span class="text-xs text-gray-500">Identificador único</span>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-gray-900 font-mono bg-white px-3 py-1 rounded-lg border border-gray-200">#{{ $contacto->id }}</span>
                        </div>
                    </div>
                </div>

                <!-- Acciones Peligrosas -->
                <div class="bg-gradient-to-br from-red-50 via-white to-red-50/30 rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border-2 border-red-300 hover-lift transition-all duration-300">
                    <div class="flex items-center space-x-3 mb-5 md:mb-6">
                        <div class="p-3 bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg">
                            <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg md:text-xl font-bold text-red-700">Zona de Peligro</h3>
                            <p class="text-xs text-red-600">Acciones irreversibles</p>
                        </div>
                    </div>

                    <button type="button"
                            onclick="confirmDelete({{ $contacto->id }}, {{ json_encode($contacto->nombre_completo) }}, {{ json_encode($contacto->email) }})"
                            class="w-full flex items-center justify-center px-6 py-4 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-xl transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Eliminar Contacto
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- El modal de eliminación ahora se maneja con SweetAlert2 -->

@push('scripts')
<script>
    // Mostrar mensajes de sesión con SweetAlert2 al cargar la página
    @if(session('success'))
        Swal.fire({
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#7C3AED',
            confirmButtonText: 'Perfecto',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Error',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Entendido',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        });
    @endif

    function confirmDelete(contactId, contactName, contactEmail) {
        Swal.fire({
            title: '¿Eliminar Contacto?',
            html: `
                <div class="text-left">
                    <p class="mb-4 text-gray-600">Esta acción no se puede deshacer. Se eliminará permanentemente el contacto:</p>
                    <div class="bg-red-50 border-2 border-red-200 rounded-xl p-4">
                        <p class="font-semibold text-gray-900 mb-1">${contactName}</p>
                        <p class="text-sm text-gray-600">${contactEmail}</p>
                    </div>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Sí, Eliminar',
            cancelButtonText: 'Cancelar',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold',
                cancelButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Crear formulario para enviar la petición DELETE
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("nexus_academy.contacts.destroy", ":id") }}'.replace(':id', contactId);
                
                // Agregar CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                // Agregar método DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                // Agregar al body y enviar
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Manejar el envío del formulario de actualización de status
    document.getElementById('update-status-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const formData = new FormData(form);
        const notasTextarea = document.getElementById('notas-textarea');
        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        
        // Deshabilitar el botón y mostrar estado de carga
        submitButton.disabled = true;
        submitButton.innerHTML = `
            <span class="flex items-center justify-center">
                <svg class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Actualizando...
            </span>
        `;

        // Enviar formulario vía AJAX
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al actualizar el status');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Limpiar el campo de notas después de enviar exitosamente
                notasTextarea.value = '';
                
                // Restaurar el botón
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;
                
                // Mostrar SweetAlert2 de éxito
                Swal.fire({
                    title: '¡Éxito!',
                    text: data.message || 'Estado actualizado correctamente',
                    icon: 'success',
                    confirmButtonColor: '#7C3AED',
                    confirmButtonText: 'Perfecto',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl',
                        title: 'text-2xl font-bold text-gray-800',
                        content: 'text-gray-600',
                        confirmButton: 'px-6 py-3 rounded-lg font-semibold'
                    }
                }).then(() => {
                    // Recargar la página para mostrar los cambios
                    window.location.reload();
                });
            } else {
                throw new Error(data.message || 'Error al actualizar el status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Restaurar el botón
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
            
            // Mostrar mensaje de error con SweetAlert2
            Swal.fire({
                title: 'Error',
                text: error.message || 'Hubo un problema al actualizar el status. Por favor, inténtalo de nuevo.',
                icon: 'error',
                confirmButtonColor: '#EF4444',
                confirmButtonText: 'Entendido',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    title: 'text-2xl font-bold text-gray-800',
                    content: 'text-gray-600',
                    confirmButton: 'px-6 py-3 rounded-lg font-semibold'
                }
            });
        });
    });

    // Función para actualizar el progreso cuando la fecha de demo haya pasado
    function actualizarProgresoDemo() {
        const progressBar = document.getElementById('progress-bar-fill');
        const demoCard = document.getElementById('demo-programada-card');
        const demoIndicator = document.getElementById('demo-indicator');
        const demoEstado = document.getElementById('demo-estado');
        const progressText = document.getElementById('progress-text');
        
        if (!progressBar) return;
        
        const demoTimestamp = progressBar.getAttribute('data-demo-timestamp');
        const currentProgress = parseInt(progressBar.getAttribute('data-progress')) || 25;
        const status = progressBar.getAttribute('data-status');
        
        // Si no hay fecha de demo programada, no hacer nada
        if (!demoTimestamp) return;
        
        const ahora = Date.now();
        const fechaDemo = parseInt(demoTimestamp);
        const tiempoRestante = fechaDemo - ahora;
        
        // Si la fecha de demo ya pasó y el progreso está en 25%
        if (ahora >= fechaDemo && currentProgress < 50 && status !== 'interesado' && status !== 'convertido') {
            // Actualizar barra de progreso
            progressBar.style.width = '50%';
            progressBar.className = 'bg-gradient-to-r from-yellow-500 to-yellow-600 h-4 rounded-full transition-all duration-1000 ease-out relative';
            progressBar.setAttribute('data-progress', '50');
            
            // Actualizar texto de progreso
            if (progressText) {
                progressText.textContent = '50% completado';
            }
            
            // Actualizar puntos indicadores
            for (let i = 1; i <= 4; i++) {
                const dot = document.getElementById(`progress-dot-${i}`);
                if (dot) {
                    if (i * 25 <= 50) {
                        dot.classList.remove('bg-gray-300');
                        dot.classList.add('bg-green-500');
                    }
                }
            }
            
            // Actualizar card de demo programada
            if (demoCard) {
                demoCard.classList.remove('border-yellow-300', 'border-gray-200');
                demoCard.classList.add('border-yellow-500');
            }
            
            if (demoIndicator) {
                demoIndicator.classList.remove('bg-yellow-300', 'bg-gray-300');
                demoIndicator.classList.add('bg-yellow-500', 'animate-pulse-slow');
            }
            
            if (demoEstado) {
                demoEstado.textContent = '✓ Completada';
                demoEstado.classList.remove('text-orange-500');
                demoEstado.classList.add('text-green-600', 'font-semibold');
            }
        }
        
        // Retornar el tiempo restante para determinar el intervalo de verificación
        return tiempoRestante;
    }
    
    // Función para configurar el intervalo de verificación dinámico
    function configurarVerificacionProgreso() {
        const progressBar = document.getElementById('progress-bar-fill');
        if (!progressBar) return;
        
        const demoTimestamp = progressBar.getAttribute('data-demo-timestamp');
        if (!demoTimestamp) return;
        
        const ahora = Date.now();
        const fechaDemo = parseInt(demoTimestamp);
        const tiempoRestante = fechaDemo - ahora;
        
        // Si ya pasó, verificar cada minuto
        if (tiempoRestante <= 0) {
            actualizarProgresoDemo();
            setInterval(actualizarProgresoDemo, 60000); // 1 minuto
            return;
        }
        
        // Si falta menos de 1 hora, verificar cada 10 segundos
        if (tiempoRestante <= 3600000) { // 1 hora en ms
            actualizarProgresoDemo();
            setInterval(actualizarProgresoDemo, 10000); // 10 segundos
            return;
        }
        
        // Si falta menos de 1 día, verificar cada minuto
        if (tiempoRestante <= 86400000) { // 1 día en ms
            actualizarProgresoDemo();
            setInterval(actualizarProgresoDemo, 60000); // 1 minuto
            return;
        }
        
        // Si falta más de 1 día, verificar cada 5 minutos
        actualizarProgresoDemo();
        setInterval(actualizarProgresoDemo, 300000); // 5 minutos
    }
    
    // Verificar inmediatamente al cargar
    actualizarProgresoDemo();
    
    // Configurar verificación periódica según qué tan cerca esté la fecha
    configurarVerificacionProgreso();
</script>
@endpush
@endsection
