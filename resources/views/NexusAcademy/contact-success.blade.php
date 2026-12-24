@extends('NexusAcademy.layouts.auth')

@section('title', 'Nexus Academy - Solicitud Enviada')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/80 to-teal-50/80 flex items-center justify-center px-4 sm:px-6 py-12 sm:py-16 relative overflow-hidden">
    <!-- Efectos de fondo animados mejorados -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-300/40 to-cyan-300/40 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-gradient-to-r from-teal-300/40 to-emerald-300/40 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-1/4 left-1/3 w-96 h-96 bg-gradient-to-r from-indigo-300/40 to-purple-300/40 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
        <!-- Partículas decorativas -->
        <div class="absolute top-20 left-20 w-2 h-2 bg-teal-400 rounded-full animate-float opacity-60"></div>
        <div class="absolute top-40 right-32 w-3 h-3 bg-blue-400 rounded-full animate-float animation-delay-1000 opacity-60"></div>
        <div class="absolute bottom-32 left-40 w-2 h-2 bg-indigo-400 rounded-full animate-float animation-delay-2000 opacity-60"></div>
    </div>

    <div class="w-full max-w-5xl bg-white/98 backdrop-blur-md rounded-3xl sm:rounded-[2rem] shadow-2xl border border-white/80 overflow-hidden transition-all duration-700 hover:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.25)] relative z-10 animate-fadeInUp">
        <!-- Borde superior decorativo -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-teal-500 via-blue-500 via-indigo-500 to-teal-500"></div>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="p-8 sm:p-12 lg:p-16 relative">
            <!-- LOGO -->
            <div class="flex justify-center mb-8 sm:mb-12 animate-fadeInUp animation-delay-200">
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-teal-400/30 via-blue-400/30 to-indigo-400/30 blur-3xl rounded-full opacity-75 group-hover:opacity-100 transition-opacity duration-500 -z-0"></div>
                    <span class="w-28 h-28 sm:w-36 sm:h-36 rounded-[2.5rem] bg-gradient-to-br from-[#7C3AED] to-[#5B21B6] text-white flex items-center justify-center text-6xl sm:text-7xl font-black shadow-2xl">N</span>
                </div>
            </div>

            <!-- ÍCONO DE ÉXITO -->
            <div class="flex justify-center mb-8 sm:mb-12 animate-fadeInUp animation-delay-400">
                <div class="relative">
                    <!-- Anillos de pulso mejorados -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-36 h-36 sm:w-40 sm:h-40 bg-gradient-to-r from-green-400/40 via-emerald-400/40 to-teal-400/40 rounded-full animate-ping-slow"></div>
                        <div class="absolute w-36 h-36 sm:w-40 sm:h-40 bg-gradient-to-r from-green-400/25 via-emerald-400/25 to-teal-400/25 rounded-full animate-ping-slower"></div>
                        <div class="absolute w-36 h-36 sm:w-40 sm:h-40 bg-gradient-to-r from-green-400/15 via-emerald-400/15 to-teal-400/15 rounded-full animate-ping-slowest"></div>
                    </div>
                    <!-- Círculo principal mejorado -->
                    <div class="relative w-32 h-32 sm:w-36 sm:h-36 bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600 rounded-full flex items-center justify-center shadow-[0_20px_50px_-12px_rgba(16,185,129,0.5)] transform hover:scale-110 transition-all duration-500 group">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent rounded-full"></div>
                        <div class="relative w-28 h-28 sm:w-32 sm:h-32 bg-white rounded-full flex items-center justify-center shadow-inner border-4 border-white/50">
                            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-green-600 animate-checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <!-- Efecto de brillo -->
                        <div class="absolute inset-0 rounded-full bg-gradient-to-br from-white/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>
            </div>

            <!-- MENSAJE PRINCIPAL -->
            <div class="text-center mb-10 sm:mb-14 animate-fadeInUp animation-delay-600">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold bg-gradient-to-r from-gray-900 via-blue-800 via-indigo-800 to-teal-800 bg-clip-text text-transparent mb-6 leading-tight tracking-tight">
                    ¡Tu solicitud fue enviada con éxito!
                </h1>
                <p class="text-lg sm:text-xl text-gray-700 leading-relaxed max-w-2xl mx-auto mb-6 px-4">
                    Gracias por confiar en <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-gradient-to-r from-teal-500 via-teal-600 to-blue-600 text-white font-bold text-sm sm:text-base shadow-lg transform hover:scale-110 transition-all duration-300 hover:shadow-xl">Nexus Academy</span>. Nuestro equipo revisará tus datos y se comunicará contigo en breve.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-2 text-gray-600 mt-8 bg-gradient-to-r from-teal-50/50 to-blue-50/50 rounded-2xl py-4 px-6 max-w-xl mx-auto border border-teal-100/50">
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-blue-600 rounded-full flex items-center justify-center shadow-md">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <p class="text-base sm:text-lg font-semibold text-gray-700">Recibirás un correo de confirmación con los próximos pasos.</p>
                    </div>
                </div>
            </div>

            <!-- ETAPAS SIGUIENTES -->
            <section class="bg-gradient-to-br from-white via-blue-50/40 to-teal-50/40 rounded-3xl border-2 border-gray-200/60 p-8 sm:p-10 lg:p-12 shadow-xl mb-10 sm:mb-14 relative overflow-hidden animate-fadeInUp animation-delay-800 backdrop-blur-sm">
                <!-- Borde superior mejorado -->
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-teal-500 via-blue-500 via-indigo-500 to-teal-500"></div>
                <!-- Decoración de esquina -->
                <div class="absolute top-4 right-4 w-20 h-20 bg-gradient-to-br from-teal-200/20 to-blue-200/20 rounded-full blur-2xl"></div>
                <div class="absolute bottom-4 left-4 w-16 h-16 bg-gradient-to-br from-indigo-200/20 to-purple-200/20 rounded-full blur-2xl"></div>
                
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8 sm:mb-10 text-center relative">
                    <span class="relative z-10 inline-block">
                        <span class="bg-gradient-to-r from-gray-900 via-blue-800 to-teal-800 bg-clip-text text-transparent">¿Qué sigue ahora?</span>
                    </span>
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-teal-500 via-blue-500 to-indigo-500 rounded-full mt-2"></div>
                </h2>
                <div class="space-y-5 sm:space-y-6 relative z-10">
                    @foreach([
                        'Revisaremos tu información institucional cuidadosamente.',
                        'Te contactaremos en las próximas 24 a 48 horas.',
                        'Programaremos una demostración personalizada de Nexus Academy para tu equipo.'
                    ] as $index => $step)
                        <div class="flex items-start space-x-4 sm:space-x-5 group transform hover:scale-[1.02] transition-all duration-300 animate-fadeInUp bg-white/60 hover:bg-white/80 rounded-2xl p-4 sm:p-5 border border-gray-100 hover:border-teal-200/50 shadow-sm hover:shadow-md" style="animation-delay: {{ ($index + 1) * 200 }}ms">
                            <div class="relative flex-shrink-0">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-teal-500 via-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg sm:text-xl shadow-lg group-hover:shadow-xl group-hover:scale-110 transition-all duration-300 relative z-10">
                                    {{ $index + 1 }}
                                </div>
                                <div class="absolute inset-0 bg-teal-400/40 rounded-2xl blur-xl group-hover:blur-2xl transition-all duration-300"></div>
                            </div>
                            <p class="text-base sm:text-lg text-gray-700 leading-relaxed flex-1 group-hover:text-gray-900 transition-colors duration-300 pt-2 sm:pt-3 font-medium">
                                {{ $step }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- BOTONES DE ACCIÓN -->
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6 mb-14 animate-fadeInUp animation-delay-1000">
                <!-- Botón Principal: Ir al Inicio -->
                <a href="{{ route('nexus_academy.home') }}"
                   class="group relative px-8 sm:px-12 py-4 sm:py-5 bg-gradient-to-r from-teal-600 via-teal-500 to-blue-600 hover:from-teal-700 hover:via-teal-600 hover:to-blue-700 text-white font-bold text-base sm:text-lg rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105 text-center overflow-hidden min-w-[200px] sm:min-w-[240px]">
                    <span class="relative z-10 flex items-center justify-center space-x-3">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:-translate-x-1 group-hover:scale-110 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Ir al Inicio</span>
                    </span>
                    <!-- Efecto de brillo animado -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></div>
                    <!-- Borde brillante en hover -->
                    <div class="absolute inset-0 rounded-2xl border-2 border-white/0 group-hover:border-white/30 transition-all duration-500"></div>
                </a>
                
                <!-- Botón Secundario: Volver al Formulario -->
                <a href="{{ route('nexus_academy.contact.form') }}"
                   class="group relative px-8 sm:px-12 py-4 sm:py-5 bg-white hover:bg-gray-50 text-gray-700 hover:text-gray-900 font-semibold text-base sm:text-lg rounded-2xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105 text-center overflow-hidden border-2 border-gray-200 hover:border-teal-300 min-w-[200px] sm:min-w-[240px]">
                    <span class="relative z-10 flex items-center justify-center space-x-3">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:translate-x-1 group-hover:scale-110 transition-all duration-300 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Volver al Formulario</span>
                    </span>
                    <!-- Efecto de fondo en hover -->
                    <div class="absolute inset-0 bg-gradient-to-r from-teal-50/0 via-teal-50/50 to-teal-50/0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-2xl"></div>
                </a>
            </div>

            <!-- INFORMACIÓN DE CONTACTO -->
            <footer class="pt-8 sm:pt-10 border-t-2 border-gray-200/50 text-center animate-fadeInUp animation-delay-1200 relative">
                <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-gray-200/50 via-teal-200/30 to-gray-200/50"></div>
                <p class="text-lg sm:text-xl font-bold text-gray-800 mb-6 sm:mb-8">¿Necesitas ayuda o más información?</p>
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6">
                    <a href="mailto:contacto@softlinkia.com" class="group flex items-center space-x-3 px-6 sm:px-8 py-3.5 sm:py-4 bg-gradient-to-r from-teal-50 via-blue-50 to-teal-50 rounded-2xl text-teal-700 hover:text-teal-800 transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-lg hover:shadow-xl border-2 border-teal-200/50 hover:border-teal-300/70 min-w-[240px] sm:min-w-[280px]">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="font-semibold text-base sm:text-lg">contacto@softlinkia.com</span>
                    </a>
                    <a href="tel:+525512345678" class="group flex items-center space-x-3 px-6 sm:px-8 py-3.5 sm:py-4 bg-gradient-to-r from-teal-50 via-blue-50 to-teal-50 rounded-2xl text-teal-700 hover:text-teal-800 transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-lg hover:shadow-xl border-2 border-teal-200/50 hover:border-teal-300/70 min-w-[240px] sm:min-w-[280px]">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <span class="font-semibold text-base sm:text-lg">+52 55 1234 5678</span>
                    </a>
                </div>
            </footer>

        </main>
    </div>

    <!-- Animaciones CSS -->
    <style>
        @keyframes checkmark {
            0% { 
                stroke-dasharray: 0, 100; 
                opacity: 0;
                transform: scale(0.8);
            }
            50% {
                transform: scale(1.1);
            }
            100% { 
                stroke-dasharray: 100, 0; 
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes blob {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        @keyframes ping-slow {
            0%, 100% {
                transform: scale(1);
                opacity: 0.7;
            }
            50% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        @keyframes ping-slower {
            0%, 100% {
                transform: scale(1);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.8);
                opacity: 0;
            }
        }

        @keyframes ping-slowest {
            0%, 100% {
                transform: scale(1);
                opacity: 0.3;
            }
            50% {
                transform: scale(2);
                opacity: 0;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) translateX(0px);
                opacity: 0.6;
            }
            33% {
                transform: translateY(-20px) translateX(10px);
                opacity: 0.8;
            }
            66% {
                transform: translateY(10px) translateX(-10px);
                opacity: 0.4;
            }
        }

        .animate-checkmark {
            animation: checkmark 1s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        .animate-blob {
            animation: blob 20s infinite;
        }

        .animate-ping-slow {
            animation: ping-slow 3s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .animate-ping-slower {
            animation: ping-slower 4s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .animate-ping-slowest {
            animation: ping-slowest 5s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animation-delay-200 {
            animation-delay: 200ms;
        }

        .animation-delay-400 {
            animation-delay: 400ms;
        }

        .animation-delay-600 {
            animation-delay: 600ms;
        }

        .animation-delay-800 {
            animation-delay: 800ms;
        }

        .animation-delay-1000 {
            animation-delay: 1000ms;
        }

        .animation-delay-1200 {
            animation-delay: 1200ms;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</section>
@endsection
