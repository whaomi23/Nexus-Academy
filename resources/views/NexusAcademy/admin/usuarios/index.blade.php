@extends('NexusAcademy.layouts.auth')

@section('title', 'Nexus Academy - Gestión de Usuarios')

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
                    Usuarios
                </li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-md hover:shadow-xl p-6 md:p-8 mb-6 md:mb-8 border border-blue-100 transition-all duration-300">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 md:space-x-4 mb-3">
                        <div class="p-3 md:p-4 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl md:rounded-2xl shadow-lg">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-gray-800 to-purple-800 bg-clip-text text-transparent">
                                Gestión de Usuarios Nexus Academy
                            </h1>
                            <p class="text-xs md:text-sm text-gray-600 mt-1 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                <span>Administra usuarios y otorga/deniega accesos</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-lg p-5 md:p-6 mb-5 md:mb-6 border border-gray-100 transition-all duration-300">
            <form method="GET" action="{{ route('nexus_academy.usuarios.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nombre, email..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                    <select name="rol" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Todos</option>
                        <option value="empleado" {{ request('rol') == 'empleado' ? 'selected' : '' }}>Empleado</option>
                        <option value="marketing" {{ request('rol') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="administrador" {{ request('rol') == 'administrador' ? 'selected' : '' }}>Administrador</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                    <select name="estado" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Todos</option>
                        <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl font-medium">
                        Filtrar
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-lg border border-gray-100 overflow-hidden transition-all duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Usuario</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Solicitud Marketing</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="usuarios-table">
                        @forelse($usuarios as $usuario)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                            {{ $usuario->iniciales }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $usuario->nombreCompleto }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-600">{{ $usuario->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($usuario->email_verified_at)
                                        <div class="flex items-center space-x-1">
                                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-xs text-green-600 font-medium">Verificado</span>
                                        </div>
                                    @else
                                        <div class="flex items-center space-x-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-xs text-gray-500">Pendiente</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($usuario->rol)
                                            @if($usuario->rol == 'administrador') bg-red-100 text-red-800
                                            @elseif($usuario->rol == 'marketing') bg-purple-100 text-purple-800
                                            @elseif($usuario->rol == 'empleado') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800
                                            @endif
                                        @else
                                            bg-gray-100 text-gray-800
                                        @endif">
                                        {{ $usuario->nombre_rol }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $usuario->status == 'activo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($usuario->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-600">
                                        <div>{{ $usuario->created_at->format('d/m/Y') }}</div>
                                        <div class="text-xs text-gray-400">{{ $usuario->created_at->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($usuario->solicitud_marketing)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($usuario->solicitud_marketing == 'pendiente') bg-yellow-100 text-yellow-800
                                            @elseif($usuario->solicitud_marketing == 'aprobada') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($usuario->solicitud_marketing) }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="editarRol({{ $usuario->id }}, '{{ $usuario->rol ?? '' }}')" 
                                                class="text-purple-600 hover:text-purple-900" title="Cambiar Rol">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        @if($usuario->solicitud_marketing)
                                            <button onclick="verDetallesSolicitud({{ $usuario->id }})" 
                                                    class="text-blue-600 hover:text-blue-900" title="Ver Detalles de la Solicitud">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                            @if($usuario->solicitud_marketing == 'pendiente')
                                                <button onclick="aprobarSolicitudMarketing({{ $usuario->id }})" 
                                                        class="text-green-600 hover:text-green-900" title="Aprobar Solicitud">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </button>
                                                <button onclick="rechazarSolicitudMarketing({{ $usuario->id }})" 
                                                        class="text-red-600 hover:text-red-900" title="Rechazar Solicitud">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            @endif
                                        @endif
                                        @if(!$usuario->isAdmin())
                                            <button onclick="toggleEstado({{ $usuario->id }}, '{{ $usuario->status }}')" 
                                                    class="text-gray-600 hover:text-gray-900" title="{{ $usuario->status == 'activo' ? 'Desactivar' : 'Activar' }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    @if($usuario->status == 'activo')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                                    @else
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    @endif
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <p class="mt-4 text-lg font-medium">No se encontraron usuarios</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($usuarios->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $usuarios->links() }}
                </div>
            @endif
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
async function editarRol(usuarioId, rolActual) {
    const roles = {
        'empleado': 'Empleado',
        'marketing': 'Marketing',
        'administrador': 'Administrador'
    };
    
    const rolActualFormateado = roles[rolActual] || 'Sin rol';
    
    const { value: nuevoRol } = await Swal.fire({
        title: 'Cambiar Rol de Usuario',
        html: `
            <div class="text-left">
                <p class="text-sm text-gray-600 mb-4">Rol actual: <span class="font-semibold">${rolActualFormateado}</span></p>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nuevo Rol:</label>
                <select id="nuevo_rol" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="empleado" ${rolActual === 'empleado' ? 'selected' : ''}>Empleado</option>
                    <option value="marketing" ${rolActual === 'marketing' ? 'selected' : ''}>Marketing</option>
                    <option value="administrador" ${rolActual === 'administrador' ? 'selected' : ''}>Administrador</option>
                </select>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Actualizar Rol',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#9333ea',
        cancelButtonColor: '#6b7280',
        preConfirm: () => {
            return document.getElementById('nuevo_rol').value;
        }
    });

    if (nuevoRol) {
        try {
            const response = await fetch(`{{ url('nexus-academy/usuarios') }}/${usuarioId}/actualizar-rol`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ rol: nuevoRol })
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
                    title: '¡Actualizado!',
                    text: data.message || 'Rol actualizado correctamente.',
                    icon: 'success',
                    confirmButtonColor: '#9333ea'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Hubo un problema al actualizar el rol.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            console.error('Error al actualizar rol:', error);
            Swal.fire({
                title: 'Error',
                text: error.message || 'Hubo un problema al actualizar el rol. Por favor, intenta nuevamente.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

async function aprobarSolicitudMarketing(usuarioId) {
    const { value: comentario } = await Swal.fire({
        title: 'Aprobar Solicitud de Marketing',
        input: 'textarea',
        inputLabel: 'Comentario (opcional)',
        inputPlaceholder: 'Agrega un comentario...',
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
        inputPlaceholder: 'Explica por qué se rechaza...',
        inputValidator: (value) => {
            if (!value) {
                return 'Debes proporcionar un motivo';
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
            const response = await fetch(`{{ url('nexus-academy/solicitudes-marketing') }}/${usuarioId}/rechazar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ motivo: motivo })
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
                    title: 'Rechazada',
                    text: data.message || 'La solicitud ha sido rechazada.',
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
            console.error('Error al rechazar solicitud:', error);
            Swal.fire({
                title: 'Error',
                text: error.message || 'Hubo un problema al rechazar la solicitud. Por favor, intenta nuevamente.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

async function verDetallesSolicitud(usuarioId) {
    try {
        const response = await fetch(`{{ url('nexus-academy/usuarios') }}/${usuarioId}/solicitud-marketing`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const data = await response.json();

        if (data.success && data.solicitud) {
            const solicitud = data.solicitud;
            const estado = solicitud.solicitud_marketing;
            let estadoColor = '#6b7280';
            let estadoIcon = 'info';
            
            if (estado === 'pendiente') {
                estadoColor = '#f59e0b';
                estadoIcon = 'warning';
            } else if (estado === 'aprobada') {
                estadoColor = '#10b981';
                estadoIcon = 'success';
            } else if (estado === 'rechazada') {
                estadoColor = '#ef4444';
                estadoIcon = 'error';
            }

            let html = `
                <div class="text-left space-y-4">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900 mb-2">Información del Usuario</h3>
                        <div class="space-y-1 text-sm">
                            <p><span class="font-medium">Nombre:</span> ${solicitud.usuario.name} ${solicitud.usuario.apellido_paterno || ''} ${solicitud.usuario.apellido_materno || ''}</p>
                            <p><span class="font-medium">Email:</span> ${solicitud.usuario.email}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900 mb-2">Estado de la Solicitud</h3>
                        <p class="text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: ${estadoColor}20; color: ${estadoColor};">
                                ${estado.charAt(0).toUpperCase() + estado.slice(1)}
                            </span>
                        </p>
                        ${solicitud.created_at ? `<p class="text-xs text-gray-500 mt-2">Solicitado: ${solicitud.created_at}</p>` : ''}
                        ${solicitud.updated_at ? `<p class="text-xs text-gray-500">Última actualización: ${solicitud.updated_at}</p>` : ''}
                    </div>

                    ${solicitud.motivo_solicitud_marketing ? `
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">Motivo de la Solicitud</h3>
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">${solicitud.motivo_solicitud_marketing}</p>
                        </div>
                    ` : ''}

                    ${solicitud.experiencia_solicitud_marketing ? `
                        <div class="bg-purple-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">Experiencia</h3>
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">${solicitud.experiencia_solicitud_marketing}</p>
                        </div>
                    ` : ''}

                    ${solicitud.comentario_solicitud_marketing ? `
                        <div class="bg-green-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">Comentario de Aprobación</h3>
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">${solicitud.comentario_solicitud_marketing}</p>
                        </div>
                    ` : ''}

                    ${solicitud.motivo_rechazo_marketing ? `
                        <div class="bg-red-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">Motivo del Rechazo</h3>
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">${solicitud.motivo_rechazo_marketing}</p>
                        </div>
                    ` : ''}
                </div>
            `;

            await Swal.fire({
                title: 'Detalles de la Solicitud de Marketing',
                html: html,
                width: '600px',
                icon: estadoIcon,
                confirmButtonColor: estadoColor,
                confirmButtonText: 'Cerrar',
                customClass: {
                    popup: 'text-left'
                }
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: data.message || 'No se pudo obtener la información de la solicitud.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    } catch (error) {
        Swal.fire({
            title: 'Error',
            text: 'Hubo un problema al cargar los detalles de la solicitud.',
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    }
}

async function toggleEstado(usuarioId, estadoActual) {
    const accion = estadoActual === 'activo' ? 'desactivar' : 'activar';
    
    const result = await Swal.fire({
        title: `${accion.charAt(0).toUpperCase() + accion.slice(1)} Usuario`,
        text: `¿Estás seguro de que quieres ${accion} este usuario?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: `Sí, ${accion}`,
        cancelButtonText: 'Cancelar',
        confirmButtonColor: estadoActual === 'activo' ? '#ef4444' : '#10b981',
        cancelButtonColor: '#6b7280'
    });

    if (result.isConfirmed) {
        try {
            const response = await fetch(`{{ url('nexus-academy/usuarios') }}/${usuarioId}/toggle-estado`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    title: '¡Actualizado!',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#9333ea'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Hubo un problema al actualizar el estado.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            Swal.fire({
                title: 'Error',
                text: 'Hubo un problema al actualizar el estado.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}
</script>
@endpush
@endsection

