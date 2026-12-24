@extends('NexusAcademy.layouts.auth')

@section('title', 'Nexus Academy Educación - Dashboard')

@section('content')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes shimmer {
        0% {
            background-position: -200px 0;
        }
        100% {
            background-position: calc(200px + 100%) 0;
        }
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes slideInFromTop {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes rotateIn {
        from {
            opacity: 0;
            transform: rotate(-180deg) scale(0.5);
        }
        to {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }
    }

    @keyframes glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        }
        50% {
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.6);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Animation classes */
    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .animate-fadeInLeft {
        animation: fadeInLeft 0.6s ease-out forwards;
    }

    .animate-fadeInRight {
        animation: fadeInRight 0.6s ease-out forwards;
    }

    .animate-pulse-slow {
        animation: pulse 2s ease-in-out infinite;
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }

    .animate-bounceIn {
        animation: bounceIn 0.8s ease-out forwards;
    }

    .animate-slideInFromTop {
        animation: slideInFromTop 0.7s ease-out forwards;
    }

    .animate-rotateIn {
        animation: rotateIn 0.8s ease-out forwards;
    }

    .animate-glow {
        animation: glow 2s ease-in-out infinite;
    }

    .animate-slideUp {
        animation: slideUp 0.5s ease-out forwards;
    }

    .animate-scaleIn {
        animation: scaleIn 0.4s ease-out forwards;
    }

    /* Gradient animation */
    .gradient-animated {
        background-size: 200% 200%;
        animation: gradientShift 3s ease infinite;
    }

    /* Shimmer effect for loading states */
    .shimmer {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200px 100%;
        animation: shimmer 1.5s infinite;
    }

    /* Staggered animations */
    .animate-delay-100 {
        animation-delay: 0.1s;
    }

    .animate-delay-200 {
        animation-delay: 0.2s;
    }

    .animate-delay-300 {
        animation-delay: 0.3s;
    }

    .animate-delay-400 {
        animation-delay: 0.4s;
    }

    .animate-delay-500 {
        animation-delay: 0.5s;
    }

    .animate-delay-600 {
        animation-delay: 0.6s;
    }

    .animate-delay-700 {
        animation-delay: 0.7s;
    }

    .animate-delay-800 {
        animation-delay: 0.8s;
    }

    .animate-delay-900 {
        animation-delay: 0.9s;
    }

    .animate-delay-1000 {
        animation-delay: 1s;
    }

    /* Hover animations */
    .hover-lift {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .hover-lift:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
    }

    .hover-glow:hover {
        box-shadow: 0 0 30px rgba(59, 130, 246, 0.4), 0 10px 30px -5px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }

    /* Enhanced stat cards */
    .stat-card {
        position: relative;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 100%);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, currentColor, transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .stat-card:hover::before {
        opacity: 0.6;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.5);
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* Quick access cards */
    .quick-access-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%);
        backdrop-filter: blur(10px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .quick-access-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
        transition: left 0.6s ease;
    }

    .quick-access-card:hover::before {
        left: 100%;
    }

    .quick-access-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 2px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 51, 234, 0.1));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .quick-access-card:hover::after {
        opacity: 1;
    }

    .quick-access-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.5);
    }

    /* Section divider */
    .section-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.3), transparent);
        margin: 2rem 0;
    }

    /* Glass morphism effect */
    .glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Enhanced chart containers */
    .chart-container {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .chart-container:hover {
        transform: translateY(-4px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* Icon container enhancements */
    .icon-container {
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .icon-container::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: inherit;
        background: inherit;
        opacity: 0.2;
        filter: blur(8px);
        transition: all 0.3s ease;
    }

    .stat-card:hover .icon-container::before {
        opacity: 0.4;
        filter: blur(12px);
    }

    /* Number counter animation */
    .stat-number {
        background: linear-gradient(135deg, currentColor 0%, currentColor 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
        letter-spacing: -0.02em;
    }

    /* Badge enhancements */
    .badge {
        position: relative;
        overflow: hidden;
    }

    .badge::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s ease, height 0.6s ease;
    }

    .badge:hover::before {
        width: 300px;
        height: 300px;
    }
</style>
    <!-- Background with enhanced gradient -->
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/40 to-indigo-50/60 relative overflow-hidden">
        <!-- Enhanced decorative elements -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-br from-blue-400/30 via-purple-400/20 to-pink-400/20 rounded-full blur-3xl -z-10 animate-pulse-slow"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-gradient-to-tr from-indigo-400/30 via-cyan-400/20 to-blue-400/20 rounded-full blur-3xl -z-10 animate-pulse-slow" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-purple-300/10 via-pink-300/10 to-blue-300/10 rounded-full blur-3xl -z-10"></div>

        <!-- Animated grid pattern -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] -z-10"></div>

        <!-- Container Principal -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12 relative z-10">
            <!-- Enhanced Welcome Header -->
            <div class="mb-10 lg:mb-14 animate-fadeInUp">
                <div class="glass rounded-3xl p-6 lg:p-10 shadow-2xl border border-white/40 relative overflow-hidden group">
                    <!-- Animated background gradient -->
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 via-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    <div class="relative flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 animate-fadeInLeft animate-delay-100">
                        <div class="relative">
                            <div class="w-20 h-20 lg:w-24 lg:h-24 bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl animate-bounceIn animate-delay-200 transform hover:scale-110 transition-transform duration-300 relative z-10">
                                <svg class="w-10 h-10 lg:w-12 lg:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                            <!-- Glow effect -->
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-600 rounded-2xl blur-xl opacity-50 animate-pulse-slow"></div>
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <h1 class="text-3xl sm:text-4xl lg:text-6xl font-extrabold bg-gradient-to-r from-slate-900 via-blue-900 via-indigo-900 to-purple-900 bg-clip-text text-transparent animate-slideInFromTop animate-delay-300 leading-tight">
                            Bienvenido a Nexus Academy Educación
                        </h1>
                            <p class="text-base sm:text-lg lg:text-xl text-slate-600 mt-3 animate-fadeInUp animate-delay-400 font-medium">Tu centro de aprendizaje y gestión integral</p>
                            <div class="mt-4 flex items-center justify-center sm:justify-start space-x-2 animate-fadeInUp animate-delay-500">
                                <div class="h-1 w-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full"></div>
                                <div class="h-1 w-2 bg-purple-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            @php
                $isAdmin = auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin();
                $isMarketing = auth('nexus_academy')->check() && auth('nexus_academy')->user()->isMarketing();
                $statsMargin = $isAdmin ? 'mb-8 lg:mb-12' : ($isMarketing ? 'mb-6 lg:mb-8' : 'mb-4');
            @endphp
            <div class="{{ $statsMargin }} animate-fadeInUp">
                @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isAdmin() || auth('nexus_academy')->user()->isMarketing()))
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 lg:mb-5">
                    <div class="mb-4 sm:mb-0">
                        <h2 class="text-2xl lg:text-3xl font-extrabold text-slate-900 animate-fadeInUp mb-2">Resumen de Estadísticas</h2>
                        <p class="text-sm lg:text-base text-slate-600 font-medium">Métricas clave del sistema en tiempo real</p>
                    </div>
                    <div class="hidden lg:flex items-center space-x-2">
                        <div class="h-1.5 w-16 bg-gradient-to-r from-purple-500 via-pink-500 to-rose-500 rounded-full animate-pulse-slow"></div>
                        <div class="h-1.5 w-3 bg-pink-500 rounded-full"></div>
                    </div>
                </div>
                @endif

                @php
                    $totalUsuarios = auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin() ? \App\Models\User::count() : 0;
                    $usuariosActivos = auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin() ? \App\Models\User::where('status', 'activo')->count() : 0;
                    $solicitudesPendientes = auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin() ? \App\Models\User::where('solicitud_marketing', 'pendiente')->count() : 0;
                @endphp

                @php
                    $gridCols = $isAdmin ? 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6' : ($isMarketing ? 'grid-cols-1 sm:grid-cols-3 lg:grid-cols-3' : 'grid-cols-1');
                    $gridGap = $isAdmin ? 'gap-4 lg:gap-5' : ($isMarketing ? 'gap-3 lg:gap-4' : 'gap-3');
                @endphp
                <div class="grid {{ $gridCols }} {{ $gridGap }}">
                    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
                    <!-- Total Usuarios -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-100 group overflow-hidden text-purple-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-purple-600/90 uppercase tracking-wider">Total Usuarios</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($totalUsuarios) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Registrados</p>
                        </div>
                    </div>

                    <!-- Usuarios Activos -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-200 group overflow-hidden text-green-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-green-600/90 uppercase tracking-wider">Activos</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($usuariosActivos) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Con acceso</p>
                        </div>
                    </div>

                    <!-- Solicitudes Pendientes -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-300 group overflow-hidden text-amber-600 {{ $solicitudesPendientes > 0 ? 'ring-2 ring-amber-300/50 shadow-amber-200/50' : '' }}">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-amber-600/90 uppercase tracking-wider">Pendientes</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 relative">
                                    @if($solicitudesPendientes > 0)
                                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-[10px] text-white font-bold animate-pulse ring-2 ring-white shadow-lg">{{ $solicitudesPendientes > 9 ? '9+' : $solicitudesPendientes }}</span>
                                    @endif
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($solicitudesPendientes) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Solicitudes</p>
                        </div>
                    </div>
                    @endif

                    @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isMarketing() || auth('nexus_academy')->user()->isAdmin()))
                    <!-- Total Contactos -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-400 group overflow-hidden text-blue-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-blue-600/90 uppercase tracking-wider">Contactos</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($contactStats['total'] ?? 0) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Total</p>
                        </div>
                    </div>

                    <!-- Contactos Este Mes -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-500 group overflow-hidden text-indigo-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-indigo-600/90 uppercase tracking-wider">Este Mes</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($contactStats['este_mes'] ?? 0) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">{{ now()->format('M') }}</p>
                        </div>
                    </div>

                    <!-- Contactos Pendientes -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-600 group overflow-hidden text-orange-600 {{ ($contactStats['pendientes'] ?? 0) > 0 ? 'ring-2 ring-orange-300/50 shadow-orange-200/50' : '' }}">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-orange-600/90 uppercase tracking-wider">Pendientes</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 relative">
                                    @if(($contactStats['pendientes'] ?? 0) > 0)
                                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-[10px] text-white font-bold animate-pulse ring-2 ring-white shadow-lg">{{ ($contactStats['pendientes'] ?? 0) > 9 ? '9+' : ($contactStats['pendientes'] ?? 0) }}</span>
                                    @endif
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($contactStats['pendientes'] ?? 0) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Por revisar</p>
                        </div>
                    </div>
                    @endif

                    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
                    <!-- Total Suscripciones -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-700 group overflow-hidden text-teal-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-teal-600/90 uppercase tracking-wider">Suscripciones</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($subscriptionStats['total'] ?? 0) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Newsletter</p>
                        </div>
                    </div>

                    <!-- Suscripciones Este Mes -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-800 group overflow-hidden text-cyan-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-cyan-600/90 uppercase tracking-wider">Este Mes</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($subscriptionStats['este_mes'] ?? 0) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">{{ now()->format('M') }}</p>
                        </div>
                    </div>

                    <!-- Suscripciones Con Promociones -->
                    <div class="stat-card rounded-2xl p-5 lg:p-6 animate-fadeInUp animate-delay-900 group overflow-hidden text-pink-600">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-pink-200/20 to-transparent rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[11px] font-bold text-pink-600/90 uppercase tracking-wider">Promociones</p>
                                <div class="icon-container w-10 h-10 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl lg:text-4xl font-black stat-number leading-none mb-2">{{ number_format($subscriptionStats['con_promociones'] ?? 0) }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">Con ofertas</p>
                        </div>
                    </div>
                    @endif
                </div>

                @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin() && $solicitudesPendientes > 0)
                <div class="mt-6 flex justify-center animate-fadeInUp animate-delay-1000">
                    <button onclick="verSolicitudesMarketing()" class="relative px-6 py-3 bg-gradient-to-r from-purple-500 via-pink-500 to-rose-500 hover:from-purple-600 hover:via-pink-600 hover:to-rose-600 text-white rounded-2xl transition-all duration-300 text-sm font-bold hover-lift whitespace-nowrap shadow-lg hover:shadow-xl overflow-hidden group">
                        <span class="relative z-10 flex items-center space-x-2">
                            <span>Ver Solicitudes</span>
                            <span class="px-2 py-0.5 bg-white/20 rounded-full text-xs font-bold">{{ $solicitudesPendientes }}</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-400 to-pink-400 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </div>
                @endif
            </div>

            <!-- Accesos Rápidos -->
            @php
                $quickAccessMargin = $isAdmin ? 'mb-10 lg:mb-16' : ($isMarketing ? 'mb-6 lg:mb-8' : 'mb-4');
            @endphp
            <div class="{{ $quickAccessMargin }} animate-fadeInUp">
                @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isAdmin() || auth('nexus_academy')->user()->isMarketing()))
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 lg:mb-6">
                    <div class="mb-4 sm:mb-0">
                        <h2 class="text-2xl lg:text-4xl font-extrabold text-slate-900 animate-fadeInUp mb-2">Accesos Rápidos</h2>
                        <p class="text-sm lg:text-base text-slate-600 font-medium">Navega rápidamente a las secciones principales del sistema</p>
                    </div>
                    <div class="hidden lg:flex items-center space-x-2">
                        <div class="h-1.5 w-20 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 rounded-full animate-pulse-slow"></div>
                        <div class="h-1.5 w-3 bg-purple-500 rounded-full"></div>
                    </div>
                </div>
                @endif
                @php
                    $quickAccessGridCols = $isAdmin ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-5' : ($isMarketing ? 'grid-cols-1 sm:grid-cols-3 lg:grid-cols-3' : 'grid-cols-1');
                @endphp
                <div class="grid {{ $quickAccessGridCols }} gap-5 lg:gap-6">
                    <!-- Artículos -->
                    <a href="{{ route('nexus_academy.articulos.catalogo') }}" class="quick-access-card group relative rounded-2xl border border-emerald-200/50 shadow-lg hover:shadow-2xl hover:border-emerald-300/70 animate-fadeInUp animate-delay-100 h-full flex flex-col">
                        <div class="p-6 flex-1 flex flex-col items-center text-center relative z-10">
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mb-4 mx-auto shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition-colors mb-2">Artículos</h3>
                            <p class="text-xs text-slate-600 mb-4 leading-relaxed flex-1">Explora nuestro catálogo de contenido educativo</p>
                            <div class="flex items-center justify-center text-emerald-600 text-sm font-semibold group-hover:text-emerald-700">
                                <span>Ver catálogo</span>
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isMarketing() || auth('nexus_academy')->user()->isAdmin()))
                    <!-- Administrar Artículos -->
                    <a href="{{ route('nexus_academy.articulos.admin') }}" class="quick-access-card group relative rounded-2xl border border-emerald-200/50 shadow-lg hover:shadow-2xl hover:border-emerald-300/70 animate-fadeInUp animate-delay-200 h-full flex flex-col">
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-emerald-100/90 text-emerald-700 text-xs font-bold rounded-lg z-20 shadow-md">Admin</span>
                        <div class="p-6 flex-1 flex flex-col items-center text-center relative z-10">
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mb-4 mx-auto shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition-colors mb-2">Administrar Artículos</h3>
                            <p class="text-xs text-slate-600 mb-4 leading-relaxed flex-1">Crea y gestiona contenido educativo</p>
                            <div class="flex items-center justify-center text-emerald-600 text-sm font-semibold group-hover:text-emerald-700">
                                <span>Ir a administración</span>
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                    @endif

                    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
                    <!-- Gestión de Usuarios -->
                    <a href="{{ route('nexus_academy.usuarios.index') }}" class="quick-access-card group relative rounded-2xl border border-purple-200/50 shadow-lg hover:shadow-2xl hover:border-purple-300/70 animate-fadeInUp animate-delay-300 h-full flex flex-col">
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-purple-100/90 text-purple-700 text-xs font-bold rounded-lg z-20 shadow-md">Admin</span>
                        <div class="p-6 flex-1 flex flex-col items-center text-center relative z-10">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 via-pink-500 to-rose-500 rounded-xl flex items-center justify-center mb-4 mx-auto shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 relative">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-purple-600 transition-colors mb-2">Usuarios</h3>
                            <p class="text-xs text-slate-600 mb-4 leading-relaxed flex-1">Gestiona usuarios y permisos del sistema</p>
                            <div class="flex items-center justify-center text-purple-600 text-sm font-semibold group-hover:text-purple-700">
                                <span>Ver usuarios</span>
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                    @endif

                    @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isMarketing() || auth('nexus_academy')->user()->isAdmin()))
                    <!-- Gestión de Contactos -->
                    <a href="{{ route('nexus_academy.contacts.index') }}" class="quick-access-card group relative rounded-2xl border border-blue-200/50 shadow-lg hover:shadow-2xl hover:border-blue-300/70 animate-fadeInUp animate-delay-400 h-full flex flex-col">
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-blue-100/90 text-blue-700 text-xs font-bold rounded-lg z-20 shadow-md">Marketing</span>
                        <div class="p-6 flex-1 flex flex-col items-center text-center relative z-10">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 rounded-xl flex items-center justify-center mb-4 mx-auto shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 relative">
                                @if(($contactStats['pendientes'] ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-xs text-white font-bold animate-pulse ring-2 ring-white shadow-lg">{{ ($contactStats['pendientes'] ?? 0) > 9 ? '9+' : ($contactStats['pendientes'] ?? 0) }}</span>
                                @endif
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-2">Contactos</h3>
                            <p class="text-xs text-slate-600 mb-4 leading-relaxed flex-1">Administra solicitudes y contactos de clientes</p>
                            <div class="flex items-center justify-center text-blue-600 text-sm font-semibold group-hover:text-blue-700">
                                <span>Ver contactos</span>
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                    @endif

                @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
                    <!-- Gestión de Suscripciones -->
                    <a href="{{ route('nexus_academy.subscriptions.index') }}" class="quick-access-card group relative rounded-2xl border border-emerald-200/50 shadow-lg hover:shadow-2xl hover:border-emerald-300/70 animate-fadeInUp animate-delay-500 h-full flex flex-col">
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-emerald-100/90 text-emerald-700 text-xs font-bold rounded-lg z-20 shadow-md">Admin</span>
                        <div class="p-6 flex-1 flex flex-col items-center text-center relative z-10">
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mb-4 mx-auto shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition-colors mb-2">Suscripciones</h3>
                            <p class="text-xs text-slate-600 mb-4 leading-relaxed flex-1">Gestiona suscripciones al newsletter</p>
                            <div class="flex items-center justify-center text-emerald-600 text-sm font-semibold group-hover:text-emerald-700">
                                <span>Ver suscripciones</span>
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                    @endif
                </div>
            </div>


            <!-- Gráficos -->
            @php
                $chartsMargin = $isAdmin ? 'mt-10 lg:mt-16' : ($isMarketing ? 'mt-6 lg:mt-8' : 'mt-4');
            @endphp
            <div class="{{ $chartsMargin }}">
                @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isAdmin() || auth('nexus_academy')->user()->isMarketing()))
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 lg:mb-6">
                    <div class="mb-4 sm:mb-0">
                        <h2 class="text-2xl lg:text-4xl font-extrabold text-slate-900 animate-fadeInUp mb-2">Análisis Visual</h2>
                        <p class="text-sm lg:text-base text-slate-600 font-medium">Tendencias y distribuciones de datos en tiempo real</p>
                    </div>
                    <div class="hidden lg:flex items-center space-x-2">
                        <div class="h-1.5 w-20 bg-gradient-to-r from-teal-500 via-cyan-500 to-blue-500 rounded-full animate-pulse-slow"></div>
                        <div class="h-1.5 w-3 bg-blue-500 rounded-full"></div>
                    </div>
                </div>
                @endif
                @php
                    // Determinar cuántos gráficos se mostrarán
                    $chartsCount = 0;
                    if($isAdmin) {
                        $chartsCount = 3; // Usuarios, Contactos, Suscripciones
                    } elseif($isMarketing) {
                        $chartsCount = 1; // Solo Contactos
                    }
                    $chartsGridCols = $isAdmin ? 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3' : ($isMarketing ? 'grid-cols-1 lg:grid-cols-1 max-w-2xl mx-auto' : 'grid-cols-1');
                @endphp
                <div class="grid {{ $chartsGridCols }} gap-5 lg:gap-6">
                    @php
                        // Datos para gráficos de usuarios (solo admin)
                        $usuariosInactivos = auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin() ? \App\Models\User::where('status', '!=', 'activo')->count() : 0;

                        // Datos para gráficos de contactos (últimos 6 meses)
                        $contactosPorMes = [];
                        if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isMarketing() || auth('nexus_academy')->user()->isAdmin())) {
                            for($i = 5; $i >= 0; $i--) {
                                $fecha = now()->subMonths($i);
                                $mes = $fecha->format('M');
                                $contactosPorMes[$mes] = \App\Models\NexusAcademyContact::whereYear('created_at', $fecha->year)
                                    ->whereMonth('created_at', $fecha->month)
                                    ->count();
                            }
                        } else {
                            // Inicializar con ceros si no tiene acceso
                            for($i = 5; $i >= 0; $i--) {
                                $fecha = now()->subMonths($i);
                                $mes = $fecha->format('M');
                                $contactosPorMes[$mes] = 0;
                            }
                        }

                        // Datos para gráficos de suscripciones (últimos 6 meses)
                        $suscripcionesPorMes = [];
                        if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin()) {
                            try {
                                // Verificar si la tabla existe antes de consultar
                                if(\Illuminate\Support\Facades\DB::getSchemaBuilder()->hasTable('subscriptions')) {
                                    for($i = 5; $i >= 0; $i--) {
                                        $fecha = now()->subMonths($i);
                                        $mes = $fecha->format('M');
                                        $suscripcionesPorMes[$mes] = \App\Models\Subscription::whereYear('created_at', $fecha->year)
                                            ->whereMonth('created_at', $fecha->month)
                                            ->count();
                                    }
                                } else {
                                    // Si la tabla no existe, inicializar con ceros
                                    for($i = 5; $i >= 0; $i--) {
                                        $fecha = now()->subMonths($i);
                                        $mes = $fecha->format('M');
                                        $suscripcionesPorMes[$mes] = 0;
                                    }
                                }
                            } catch (\Exception $e) {
                                // Si hay algún error, inicializar con ceros
                                for($i = 5; $i >= 0; $i--) {
                                    $fecha = now()->subMonths($i);
                                    $mes = $fecha->format('M');
                                    $suscripcionesPorMes[$mes] = 0;
                                }
                            }
                        } else {
                            // Inicializar con ceros si no tiene acceso
                            for($i = 5; $i >= 0; $i--) {
                                $fecha = now()->subMonths($i);
                                $mes = $fecha->format('M');
                                $suscripcionesPorMes[$mes] = 0;
                            }
                        }
                    @endphp

                    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
                    <!-- Gráfico de Usuarios -->
                    <div class="chart-container rounded-3xl p-5 lg:p-6 animate-fadeInUp animate-delay-400 hover-lift relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-purple-200/10 to-transparent rounded-full blur-3xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center mb-4 pb-3 border-b border-slate-200/50">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mr-3 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                                <h3 class="text-lg lg:text-xl font-bold text-slate-900">Distribución de Usuarios</h3>
                        </div>
                            <div style="height: 300px; position: relative;">
                            <canvas id="usuariosChart"></canvas>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isMarketing() || auth('nexus_academy')->user()->isAdmin()))
                    <!-- Gráfico de Contactos -->
                    <div class="chart-container rounded-3xl p-5 lg:p-6 animate-fadeInUp animate-delay-500 hover-lift relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-blue-200/10 to-transparent rounded-full blur-3xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center mb-4 pb-3 border-b border-slate-200/50">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg lg:text-xl font-bold text-slate-900">Contactos por Mes</h3>
                            </div>
                            <div style="height: 300px; position: relative;">
                                <canvas id="contactosChart"></canvas>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
                    <!-- Gráfico de Suscripciones -->
                    <div class="chart-container rounded-3xl p-5 lg:p-6 animate-fadeInUp animate-delay-600 hover-lift relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-teal-200/10 to-transparent rounded-full blur-3xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center mb-4 pb-3 border-b border-slate-200/50">
                                <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center mr-3 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg lg:text-xl font-bold text-slate-900">Suscripciones por Mes</h3>
                            </div>
                            <div style="height: 300px; position: relative;">
                                <canvas id="suscripcionesChart"></canvas>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Datos para gráficos
const usuariosData = {
    activos: {{ $usuariosActivos }},
    inactivos: {{ $usuariosInactivos }}
};

const contactosData = {
    labels: {!! json_encode(array_keys($contactosPorMes)) !!},
    values: {!! json_encode(array_values($contactosPorMes)) !!}
};

const suscripcionesData = {
    labels: {!! json_encode(array_keys($suscripcionesPorMes)) !!},
    values: {!! json_encode(array_values($suscripcionesPorMes)) !!}
};

// Inicializar gráficos cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar mensaje de bienvenida con SweetAlert
    @if(session('welcome_message'))
        const nombreCompleto = {!! json_encode(session('welcome_message')) !!};
        Swal.fire({
            title: '¡Hola, ' + nombreCompleto + '! 👋',
            html: '<p class="text-base text-slate-600 font-normal">Es un placer tenerte de vuelta. ¿En qué podemos ayudarte hoy?</p>',
            icon: 'success',
            iconColor: '#3b82f6',
            confirmButtonText: 'Comenzar',
            confirmButtonColor: '#3b82f6',
            timer: 4500,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-blue-100',
                title: 'text-2xl font-bold text-slate-900 mb-3',
                htmlContainer: 'text-slate-600 mb-4',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-300'
            },
            background: '#ffffff',
            backdrop: true,
            allowOutsideClick: true,
            allowEscapeKey: true,
            showCloseButton: false
        });
    @endif

    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
    // Gráfico de Usuarios (Doughnut)
    const usuariosCtx = document.getElementById('usuariosChart');
    if (usuariosCtx) {
        const gradient1 = usuariosCtx.getContext('2d').createLinearGradient(0, 0, 0, 400);
        gradient1.addColorStop(0, 'rgba(34, 197, 94, 0.9)');
        gradient1.addColorStop(1, 'rgba(16, 185, 129, 0.9)');

        const gradient2 = usuariosCtx.getContext('2d').createLinearGradient(0, 0, 0, 400);
        gradient2.addColorStop(0, 'rgba(239, 68, 68, 0.9)');
        gradient2.addColorStop(1, 'rgba(220, 38, 38, 0.9)');

        new Chart(usuariosCtx, {
            type: 'doughnut',
            data: {
                labels: ['Usuarios Activos', 'Usuarios Inactivos'],
                datasets: [{
                    data: [usuariosData.activos, usuariosData.inactivos],
                    backgroundColor: [gradient1, gradient2],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 3,
                    hoverOffset: 8,
                    cutout: '65%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 1500,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 13,
                                weight: '600',
                                family: "'Inter', sans-serif"
                            },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            color: '#475569'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 16,
                        titleFont: {
                            size: 14,
                            weight: '600',
                            family: "'Inter', sans-serif"
                        },
                        bodyFont: {
                            size: 13,
                            weight: '500',
                            family: "'Inter', sans-serif"
                        },
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        cornerRadius: 12,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                label += context.parsed + ' usuarios (' + percentage + '%)';
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }
    @endif

    @if(auth('nexus_academy')->check() && (auth('nexus_academy')->user()->isMarketing() || auth('nexus_academy')->user()->isAdmin()))
    // Gráfico de Contactos (Line)
    const contactosCtx = document.getElementById('contactosChart');
    if (contactosCtx) {
        const ctx = contactosCtx.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.3)');
        gradient.addColorStop(0.5, 'rgba(59, 130, 246, 0.15)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.05)');

        new Chart(contactosCtx, {
            type: 'line',
            data: {
                labels: contactosData.labels,
                datasets: [{
                    label: 'Contactos',
                    data: contactosData.values,
                    borderColor: 'rgba(59, 130, 246, 1)',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: 'rgba(59, 130, 246, 1)',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 3,
                    shadowOffsetX: 0,
                    shadowOffsetY: 4,
                    shadowBlur: 10,
                    shadowColor: 'rgba(59, 130, 246, 0.3)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 16,
                        titleFont: {
                            size: 14,
                            weight: '600',
                            family: "'Inter', sans-serif"
                        },
                        bodyFont: {
                            size: 13,
                            weight: '500',
                            family: "'Inter', sans-serif"
                        },
                        borderColor: 'rgba(59, 130, 246, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 12,
                        displayColors: false,
                        callbacks: {
                            title: function(context) {
                                return context[0].label;
                            },
                            label: function(context) {
                                return 'Contactos: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 11,
                                weight: '500',
                                family: "'Inter', sans-serif"
                            },
                            color: '#64748b',
                            padding: 10
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false,
                            lineWidth: 1
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11,
                                weight: '500',
                                family: "'Inter', sans-serif"
                            },
                            color: '#64748b',
                            padding: 10
                        },
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    }
                }
            }
        });
    }
    @endif

    @if(auth('nexus_academy')->check() && auth('nexus_academy')->user()->isAdmin())
    // Gráfico de Suscripciones (Bar)
    const suscripcionesCtx = document.getElementById('suscripcionesChart');
    if (suscripcionesCtx) {
        const ctx = suscripcionesCtx.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(20, 184, 166, 0.9)');
        gradient.addColorStop(0.5, 'rgba(13, 148, 136, 0.85)');
        gradient.addColorStop(1, 'rgba(15, 118, 110, 0.8)');

        new Chart(suscripcionesCtx, {
            type: 'bar',
            data: {
                labels: suscripcionesData.labels,
                datasets: [{
                    label: 'Suscripciones',
                    data: suscripcionesData.values,
                    backgroundColor: gradient,
                    borderColor: 'rgba(20, 184, 166, 1)',
                    borderWidth: 2,
                    borderRadius: {
                        topLeft: 12,
                        topRight: 12,
                        bottomLeft: 0,
                        bottomRight: 0
                    },
                    borderSkipped: false,
                    maxBarThickness: 50,
                    minBarLength: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 16,
                        titleFont: {
                            size: 14,
                            weight: '600',
                            family: "'Inter', sans-serif"
                        },
                        bodyFont: {
                            size: 13,
                            weight: '500',
                            family: "'Inter', sans-serif"
                        },
                        borderColor: 'rgba(20, 184, 166, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 12,
                        displayColors: false,
                        callbacks: {
                            title: function(context) {
                                return context[0].label;
                            },
                            label: function(context) {
                                return 'Suscripciones: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 11,
                                weight: '500',
                                family: "'Inter', sans-serif"
                            },
                            color: '#64748b',
                            padding: 10
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false,
                            lineWidth: 1
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11,
                                weight: '500',
                                family: "'Inter', sans-serif"
                            },
                            color: '#64748b',
                            padding: 10
                        },
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    }
                }
            }
        });
    }
    @endif
});

async function verSolicitudesMarketing() {
    try {
        const response = await fetch('{{ route("nexus_academy.solicitudes.marketing") }}', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const data = await response.json();

        if (data.success && data.solicitudes.length > 0) {
            let html = '<div class="text-left text-sm max-h-96 overflow-y-auto">';
            data.solicitudes.forEach((solicitud) => {
                const fecha = new Date(solicitud.updated_at).toLocaleDateString('es-ES', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                html += `
                    <div class="border border-slate-200 rounded-lg p-4 mb-4 bg-white">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h4 class="font-semibold text-slate-900">${solicitud.name} ${solicitud.apellido_paterno} ${solicitud.apellido_materno}</h4>
                                <p class="text-xs text-slate-600">${solicitud.email}</p>
                                <p class="text-xs text-slate-500 mt-1">Solicitado: ${fecha}</p>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="aprobarSolicitudMarketing(${solicitud.id})"
                                        class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs rounded-lg transition-colors">
                                    Aprobar
                                </button>
                                <button onclick="rechazarSolicitudMarketing(${solicitud.id})"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded-lg transition-colors">
                                    Rechazar
                                </button>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div>
                                <p class="text-xs font-semibold text-slate-700 mb-1">Motivo:</p>
                                <p class="text-xs text-slate-600 bg-slate-50 p-2 rounded">${solicitud.motivo_solicitud_marketing || 'No especificado'}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-700 mb-1">Experiencia:</p>
                                <p class="text-xs text-slate-600 bg-slate-50 p-2 rounded">${solicitud.experiencia_solicitud_marketing || 'No especificado'}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';

            await Swal.fire({
                title: 'Solicitudes de Marketing Pendientes',
                html: html,
                width: 800,
                showConfirmButton: false,
                showCloseButton: true,
                customClass: {
                    popup: 'text-left'
                }
            });
        } else {
            Swal.fire({
                title: 'Sin solicitudes',
                text: 'No hay solicitudes de marketing pendientes.',
                icon: 'info',
                confirmButtonColor: '#3b82f6'
            });
        }
        } catch (error) {
            Swal.fire({
                title: 'Error',
                text: 'Hubo un problema al cargar las solicitudes.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }

async function aprobarSolicitudMarketing(usuarioId) {
    const { value: comentario } = await Swal.fire({
        title: 'Aprobar Solicitud de Marketing',
        input: 'textarea',
        inputLabel: 'Comentario (opcional)',
        inputPlaceholder: 'Agrega un comentario sobre la aprobación...',
        inputAttributes: {
            'aria-label': 'Comentario sobre la aprobación'
        },
        showCancelButton: true,
        confirmButtonText: 'Aprobar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280'
    });

    if (comentario !== undefined) {
        try {
            const response = await fetch(`{{ url('nexus-academy/solicitudes-marketing') }}/${usuarioId}/aprobar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    comentario: comentario || null
                })
            });

            // Verificar si la respuesta es exitosa
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({
                    success: false,
                    message: `Error ${response.status}: ${response.statusText}`
                }));

                throw new Error(errorData.message || `Error ${response.status}: ${response.statusText}`);
            }

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    title: '¡Aprobado!',
                    text: data.message || 'El usuario ahora tiene el rol de marketing.',
                    icon: 'success',
                    confirmButtonColor: '#10b981'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Hubo un problema al aprobar la solicitud.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            console.error('Error al aprobar solicitud:', error);
            Swal.fire({
                title: 'Error',
                text: error.message || 'Hubo un problema al aprobar la solicitud. Por favor, intenta nuevamente.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

async function rechazarSolicitudMarketing(usuarioId) {
    const { value: motivo } = await Swal.fire({
        title: 'Rechazar Solicitud de Marketing',
        input: 'textarea',
        inputLabel: 'Motivo del rechazo <span class="text-red-500">*</span>',
        inputPlaceholder: 'Explica por qué se rechaza la solicitud...',
        inputAttributes: {
            'aria-label': 'Motivo del rechazo'
        },
        inputValidator: (value) => {
            if (!value) {
                return 'Debes proporcionar un motivo para rechazar la solicitud';
            }
        },
        showCancelButton: true,
        confirmButtonText: 'Rechazar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280'
    });

    if (motivo) {
        try {
            const response = await fetch(`{{ route('nexus_academy.solicitudes.marketing.rechazar', ':id') }}`.replace(':id', usuarioId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ motivo: motivo })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    title: 'Rechazada',
                    text: 'La solicitud ha sido rechazada.',
                    icon: 'success',
                    confirmButtonColor: '#ef4444'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Hubo un problema al rechazar la solicitud.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            Swal.fire({
                title: 'Error',
                text: 'Hubo un problema al rechazar la solicitud.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}
</script>
@endpush
@endsection

