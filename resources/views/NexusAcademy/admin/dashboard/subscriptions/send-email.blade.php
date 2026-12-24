@extends('NexusAcademy.layouts.auth')

@section('title', 'Nexus Academy - Enviar Email a Suscriptor')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
<style>
    .file-item {
        animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .note-editor.note-frame {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }
    .note-editor.note-frame .note-editing-area {
        min-height: 300px;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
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
                    <a href="{{ route('nexus_academy.dashboard') }}" class="text-slate-600 hover:text-indigo-600 transition-colors font-medium">Dashboard</a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li>
                    <a href="{{ route('nexus_academy.subscriptions.index') }}" class="text-slate-600 hover:text-indigo-600 transition-colors font-medium">Suscripciones</a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </li>
                <li class="text-slate-900 font-semibold" aria-current="page">Enviar Email</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-md hover:shadow-xl p-4 md:p-6 mb-6 border border-blue-100 transition-all duration-300">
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
                                Enviar Email a Suscriptor
                            </h1>
                            <p class="text-xs md:text-sm text-gray-600 mt-1">
                                <span class="font-semibold">{{ $subscription->email }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mensajes de éxito/error (se mostrarán con SweetAlert) -->
        @if(session('success') || session('error') || $errors->any())
            <div id="sessionMessages" style="display: none;">
                @if(session('success'))
                    <div data-type="success" data-message="{{ session('success') }}"></div>
                @endif
                @if(session('error'))
                    <div data-type="error" data-message="{{ session('error') }}"></div>
                @endif
                @if($errors->any())
                    <div data-type="validation" data-messages='@json($errors->all())'></div>
                @endif
            </div>
        @endif

        <!-- Formulario de envío -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-lg p-4 md:p-6 border border-gray-100">
            <form id="emailForm" data-step-form method="POST" action="{{ route('nexus_academy.subscriptions.send-email.post', $subscription) }}" enctype="multipart/form-data">
                @csrf
                
                <div data-wizard-step="Plantilla y asunto">
                <!-- Plantillas rápidas -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Plantillas Rápidas</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <button type="button" onclick="loadTemplate('bienvenida')" class="px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm flex items-center justify-center space-x-2">
                            <span>📧 Cargar Bienvenida</span>
                        </button>
                        <button type="button" onclick="loadTemplate('promocion')" class="px-4 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm flex items-center justify-center space-x-2">
                            <span>🎁 Cargar Promoción</span>
                        </button>
                        <button type="button" onclick="loadTemplate('seguimiento')" class="px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm flex items-center justify-center space-x-2">
                            <span>📞 Cargar Seguimiento</span>
                        </button>
                    </div>
                </div>

                <!-- Asunto -->
                <div class="mb-6">
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                        Asunto <span class="text-gray-500 text-xs">(opcional si usas plantilla)</span>
                    </label>
                    <input type="text" id="subject" name="subject"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                           placeholder="Asunto del correo... (se llena automáticamente con plantillas)">
                </div>
                </div>

                <div data-wizard-step="Redacta el mensaje">
                <!-- Editor de mensaje -->
                <div class="mb-6">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                        Mensaje <span class="text-gray-500 text-xs">(opcional si usas plantilla)</span>
                    </label>
                    <div id="editorContainer">
                        <textarea id="message" name="message"></textarea>
                    </div>
                    <!-- Campo oculto para indicar si es plantilla completa -->
                    <input type="hidden" id="isFullTemplate" name="is_full_template" value="0">
                </div>
                </div>

                <div data-wizard-step="Adjuntos y envío">
                <!-- Archivos adjuntos -->
                <div class="mb-6">
                    <label for="attachments" class="block text-sm font-medium text-gray-700 mb-2">
                        Archivos Adjuntos (máx. 10MB por archivo)
                    </label>
                    <input type="file" id="attachments" name="attachments[]" multiple
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif">
                    <div id="fileList" class="mt-3 space-y-2"></div>
                </div>
                </div>

                <!-- Botones -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('nexus_academy.subscriptions.index') }}" 
                       class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors font-semibold text-center">
                        Cancelar
                    </a>
                    <button type="button" data-wizard-final onclick="previewEmail()" 
                            class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl font-semibold">
                        Vista Previa
                    </button>
                    <button type="submit" 
                            class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl font-semibold flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span>Enviar Email</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de Vista Previa -->
<div id="previewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-4 md:p-6 flex items-center justify-between flex-shrink-0">
            <h2 class="text-xl md:text-2xl font-bold text-white">Vista Previa del Email</h2>
            <button onclick="closePreview()" class="text-white hover:text-gray-200 transition-colors p-1 rounded-lg hover:bg-white hover:bg-opacity-20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <!-- Info del Email -->
        <div class="p-4 md:p-6 bg-gray-50 border-b border-gray-200 flex-shrink-0">
            <div class="space-y-1">
                <p class="text-xs md:text-sm text-gray-600"><strong>Para:</strong> <span class="text-gray-900">{{ $subscription->email }}</span></p>
                <p class="text-xs md:text-sm text-gray-600"><strong>Asunto:</strong> <span class="text-gray-900" id="previewSubject"></span></p>
            </div>
        </div>
        
        <!-- Contenido del Email (sin scroll propio, solo el iframe) -->
        <div class="flex-1 overflow-hidden bg-gray-100" style="background: #f4f6f8;">
            <div id="previewBody" class="w-full h-full"></div>
        </div>
        
        <!-- Footer -->
        <div class="bg-gray-50 p-4 md:p-6 flex justify-end space-x-3 border-t border-gray-200 flex-shrink-0">
            <button onclick="closePreview()" class="px-4 md:px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors font-semibold text-sm md:text-base">
                Cerrar
            </button>
            <button onclick="submitForm()" class="px-4 md:px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg transition-all font-semibold shadow-lg text-sm md:text-base">
                Enviar Email
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Esperar a que jQuery esté disponible
(function() {
    // Verificar que jQuery esté disponible
    if (typeof jQuery === 'undefined') {
        console.error('jQuery no está cargado. Esperando...');
        setTimeout(arguments.callee, 100);
        return;
    }
    
    const $ = jQuery;
    
    $(document).ready(function() {
    // Mostrar mensajes de sesión con SweetAlert
    const sessionMessages = document.getElementById('sessionMessages');
    if (sessionMessages) {
        const messages = sessionMessages.querySelectorAll('[data-type]');
        messages.forEach(function(msg) {
            const type = msg.getAttribute('data-type');
            const message = msg.getAttribute('data-message');
            const messagesArray = msg.getAttribute('data-messages');
            
            setTimeout(function() {
                if (type === 'success') {
                    Swal.fire({
                        title: '¡Éxito!',
                        text: message,
                        icon: 'success',
                        confirmButtonColor: '#10b981',
                        timer: 4000,
                        timerProgressBar: true
                    });
                } else if (type === 'error') {
                    Swal.fire({
                        title: 'Error',
                        text: message,
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                } else if (type === 'validation' && messagesArray) {
                    const errors = JSON.parse(messagesArray);
                    Swal.fire({
                        title: 'Errores de validación',
                        html: '<ul style="text-align: left; list-style: disc; padding-left: 20px;">' + 
                              errors.map(e => '<li>' + e + '</li>').join('') + 
                              '</ul>',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            }, 300);
        });
    }
    
    $('#editorContainer').summernote({
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onChange: function(contents) {
                // Sincronizar el contenido con el textarea oculto cada vez que cambia
                $('#message').val(contents);
                updateMessageStats(contents);
                
                // Si el usuario edita manualmente y no es una plantilla completa, resetear el flag
                // Solo mantener el flag si claramente es una plantilla completa
                const isFullTemplate = (
                    contents.indexOf('<!DOCTYPE') !== -1 || 
                    contents.indexOf('<html') !== -1 ||
                    contents.indexOf('<body') !== -1 ||
                    (contents.indexOf('table width="100%"') !== -1 && contents.indexOf('Nexus Academy') !== -1 && contents.indexOf('Nexus Academy') !== -1)
                );
                
                if (!isFullTemplate && $('#isFullTemplate').val() === '1') {
                    // El usuario editó una plantilla completa y la cambió, resetear el flag
                    $('#isFullTemplate').val('0');
                }
            },
            onBlur: function() {
                // Asegurar sincronización al perder el foco
                $('#message').val($('#editorContainer').summernote('code'));
            }
        }
    });
    
    // Sincronizar antes de enviar el formulario
    $('#emailForm').on('submit', function() {
        const content = $('#editorContainer').summernote('code');
        $('#message').val(content);
    });
    });
})();

// Variable para rastrear la plantilla actual
window.currentTemplate = null;

// Plantillas - deben estar disponibles globalmente
window.templates = {
    bienvenida: {
        subject: '¡Bienvenido a Nexus Academy Educación!',
        template_type: 'bienvenida',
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
        subject: '🎉 ¡Ofertas Especiales en Nexus Academy!',
        template_type: 'promocion',
        message: `
            <div style="background: #f8fafc; padding: 25px; border-radius: 8px; margin: 20px 0;">
                <h3 style="color: #7C3AED; font-size: 18px; font-weight: 600; margin: 0 0 15px 0;">¿Qué incluye esta oferta?</h3>
                <ul style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0; padding-left: 20px;">
                    <li style="margin-bottom: 10px;">Acceso completo a todos nuestros recursos educativos</li>
                    <li style="margin-bottom: 10px;">Contenido premium sin restricciones</li>
                    <li style="margin-bottom: 10px;">Herramientas avanzadas de aprendizaje</li>
                    <li style="margin-bottom: 10px;">Soporte prioritario del equipo</li>
                </ul>
            </div>
            
            <p style="color: #334155; font-size: 14px; line-height: 1.6; margin: 20px 0 0 0;">
                Aprovecha ahora y comienza a transformar tu experiencia educativa. Si tienes alguna pregunta, nuestro equipo está aquí para ayudarte.
            </p>
        `
    },
    seguimiento: {
        subject: '📞 Seguimiento - Tu opinión es importante para nosotros',
        template_type: 'seguimiento',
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

// Funciones globales
window.loadTemplate = function(templateName) {
    console.log('loadTemplate llamado con:', templateName);
    
    // Verificar que jQuery esté disponible
    if (typeof jQuery === 'undefined') {
        Swal.fire({
            title: 'Error',
            text: 'jQuery no está cargado. Por favor recarga la página.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return;
    }
    
    const $ = jQuery;
    
    // Mostrar loading
    Swal.fire({
        title: 'Cargando plantilla...',
        text: 'Por favor espera.',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Obtener el HTML completo de la plantilla desde el servidor
    fetch('{{ route("nexus_academy.subscriptions.get-template-html", $subscription) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
            template_type: templateName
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
        Swal.close();
        if (data.success) {
            // Guardar la plantilla actual
            window.currentTemplate = templateName;
            
            // Cargar el asunto
            $('#subject').val(data.subject);
            
            // Cargar el HTML completo en Summernote
            if ($('#editorContainer').summernote('code') !== undefined) {
                $('#editorContainer').summernote('code', data.html);
            } else {
                console.warn('Summernote no está inicializado, usando textarea directamente');
                $('#message').val(data.html);
            }
            
            // Marcar que es una plantilla completa
            $('#isFullTemplate').val('1');
            
            // Sincronizar con el textarea oculto
            const messageContent = $('#editorContainer').summernote('code') || data.html;
            $('#message').val(messageContent);
            updateMessageStats(messageContent);
            
            // Mostrar confirmación
            Swal.fire({
                title: 'Plantilla cargada',
                text: 'La plantilla "' + templateName + '" ha sido cargada correctamente. Puedes editarla completamente.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        } else {
            throw new Error(data.message || 'Error al cargar la plantilla');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error completo:', error);
        Swal.fire({
            title: 'Error',
            text: error.message || 'Ocurrió un error al cargar la plantilla.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    });
}

window.sendWithTemplate = function(templateName) {
    console.log('sendWithTemplate llamado con:', templateName);
    
    // Verificar que jQuery esté disponible
    if (typeof jQuery === 'undefined') {
        Swal.fire({
            title: 'Error',
            text: 'jQuery no está cargado. Por favor recarga la página.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return;
    }
    
    const $ = jQuery;
    const template = window.templates[templateName];
    
    if (!template) {
        console.error('Plantilla no encontrada:', templateName);
        Swal.fire({
            title: 'Error',
            text: 'Plantilla no encontrada.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return;
    }
    
    console.log('Plantilla encontrada:', template);
    
    // Confirmar envío
    Swal.fire({
        title: '¿Enviar correo?',
        html: `
            <p class="text-gray-600 mb-2">Se enviará el correo con la plantilla:</p>
            <p class="font-semibold text-gray-900 mb-4">${template.subject}</p>
            <p class="text-sm text-gray-500">Destinatario: <strong>{{ $subscription->email }}</strong></p>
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
            console.log('Usuario confirmó el envío');
            
            // Cargar la plantilla primero
            $('#subject').val(template.subject);
            
            // Asegurarse de que Summernote esté inicializado
            if ($('#editorContainer').summernote('code') !== undefined) {
                $('#editorContainer').summernote('code', template.message);
            } else {
                console.warn('Summernote no está inicializado, usando textarea directamente');
                $('#message').val(template.message);
            }
            
            // Sincronizar con el textarea
            const messageContent = $('#editorContainer').summernote('code') || template.message;
            $('#message').val(messageContent);
            
            console.log('Plantilla cargada. Asunto:', template.subject);
            console.log('Mensaje:', messageContent.substring(0, 100) + '...');
            
            // Enviar el formulario
            const form = document.getElementById('emailForm');
            if (!form) {
                console.error('Formulario no encontrado');
                Swal.fire({
                    title: 'Error',
                    text: 'No se encontró el formulario.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
                return;
            }
            
            const formData = new FormData(form);
            
            // Verificar que los datos estén en el FormData
            console.log('Asunto en FormData:', formData.get('subject'));
            console.log('Mensaje en FormData:', formData.get('message') ? formData.get('message').substring(0, 100) + '...' : 'VACÍO');
            
            // Mostrar loading
            Swal.fire({
                title: 'Enviando...',
                text: 'Por favor espera mientras se envía el correo.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Enviar por AJAX
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token')
                }
            })
            .then(async response => {
                console.log('Respuesta recibida:', response.status, response.statusText);
                const contentType = response.headers.get('content-type');
                
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Respuesta no es JSON:', text.substring(0, 200));
                    throw new Error('La respuesta del servidor no es válida. Por favor, intenta de nuevo.');
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Datos recibidos:', data);
                if (data.success) {
                    Swal.fire({
                        title: '¡Enviado!',
                        text: data.message || 'Correo enviado exitosamente.',
                        icon: 'success',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Perfecto'
                    }).then(() => {
                        window.location.href = '{{ route("nexus_academy.subscriptions.index") }}';
                    });
                } else {
                    throw new Error(data.message || 'Error al enviar el correo');
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                Swal.fire({
                    title: 'Error',
                    text: error.message || 'Ocurrió un error al enviar el correo. Revisa la consola para más detalles.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

function updateMessageStats(html) {
    const text = $(html).text() || html.replace(/<[^>]*>/g, '');
    const words = text.trim().split(/\s+/).filter(word => word.length > 0);
    const wordCount = words.length;
    const charCount = text.length;
    // Puedes mostrar esto en algún lugar si lo deseas
}

// Manejo de archivos adjuntos
document.getElementById('attachments').addEventListener('change', function(e) {
    const fileList = document.getElementById('fileList');
    fileList.innerHTML = '';
    
    Array.from(e.target.files).forEach((file, index) => {
        const fileItem = document.createElement('div');
        fileItem.className = 'file-item flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200';
        fileItem.innerHTML = `
            <div class="flex items-center space-x-3">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div>
                    <p class="text-sm font-medium text-gray-900">${file.name}</p>
                    <p class="text-xs text-gray-500">${formatFileSize(file.size)}</p>
                </div>
            </div>
        `;
        fileList.appendChild(fileItem);
    });
});

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

function previewEmail() {
    const subject = document.getElementById('subject').value;
    const message = $('#editorContainer').summernote('code');
    
    if (!subject || !message) {
        Swal.fire({
            title: 'Campos requeridos',
            text: 'Por favor completa el asunto y el mensaje antes de ver la vista previa.',
            icon: 'warning',
            confirmButtonColor: '#3b82f6'
        });
        return;
    }
    
    // Mostrar loading
    Swal.fire({
        title: 'Generando vista previa...',
        text: 'Por favor espera.',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Obtener el tipo de plantilla actual
    const templateType = window.currentTemplate || null;
    
    // Llamar al endpoint para obtener la vista previa completa
    fetch('{{ route("nexus_academy.subscriptions.preview-email", $subscription) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
            subject: subject,
            message: message,
            template_type: templateType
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
        Swal.close();
        if (data.success) {
            document.getElementById('previewSubject').textContent = subject;
            // Mostrar el HTML completo de la plantilla en un iframe para simular Gmail
            const previewBody = document.getElementById('previewBody');
            previewBody.innerHTML = '';
            
            // Crear un iframe para mostrar el email como en Gmail
            const iframe = document.createElement('iframe');
            iframe.style.width = '100%';
            iframe.style.height = '100%';
            iframe.style.border = 'none';
            iframe.style.background = '#f4f6f8';
            iframe.style.display = 'block';
            iframe.srcdoc = data.html;
            
            // Ajustar altura del iframe cuando se cargue el contenido
            iframe.onload = function() {
                try {
                    const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                    const body = iframeDoc.body;
                    const html = iframeDoc.documentElement;
                    
                    // Obtener la altura real del contenido
                    const height = Math.max(
                        body.scrollHeight,
                        body.offsetHeight,
                        html.clientHeight,
                        html.scrollHeight,
                        html.offsetHeight
                    );
                    
                    // Obtener la altura disponible del contenedor
                    const container = previewBody.parentElement;
                    const containerHeight = container.clientHeight;
                    
                    // Establecer altura: usar la altura del contenido o la del contenedor, la que sea menor
                    // Esto evita que el iframe sea más grande que el contenedor
                    iframe.style.height = Math.min(height, containerHeight) + 'px';
                    iframe.style.maxHeight = containerHeight + 'px';
                    iframe.style.overflow = 'auto';
                } catch (e) {
                    // Si hay error de CORS, usar altura del contenedor
                    const container = previewBody.parentElement;
                    iframe.style.height = container.clientHeight + 'px';
                }
            };
            
            previewBody.appendChild(iframe);
            
            document.getElementById('previewModal').classList.remove('hidden');
            document.getElementById('previewModal').classList.add('flex');
        } else {
            throw new Error(data.message || 'Error al generar la vista previa');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error completo:', error);
        Swal.fire({
            title: 'Error',
            text: error.message || 'Ocurrió un error al generar la vista previa.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    });
}

function closePreview() {
    document.getElementById('previewModal').classList.add('hidden');
    document.getElementById('previewModal').classList.remove('flex');
}

function submitForm() {
    document.getElementById('emailForm').submit();
}

// Manejo de envío del formulario
document.getElementById('emailForm').addEventListener('submit', function(e) {
    const subject = document.getElementById('subject').value;
    const message = $('#editorContainer').summernote('code');
    
    // Asegurarse de que el contenido de Summernote se sincronice con el textarea
    $('#message').val(message);
    
    // Validar que haya contenido (asunto o mensaje)
    const hasContent = (subject && subject.trim() !== '') || 
                      (message && message.trim() !== '' && message !== '<p><br></p>' && message !== '<p></p>');
    
    if (!hasContent) {
        e.preventDefault();
        Swal.fire({
            title: 'Contenido requerido',
            text: 'Por favor completa el asunto y/o el mensaje, o selecciona una plantilla para enviar.',
            icon: 'warning',
            confirmButtonColor: '#3b82f6'
        });
        return false;
    }
    
    // Si no hay asunto pero hay mensaje, usar un asunto por defecto
    if (!subject || subject.trim() === '') {
        document.getElementById('subject').value = 'Mensaje de Nexus Academy Educación';
    }
    
    // Si no hay mensaje pero hay asunto, usar un mensaje por defecto
    if (!message || message.trim() === '' || message === '<p><br></p>' || message === '<p></p>') {
        $('#message').val('<p>Estimado/a suscriptor,</p><p>Le enviamos este mensaje desde Nexus Academy Educación.</p>');
    }
});
</script>
@endpush
@endsection


