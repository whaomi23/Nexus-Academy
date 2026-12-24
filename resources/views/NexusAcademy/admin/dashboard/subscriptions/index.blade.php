@extends('NexusAcademy.layouts.auth')

@section('title', 'Nexus Academy - Gestión de Suscripciones')

@section('content')

<section class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/20 to-indigo-50/20 py-6 md:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
                <li class="text-slate-900 font-semibold" aria-current="page">
                    Suscripciones
                </li>
            </ol>
        </nav>

        <!-- Header Mejorado -->
        <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-md hover:shadow-xl p-6 md:p-8 mb-6 md:mb-8 border border-blue-100 transition-all duration-300">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 md:space-x-4 mb-3">
                        <div class="p-3 md:p-4 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl md:rounded-2xl shadow-lg">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-gray-800 to-blue-800 bg-clip-text text-transparent">
                                Gestión de Suscripciones
                            </h1>
                            <p class="text-xs md:text-sm text-gray-600 mt-1 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>Administra las suscripciones al newsletter de Nexus Academy</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas Mejoradas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-5 mb-6 md:mb-8">
            <div class="group bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border border-gray-100 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Suscripciones</p>
                <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">{{ $stats['total'] }}</p>
            </div>

            <div class="group bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border border-gray-100 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-1">Con Promociones</p>
                <p class="text-3xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">{{ $stats['con_promociones'] }}</p>
            </div>

            <div class="group bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-xl p-5 md:p-6 border border-gray-100 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-xl shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-1">Sin Promociones</p>
                <p class="text-3xl font-bold bg-gradient-to-r from-yellow-600 to-amber-600 bg-clip-text text-transparent">{{ $stats['sin_promociones'] }}</p>
            </div>
        </div>

        <!-- Botones de envío rápido -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-lg p-5 md:p-6 mb-5 md:mb-6 border border-gray-100 transition-all duration-300">
            <label class="block text-sm font-medium text-gray-700 mb-3">Envío Rápido de Emails</label>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <button type="button" onclick="sendBulkEmail('bienvenida')" class="px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>Enviar Bienvenida</span>
                </button>
                <button type="button" onclick="sendBulkEmail('promocion')" class="px-4 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>Enviar Promoción</span>
                </button>
                <button type="button" onclick="sendBulkEmail('seguimiento')" class="px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>Enviar Seguimiento</span>
                </button>
            </div>
            <p class="text-xs text-gray-500 mt-3">Selecciona uno o más suscriptores de la tabla y haz clic en un botón para enviar el email</p>
        </div>

        <!-- Filtros y búsqueda mejorados -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-lg p-5 md:p-6 mb-5 md:mb-6 border border-gray-100 transition-all duration-300">
            <form method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span>Búsqueda</span>
                            </div>
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Buscar por email..."
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                                <span>Promociones</span>
                            </div>
                        </label>
                        <select name="promotional" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white">
                            <option value="">Todos</option>
                            <option value="1" {{ request('promotional') == '1' ? 'selected' : '' }}>Con Promociones</option>
                            <option value="0" {{ request('promotional') == '0' ? 'selected' : '' }}>Sin Promociones</option>
                        </select>
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 font-medium flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                            <span>Filtrar</span>
                        </button>
                        @if(request()->hasAny(['search', 'promotional']))
                            <a href="{{ route('nexus_academy.subscriptions.index') }}" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-200 font-medium" title="Limpiar filtros">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabla de suscripciones mejorada -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-lg overflow-hidden border border-gray-100 transition-all duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <input type="checkbox" id="selectAll" onchange="toggleAllCheckboxes(this)" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Términos Aceptados</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Promociones</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Último Correo</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($subscriptions as $subscription)
                            <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group">
                                <td class="px-6 py-5 align-middle">
                                    <input type="checkbox" name="selected_subscriptions[]" value="{{ $subscription->id }}" class="subscription-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">
                                                {{ strtoupper(substr($subscription->email, 0, 1)) }}
                                            </div>
                                        </div>
                                        <div class="flex flex-col justify-center">
                                            <div class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors leading-tight">{{ $subscription->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    @if($subscription->terms_accepted)
                                        <div class="inline-flex items-center justify-center space-x-2 px-3 py-1.5 rounded-xl text-sm font-bold border-2 bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border-green-200 shadow-sm">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="whitespace-nowrap">Aceptado</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center justify-center space-x-2 px-3 py-1.5 rounded-xl text-sm font-bold border-2 bg-gradient-to-r from-red-100 to-rose-100 text-red-800 border-red-200 shadow-sm">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            <span class="whitespace-nowrap">No Aceptado</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    @if($subscription->promotional_messages_accepted)
                                        <div class="inline-flex items-center justify-center space-x-2 px-3 py-1.5 rounded-xl text-sm font-bold border-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-800 border-purple-200 shadow-sm">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="whitespace-nowrap">Sí</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center justify-center space-x-2 px-3 py-1.5 rounded-xl text-sm font-bold border-2 bg-gradient-to-r from-gray-100 to-slate-100 text-gray-800 border-gray-200 shadow-sm">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            <span class="whitespace-nowrap">No</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        <span class="whitespace-nowrap leading-tight">
                                            @if($subscription->last_email_sent_at)
                                                {{ $subscription->last_email_sent_at->setTimezone('America/Mexico_City')->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-gray-400">Nunca</span>
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('nexus_academy.subscriptions.send-email', $subscription) }}" 
                                           class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 group"
                                           title="Enviar Correo">
                                            <svg class="w-4 h-4 group-hover:scale-110 transition-transform flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-sm font-medium whitespace-nowrap">Email</span>
                                        </a>
                                        <button type="button"
                                                onclick="confirmDelete({{ $subscription->id }}, {{ json_encode($subscription->email) }})"
                                                class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 group"
                                                title="Eliminar">
                                            <svg class="w-4 h-4 group-hover:rotate-12 transition-transform flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            <span class="text-sm font-medium whitespace-nowrap">Eliminar</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="p-4 bg-gray-100 rounded-full mb-4">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-lg font-medium text-gray-600 mb-2">No se encontraron suscripciones</p>
                                        <p class="text-sm text-gray-500">Intenta ajustar los filtros de búsqueda</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación mejorada -->
            <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-sm text-gray-600">
                        Mostrando 
                        <span class="font-semibold text-gray-900">{{ $subscriptions->firstItem() ?? 0 }}</span>
                        a 
                        <span class="font-semibold text-gray-900">{{ $subscriptions->lastItem() ?? 0 }}</span>
                        de 
                        <span class="font-semibold text-gray-900">{{ $subscriptions->total() }}</span>
                        suscripciones
                    </div>
                    @if($subscriptions->hasPages())
                        <div class="flex items-center justify-center">
                            {{ $subscriptions->appends(request()->query())->links('pagination.tailwind') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Plantillas de email
    window.emailTemplates = {
        bienvenida: {
            subject: '¡Bienvenido a Nexus Academy Educación!',
            message: `
                <div style="margin-bottom: 30px;">
                    <h1 style="color: #1e293b; font-size: 28px; font-weight: 700; margin: 0 0 20px 0; line-height: 1.3;">¡Bienvenido a Nexus Academy Educación! 🎓</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">Estimado/a suscriptor,</p>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">Estamos <strong style="color: #7C3AED;">emocionados</strong> de tenerte con nosotros. Nexus Academy Educación es tu plataforma de aprendizaje integral, diseñada para transformar la forma en que aprendes y enseñas.</p>
                </div>
                
                <div style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-left: 4px solid #7C3AED; padding: 25px; border-radius: 8px; margin: 30px 0;">
                    <h2 style="color: #1e293b; font-size: 20px; font-weight: 600; margin: 0 0 15px 0;">En Nexus Academy encontrarás:</h2>
                    <ul style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0; padding-left: 20px;">
                        <li style="margin-bottom: 10px;"><strong style="color: #7C3AED;">Contenido educativo de alta calidad</strong> - Artículos, cursos y recursos actualizados constantemente</li>
                        <li style="margin-bottom: 10px;"><strong style="color: #7C3AED;">Herramientas de aprendizaje innovadoras</strong> - Tecnología educativa de vanguardia</li>
                        <li style="margin-bottom: 10px;"><strong style="color: #7C3AED;">Comunidad educativa activa</strong> - Conecta con educadores y estudiantes</li>
                        <li style="margin-bottom: 10px;"><strong style="color: #7C3AED;">Recursos personalizados</strong> - Adaptados a tus necesidades de aprendizaje</li>
                    </ul>
                </div>
                
                <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0;">
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 20px 0;">Si tienes alguna pregunta, sugerencia o necesitas ayuda, nuestro equipo está aquí para asistirte. No dudes en contactarnos.</p>
                    <p style="color: #1e293b; font-size: 16px; line-height: 1.8; margin: 0;">
                        <strong>Saludos cordiales,</strong><br>
                        <span style="color: #7C3AED; font-weight: 600;">El equipo de Nexus Academy Educación</span>
                    </p>
                </div>
            `
        },
        promocion: {
            subject: '🎁 Oferta Especial - Nexus Academy Educación',
            message: `
                <div style="margin-bottom: 30px;">
                    <h1 style="color: #1e293b; font-size: 28px; font-weight: 700; margin: 0 0 20px 0; line-height: 1.3;">🎁 Oferta Especial para Ti</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">Estimado/a suscriptor,</p>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 30px 0;">Como parte de nuestra comunidad, queremos ofrecerte algo especial.</p>
                </div>
                
                <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 3px solid #f59e0b; padding: 30px; border-radius: 12px; margin: 30px 0; text-align: center;">
                    <div style="font-size: 48px; margin-bottom: 15px;">🎁</div>
                    <h2 style="color: #92400e; font-size: 32px; font-weight: 800; margin: 0 0 10px 0;">Descuento Exclusivo del 20%</h2>
                    <p style="color: #78350f; font-size: 18px; font-weight: 600; margin: 0;">Válido por tiempo limitado</p>
                </div>
                
                <div style="background: #f8fafc; padding: 25px; border-radius: 8px; margin: 30px 0;">
                    <h3 style="color: #1e293b; font-size: 20px; font-weight: 600; margin: 0 0 15px 0;">¿Qué incluye esta oferta?</h3>
                    <ul style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0; padding-left: 20px;">
                        <li style="margin-bottom: 10px;">Acceso completo a todos nuestros recursos educativos</li>
                        <li style="margin-bottom: 10px;">Contenido premium sin restricciones</li>
                        <li style="margin-bottom: 10px;">Herramientas avanzadas de aprendizaje</li>
                        <li style="margin-bottom: 10px;">Soporte prioritario del equipo</li>
                    </ul>
                </div>
                
                <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0;">
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 20px 0;">Esta es una oportunidad única que no querrás perderte. Aprovecha ahora y comienza a transformar tu experiencia educativa.</p>
                    <p style="color: #1e293b; font-size: 16px; line-height: 1.8; margin: 0;">
                        <strong>Saludos cordiales,</strong><br>
                        <span style="color: #7C3AED; font-weight: 600;">El equipo de Nexus Academy Educación</span>
                    </p>
                </div>
            `
        },
        seguimiento: {
            subject: '📞 Seguimiento - Tu opinión es importante para nosotros',
            message: `
                <div style="margin-bottom: 30px;">
                    <h1 style="color: #1e293b; font-size: 28px; font-weight: 700; margin: 0 0 20px 0; line-height: 1.3;">Tu Experiencia es Nuestra Prioridad 📚</h1>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">Estimado/a suscriptor,</p>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 25px 0;">Esperamos que estés disfrutando de nuestro contenido educativo y que Nexus Academy esté siendo una herramienta valiosa en tu proceso de aprendizaje.</p>
                </div>
                
                <div style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border-left: 4px solid #10b981; padding: 25px; border-radius: 8px; margin: 30px 0;">
                    <h2 style="color: #1e293b; font-size: 20px; font-weight: 600; margin: 0 0 15px 0;">Tu opinión nos importa</h2>
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 15px 0;">Nos gustaría conocer tu experiencia y cómo podemos mejorar para servirte mejor. Tu feedback es fundamental para nosotros.</p>
                </div>
                
                <div style="background: #f8fafc; padding: 25px; border-radius: 8px; margin: 30px 0;">
                    <h3 style="color: #1e293b; font-size: 20px; font-weight: 600; margin: 0 0 15px 0;">¿Qué te gustaría ver en Nexus Academy?</h3>
                    <ul style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0; padding-left: 20px;">
                        <li style="margin-bottom: 10px;">¿Hay algún tema específico que te gustaría que cubriéramos?</li>
                        <li style="margin-bottom: 10px;">¿Qué funcionalidades te serían más útiles?</li>
                        <li style="margin-bottom: 10px;">¿Cómo podemos mejorar tu experiencia de aprendizaje?</li>
                        <li style="margin-bottom: 10px;">¿Tienes sugerencias o comentarios que quieras compartir?</li>
                    </ul>
                </div>
                
                <div style="margin-top: 35px; padding-top: 25px; border-top: 2px solid #e2e8f0;">
                    <p style="color: #475569; font-size: 16px; line-height: 1.8; margin: 0 0 20px 0;">Estamos aquí para ayudarte en tu camino educativo y queremos asegurarnos de que Nexus Academy sea la mejor herramienta para ti. Tu participación es esencial para lograrlo.</p>
                    <p style="color: #1e293b; font-size: 16px; line-height: 1.8; margin: 0;">
                        <strong>Saludos cordiales,</strong><br>
                        <span style="color: #7C3AED; font-weight: 600;">El equipo de Nexus Academy Educación</span>
                    </p>
                </div>
            `
        }
    };

    function toggleAllCheckboxes(checkbox) {
        const checkboxes = document.querySelectorAll('.subscription-checkbox');
        checkboxes.forEach(cb => cb.checked = checkbox.checked);
    }

    function getSelectedSubscriptions() {
        const checkboxes = document.querySelectorAll('.subscription-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }

    function sendBulkEmail(templateType) {
        const selectedIds = getSelectedSubscriptions();
        
        if (selectedIds.length === 0) {
            Swal.fire({
                title: 'No hay suscriptores seleccionados',
                text: 'Por favor selecciona al menos un suscriptor de la tabla.',
                icon: 'warning',
                confirmButtonColor: '#3b82f6',
                confirmButtonText: 'Entendido'
            });
            return;
        }

        const template = window.emailTemplates[templateType];
        if (!template) {
            Swal.fire({
                title: 'Error',
                text: 'Plantilla no encontrada.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }

        const templateNames = {
            'bienvenida': 'Bienvenida',
            'promocion': 'Promoción',
            'seguimiento': 'Seguimiento'
        };

        Swal.fire({
            title: '¿Enviar correos?',
            html: `
                <p class="text-gray-600 mb-2">Se enviará el correo con la plantilla:</p>
                <p class="font-semibold text-gray-900 mb-2">${template.subject}</p>
                <p class="text-sm text-gray-500">A <strong>${selectedIds.length}</strong> suscriptor(es) seleccionado(s)</p>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, Enviar',
            cancelButtonText: 'Cancelar',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold',
                cancelButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Enviando...',
                    text: `Enviando correos a ${selectedIds.length} suscriptor(es). Por favor espera.`,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Enviar por AJAX
                fetch('{{ route("nexus_academy.subscriptions.send-bulk-email") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        subscription_ids: selectedIds,
                        template_type: templateType,
                        subject: template.subject,
                        message: template.message
                    })
                })
                .then(async response => {
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        const text = await response.text();
                        throw new Error('La respuesta del servidor no es válida.');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '¡Enviado!',
                            html: `
                                <p class="text-gray-600 mb-2">${data.message}</p>
                                <p class="text-sm text-gray-500">Enviados: ${data.sent || selectedIds.length}</p>
                                ${data.failed > 0 ? `<p class="text-sm text-red-500">Fallidos: ${data.failed}</p>` : ''}
                            `,
                            icon: 'success',
                            confirmButtonColor: '#3b82f6',
                            confirmButtonText: 'Perfecto'
                        }).then(() => {
                            // Desmarcar todos los checkboxes
                            document.querySelectorAll('.subscription-checkbox').forEach(cb => cb.checked = false);
                            document.getElementById('selectAll').checked = false;
                            // Recargar la página para actualizar las fechas
                            window.location.reload();
                        });
                    } else {
                        throw new Error(data.message || 'Error al enviar los correos');
                    }
                })
                .catch(error => {
                    console.error('Error completo:', error);
                    Swal.fire({
                        title: 'Error',
                        text: error.message || 'Ocurrió un error al enviar los correos.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                });
            }
        });
    }

    function confirmDelete(subscriptionId, email) {
        Swal.fire({
            title: '¿Eliminar Suscripción?',
            html: `
                <p class="text-gray-600 mb-4">Esta acción no se puede deshacer. Se eliminará permanentemente la suscripción:</p>
                <div class="bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 rounded-xl p-4">
                    <p class="text-base font-semibold text-gray-900">${email}</p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Sí, Eliminar',
            cancelButtonText: 'Cancelar',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold',
                cancelButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Crear formulario para eliminar
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ route('nexus_academy.subscriptions.destroy', ':id') }}`.replace(':id', subscriptionId);
                
                // Agregar CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                // Agregar method spoofing
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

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
</script>
@endpush
@endsection

