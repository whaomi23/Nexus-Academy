<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- Estilos CSS para optimización móvil -->
<style>
/* Ajustes para que intl-tel-input combine con el diseño */
.iti { 
    width: 100%; 
    position: relative;
}
.iti__flag { box-shadow: none; }
.iti--allow-dropdown input { padding-left: 58px; }
.tel-input-custom { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }

/* Asegurar que el dropdown de intl-tel-input no se superponga al header sticky */
#contact-modal .iti__country-list {
    z-index: 110 !important;
    max-height: 16rem;
    overflow-y: auto;
    position: absolute !important;
}

/* Asegurar que el header sticky esté por encima del dropdown */
#contact-modal .sticky {
    z-index: 100 !important;
    background-color: white !important;
}

/* Asegurar que el contenedor del modal tenga el contexto de apilamiento correcto */
#contact-modal .contact-modal-panel {
    position: relative;
    z-index: 1;
}

/* Asegurar que el campo de teléfono se comporte como los demás campos */
#contact-modal .iti {
    position: relative;
    z-index: 1;
}

/* Cuando el dropdown está abierto, asegurar que no se superponga al header */
#contact-modal .iti--show-flags {
    z-index: 1;
}

/* Contornos azules en campos del formulario del modal */
#contact-modal input[type="text"],
#contact-modal input[type="email"],
#contact-modal input[type="tel"],
#contact-modal input[type="url"],
#contact-modal textarea,
#contact-modal select {
    border-color: #e2e8f0;
    color: #0f172a;
}

#contact-modal input[type="text"]:focus,
#contact-modal input[type="email"]:focus,
#contact-modal input[type="tel"]:focus,
#contact-modal input[type="url"]:focus,
#contact-modal textarea:focus,
#contact-modal select:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.12);
    outline: none;
}

#contact-modal input::placeholder,
#contact-modal textarea::placeholder {
    color: #94a3b8;
}

#contact-modal input[type="checkbox"] {
    accent-color: #7c3aed;
}

/* Optimización del modal para móvil */
@media (max-width: 639px) {
    #contact-modal {
        padding: 0.5rem;
    }

    #contact-modal .contact-modal-panel {
        margin: 0.5rem;
        max-height: calc(100vh - 1rem);
    }

    /* Mejorar el scroll en móvil */
    #contact-modal .overflow-y-auto {
        -webkit-overflow-scrolling: touch;
    }

    /* Optimizar inputs para móvil */
    #contact-modal input[type="text"],
    #contact-modal input[type="email"],
    #contact-modal input[type="tel"],
    #contact-modal input[type="url"] {
        font-size: 16px; /* Previene zoom en iOS */
        padding: 0.75rem;
    }

    /* Mejorar checkboxes en móvil */
    #contact-modal input[type="checkbox"] {
        transform: scale(1.2);
        margin-top: 0.125rem;
    }

    /* Optimizar botones para touch */
    #contact-modal button {
        min-height: 44px; /* Tamaño mínimo recomendado para touch */
        touch-action: manipulation;
    }

    /* Mejorar labels en móvil */
}

/* Mejorar el modal en pantallas muy pequeñas */
@media (max-width: 375px) {
    #contact-modal .contact-modal-panel {
        margin: 0.25rem;
        max-height: calc(100vh - 0.5rem);
    }

    #contact-modal .px-4 {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
}

/* Optimización para landscape en móvil */
@media (max-width: 639px) and (orientation: landscape) {
    #contact-modal .max-h-\[95vh\] {
        max-height: 90vh;
    }

    #contact-modal .space-y-4 {
        gap: 0.75rem;
    }
}

#contact-modal { font-family: 'Inter', sans-serif; }
#contact-modal h2,
#contact-modal h3 { font-family: 'Poppins', sans-serif; }
</style>

<!-- Modal de Formulario de Contacto -->
<div id="contact-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/60 p-2 backdrop-blur-sm sm:p-4">
    <div class="contact-modal-panel max-h-[95vh] w-full max-w-3xl overflow-y-auto rounded-2xl border border-white/80 bg-white shadow-2xl sm:max-h-[90vh]" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
        <!-- Header del Modal -->
        <div class="sticky top-0 z-20 rounded-t-2xl border-b border-slate-200 bg-white/95 px-5 py-4 backdrop-blur sm:px-7">
            <div class="flex items-center justify-between">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-indigo-700 text-lg font-extrabold text-white shadow-md">
                        N
                    </div>
                    <div class="min-w-0">
                        <h2 id="contact-modal-title" class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">Hablemos de tu institución</h2>
                        <p class="hidden text-xs text-slate-500 sm:block">Comparte tus datos y te ayudaremos a encontrar la mejor solución.</p>
                    </div>
                </div>
                <button type="button" onclick="closeContactModal()" aria-label="Cerrar formulario"
                        class="ml-3 flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Formulario -->
        <form id="contact-form" data-step-form action="{{ route('nexus_academy.contact.store') }}" method="POST" class="space-y-5 p-5 sm:p-7">
            @csrf

            <div data-wizard-step="Datos de contacto" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">
                    Nombre <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nombre" name="nombre" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="Ingresa tu nombre"
                       value="{{ old('nombre') }}">
            </div>

            <!-- Apellidos -->
            <div>
                <label for="apellidos" class="block text-sm font-medium text-slate-700 mb-2">
                    Apellidos <span class="text-red-500">*</span>
                </label>
                <input type="text" id="apellidos" name="apellidos" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="Ingresa tus apellidos"
                       value="{{ old('apellidos') }}">
            </div>

            <!-- Celular -->
            <div>
                <label for="celular" class="block text-sm font-medium text-slate-700 mb-2">
                    Celular <span class="text-red-500">*</span>
                </label>
                <input type="tel" id="celular" name="celular" required aria-required="true"
                       class="tel-input-custom w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="Teléfono"
                       value="{{ old('celular') }}">
            </div>

            <!-- Correo Institucional -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                    Correo Institucional <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="tu.correo@institucion.edu"
                       value="{{ old('email') }}">
            </div>
            </div>

            <div data-wizard-step="Tu institución" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Institución Educativa -->
            <div>
                <label for="institucion" class="block text-sm font-medium text-slate-700 mb-2">
                    Institución Educativa <span class="text-red-500">*</span>
                </label>
                <input type="text" id="institucion" name="institucion" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="Nombre de tu institución educativa"
                       value="{{ old('institucion') }}">
            </div>

            <!-- Puesto/Cargo -->
            <div>
                <label for="puesto" class="block text-sm font-medium text-slate-700 mb-2">
                    Puesto/Cargo <span class="text-red-500">*</span>
                </label>
                <input type="text" id="puesto" name="puesto" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="Tu puesto o cargo actual"
                       value="{{ old('puesto') }}">
            </div>

            <!-- Ciudad y Estado -->
            <div class="grid grid-cols-1 gap-4 sm:col-span-2 sm:grid-cols-2">
                <div>
                    <label for="ciudad" class="block text-sm font-medium text-slate-700 mb-2">
                        Ciudad <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="ciudad" name="ciudad" required
                           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                           placeholder="Tu ciudad"
                           value="{{ old('ciudad') }}">
                </div>
                <div>
                    <label for="estado" class="block text-sm font-medium text-slate-700 mb-2">
                        Estado <span class="text-red-500">*</span>
                    </label>
                    <select id="estado" name="estado" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-violet-600 focus:ring-2 focus:ring-violet-600">
                        <option value="">Selecciona tu estado</option>
                        <option value="CDMX" {{ old('estado') == 'CDMX' ? 'selected' : '' }}>Ciudad de México</option>
                        <option value="Jalisco" {{ old('estado') == 'Jalisco' ? 'selected' : '' }}>Jalisco</option>
                        <option value="Nuevo León" {{ old('estado') == 'Nuevo León' ? 'selected' : '' }}>Nuevo León</option>
                        <option value="Puebla" {{ old('estado') == 'Puebla' ? 'selected' : '' }}>Puebla</option>
                        <option value="Veracruz" {{ old('estado') == 'Veracruz' ? 'selected' : '' }}>Veracruz</option>
                        <option value="Guanajuato" {{ old('estado') == 'Guanajuato' ? 'selected' : '' }}>Guanajuato</option>
                        <option value="Yucatán" {{ old('estado') == 'Yucatán' ? 'selected' : '' }}>Yucatán</option>
                        <option value="Quintana Roo" {{ old('estado') == 'Quintana Roo' ? 'selected' : '' }}>Quintana Roo</option>
                        <option value="Chihuahua" {{ old('estado') == 'Chihuahua' ? 'selected' : '' }}>Chihuahua</option>
                        <option value="Sonora" {{ old('estado') == 'Sonora' ? 'selected' : '' }}>Sonora</option>
                        <option value="Coahuila" {{ old('estado') == 'Coahuila' ? 'selected' : '' }}>Coahuila</option>
                        <option value="Tamaulipas" {{ old('estado') == 'Tamaulipas' ? 'selected' : '' }}>Tamaulipas</option>
                        <option value="Michoacán" {{ old('estado') == 'Michoacán' ? 'selected' : '' }}>Michoacán</option>
                        <option value="Oaxaca" {{ old('estado') == 'Oaxaca' ? 'selected' : '' }}>Oaxaca</option>
                        <option value="Chiapas" {{ old('estado') == 'Chiapas' ? 'selected' : '' }}>Chiapas</option>
                        <option value="Tabasco" {{ old('estado') == 'Tabasco' ? 'selected' : '' }}>Tabasco</option>
                        <option value="Campeche" {{ old('estado') == 'Campeche' ? 'selected' : '' }}>Campeche</option>
                        <option value="Durango" {{ old('estado') == 'Durango' ? 'selected' : '' }}>Durango</option>
                        <option value="Sinaloa" {{ old('estado') == 'Sinaloa' ? 'selected' : '' }}>Sinaloa</option>
                        <option value="Zacatecas" {{ old('estado') == 'Zacatecas' ? 'selected' : '' }}>Zacatecas</option>
                        <option value="San Luis Potosí" {{ old('estado') == 'San Luis Potosí' ? 'selected' : '' }}>San Luis Potosí</option>
                        <option value="Aguascalientes" {{ old('estado') == 'Aguascalientes' ? 'selected' : '' }}>Aguascalientes</option>
                        <option value="Querétaro" {{ old('estado') == 'Querétaro' ? 'selected' : '' }}>Querétaro</option>
                        <option value="Hidalgo" {{ old('estado') == 'Hidalgo' ? 'selected' : '' }}>Hidalgo</option>
                        <option value="Tlaxcala" {{ old('estado') == 'Tlaxcala' ? 'selected' : '' }}>Tlaxcala</option>
                        <option value="Morelos" {{ old('estado') == 'Morelos' ? 'selected' : '' }}>Morelos</option>
                        <option value="Guerrero" {{ old('estado') == 'Guerrero' ? 'selected' : '' }}>Guerrero</option>
                        <option value="Colima" {{ old('estado') == 'Colima' ? 'selected' : '' }}>Colima</option>
                        <option value="Nayarit" {{ old('estado') == 'Nayarit' ? 'selected' : '' }}>Nayarit</option>
                        <option value="Baja California" {{ old('estado') == 'Baja California' ? 'selected' : '' }}>Baja California</option>
                        <option value="Baja California Sur" {{ old('estado') == 'Baja California Sur' ? 'selected' : '' }}>Baja California Sur</option>
                    </select>
                </div>
            </div>

            <!-- Sitio Web -->
            <div class="sm:col-span-2">
                <label for="sitio_web" class="block text-sm font-medium text-slate-700 mb-2">
                    Sitio Web
                </label>
                <input type="url" id="sitio_web" name="sitio_web"
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                       placeholder="https://tu-sitio-web.com"
                       value="{{ old('sitio_web') }}">
            </div>
            </div>

            <div data-wizard-step="Tu solicitud" class="space-y-5">
            <!-- Preferencias de Contacto -->
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <input type="checkbox" id="whatsapp" name="whatsapp" value="1"
                           class="mt-1 h-4 w-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600"
                           {{ old('whatsapp') ? 'checked' : '' }}>
                    <label for="whatsapp" class="flex cursor-pointer items-center gap-2 text-sm leading-5 text-slate-700">
                        <svg class="h-5 w-5 shrink-0 text-violet-700" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        <span>Prefiero que me contacten por WhatsApp</span>
                    </label>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <input type="checkbox" id="email_contact" name="email_contact" value="1"
                           class="mt-1 h-4 w-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600"
                           {{ old('email_contact') ? 'checked' : '' }}>
                    <label for="email_contact" class="flex cursor-pointer items-center gap-2 text-sm leading-5 text-slate-700">
                        <svg class="h-5 w-5 shrink-0 text-violet-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Prefiero que me contacten por correo electrónico</span>
                    </label>
                </div>
            </div>

            <!-- Tipo de Solicitud -->
            <div>
                <label for="tipo_solicitud" class="block text-sm font-medium text-slate-700 mb-2">
                    ¿Qué te interesa explorar? <span class="text-red-500">*</span>
                </label>
                <select id="tipo_solicitud" name="tipo_solicitud" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-violet-600 focus:ring-2 focus:ring-violet-600">
                    <option value="">Selecciona una opción</option>
                    <option value="experiencia_vr" {{ old('tipo_solicitud') == 'experiencia_vr' ? 'selected' : '' }}>Experiencia VR</option>
                    <option value="demo" {{ old('tipo_solicitud') == 'demo' ? 'selected' : '' }}>Demo</option>
                </select>
            </div>

            <!-- Mensaje -->
            <div>
                <label for="mensaje" class="block text-sm font-medium text-slate-700 mb-2">
                    Cuéntanos sobre tu proyecto <span class="font-normal text-slate-500">(opcional)</span>
                </label>
                <textarea id="mensaje" name="mensaje" rows="4"
                          class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-600 focus:ring-2 focus:ring-violet-600"
                          placeholder="Cuéntanos sobre tu proyecto o necesidades específicas...">{{ old('mensaje') }}</textarea>
            </div>

            <!-- Checkboxes de Términos y Condiciones -->
            <div class="space-y-3 sm:space-y-4 pt-3 sm:pt-4 border-t border-gray-200">
                <div class="flex items-start space-x-2 sm:space-x-3">
                    <input type="checkbox" id="terminos" name="terminos" value="1" required
                           class="mt-1 h-4 w-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600"
                           {{ old('terminos') ? 'checked' : '' }}>
                    <label for="terminos" class="text-xs sm:text-sm text-slate-700">
                        Acepto los términos y condiciones y la política de privacidad <span class="text-red-500">*</span>
                    </label>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                <button type="button" onclick="closeContactModal()"
                        class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 sm:min-w-32">
                    Cancelar
                </button>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-700 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-700/20 transition hover:bg-violet-800 sm:min-w-48">
                    Enviar solicitud
                </button>
            </div>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript para el Modal de Contacto -->
<script>
// Función para abrir el modal de contacto
function openContactModal() {
    const modal = document.getElementById('contact-modal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Asegurar que el event listener del formulario esté agregado
        const form = document.getElementById('contact-form');
        if (form && !form.hasAttribute('data-listener-added')) {
            form.addEventListener('submit', handleContactFormSubmit);
            form.setAttribute('data-listener-added', 'true');
        }

        // Inicializar intl-tel-input si no está inicializado
        const phoneInputModal = modal.querySelector('#celular');
        if (phoneInputModal && window.intlTelInput && !phoneInputModal.hasAttribute('data-intl-tel-input-id')) {
            const itiInstance = window.intlTelInput(phoneInputModal, {
                initialCountry: 'mx',
                separateDialCode: true,
                preferredCountries: ['mx', 'us', 'es', 'co'],
                utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js'
            });

            // Cerrar el dropdown cuando se hace scroll en el modal
            const modalContent = modal.querySelector('.bg-white');
            if (modalContent) {
                modalContent.addEventListener('scroll', function() {
                    const countryList = modal.querySelector('.iti__country-list');
                    if (countryList && !countryList.classList.contains('iti__hide')) {
                        itiInstance.closeDropdown();
                    }
                }, { passive: true });
            }
        }

        // Enfocar el primer campo
        setTimeout(() => {
            const firstInput = modal.querySelector('input[required]');
            if (firstInput) {
                firstInput.focus();
            }
        }, 100);
    }
}

// Función para cerrar el modal de contacto
function closeContactModal() {
    const modal = document.getElementById('contact-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';

        // Limpiar el formulario
        const form = document.getElementById('contact-form');
        if (form) {
            form.reset();
        }
        
        // Resetear la bandera de envío
        isSubmitting = false;
    }
}

// Variable para prevenir doble envío
let isSubmitting = false;

// Función para manejar el envío del formulario
function handleContactFormSubmit(e) {
    // Prevenir el envío normal del formulario
    if (e && e.preventDefault) {
        e.preventDefault();
    }
    
    // Obtener el formulario
    const form = e?.target || document.getElementById('contact-form');
    if (!form) {
        console.error('No se encontró el formulario');
        return false;
    }

    // Prevenir doble envío
    if (isSubmitting) {
        console.warn('El formulario ya se está enviando, ignorando solicitud duplicada');
        return false;
    }

    // Marcar como enviándose
    isSubmitting = true;

    console.log('Formulario enviándose vía AJAX...', form);

    // Mostrar loading en el botón
    const submitBtn = form.querySelector('button[type="submit"]');
    if (!submitBtn) {
        console.error('No se encontró el botón de envío');
        return false;
    }
    
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Enviando...';
    submitBtn.disabled = true;

    // Recopilar datos del formulario
    const formData = new FormData(form);

    // Formatear el teléfono con intl-tel-input si está disponible
    const phoneInput = form.querySelector('#celular');
    if (phoneInput && window.intlTelInput) {
        try {
            // Intentar obtener la instancia usando getInstance si está disponible
            let itiInstance = null;
            if (typeof window.intlTelInput.getInstance === 'function') {
                itiInstance = window.intlTelInput.getInstance(phoneInput);
            } else {
                // Si getInstance no está disponible, buscar la instancia en el elemento
                itiInstance = phoneInput._itiInstance || phoneInput.iti || null;
            }
            
            if (itiInstance && typeof itiInstance.getNumber === 'function') {
                // Obtener el número completo con código de país
                const fullNumber = itiInstance.getNumber();
                if (fullNumber) {
                    formData.set('celular', fullNumber);
                    console.log('Número formateado:', fullNumber);
                }
            }
        } catch (error) {
            console.warn('Error al obtener número de teléfono:', error);
            // Continuar sin formatear el número
        }
    }

    // Obtener el token CSRF
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     form.querySelector('input[name="_token"]')?.value;

    if (!csrfToken) {
        showErrorMessage('Error de seguridad. Por favor, recarga la página e inténtalo de nuevo.');
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        isSubmitting = false; // Permitir nuevos envíos
        return;
    }

    // Log para depuración
    console.log('URL del formulario:', form.action);
    console.log('Token CSRF:', csrfToken ? 'Presente' : 'Faltante');
    console.log('Datos del formulario:', Object.fromEntries(formData));
    
    // Crear un timeout para evitar que se quede colgado
    const timeoutId = setTimeout(() => {
        console.error('Timeout: La petición está tardando demasiado');
        showErrorMessage('La petición está tardando demasiado. Por favor, verifica tu conexión e inténtalo de nuevo.');
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }, 30000); // 30 segundos
    
    // Enviar datos vía AJAX
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(async response => {
        console.log('Respuesta recibida:', response.status, response.statusText);
        
        const contentType = response.headers.get('content-type');
        console.log('Content-Type:', contentType);
        
        if (response.ok) {
            if (contentType && contentType.includes('application/json')) {
                try {
                    const data = await response.json();
                    console.log('Datos JSON recibidos:', data);
                    return data;
                } catch (jsonError) {
                    console.error('Error al parsear JSON:', jsonError);
                    return { success: true, message: 'Mensaje enviado exitosamente' };
                }
            }
            return { success: true, message: 'Mensaje enviado exitosamente' };
        }

        // Manejar errores de validación (422)
        if (response.status === 422) {
            try {
                const errorData = await response.json();
                console.log('Errores de validación completos:', JSON.stringify(errorData, null, 2));
                
                // Extraer todos los mensajes de error
                let allErrors = {};
                let errorMessage = '';
                
                if (errorData.errors) {
                    allErrors = errorData.errors;
                    // Construir mensaje con todos los errores
                    const errorMessages = [];
                    for (const [field, messages] of Object.entries(errorData.errors)) {
                        if (Array.isArray(messages)) {
                            errorMessages.push(...messages);
                        } else if (typeof messages === 'string') {
                            errorMessages.push(messages);
                        }
                    }
                    errorMessage = errorMessages.join('\n');
                } else if (errorData.message) {
                    errorMessage = errorData.message;
                    allErrors = { general: [errorData.message] };
                } else {
                    errorMessage = 'Error de validación en el formulario. Por favor, verifica todos los campos requeridos.';
                    allErrors = { general: [errorMessage] };
                }
                
                // Mostrar el mensaje de error directamente
                showErrorMessage(errorMessage || 'Error de validación en el formulario. Por favor, verifica todos los campos.');
                
                // Restaurar el botón y la bandera de envío
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
                isSubmitting = false; // Permitir nuevos envíos
                
                // No continuar con el flujo normal
                return;
            } catch (jsonError) {
                console.error('Error al parsear errores de validación:', jsonError);
                const errorMsg = jsonError.message || 'Error de validación en el formulario. Por favor, verifica todos los campos.';
                showErrorMessage(errorMsg);
                
                // Restaurar el botón y la bandera de envío
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
                isSubmitting = false; // Permitir nuevos envíos
                return;
            }
        }

        // Otros errores
        try {
            const errorText = await response.text();
            console.log('Error del servidor:', errorText);
            throw { type: 'server', message: errorText || 'Error en el servidor' };
        } catch (textError) {
            console.error('Error al leer respuesta:', textError);
            throw { type: 'server', message: `Error ${response.status}: ${response.statusText}` };
        }
    })
    .then(data => {
        clearTimeout(timeoutId); // Limpiar el timeout
        
        if (data && data.success) {
            // Limpiar el formulario
            form.reset();
            
            // Limpiar intl-tel-input si está disponible
            if (phoneInput && window.intlTelInput) {
                try {
                    let itiInstance = null;
                    if (typeof window.intlTelInput.getInstance === 'function') {
                        itiInstance = window.intlTelInput.getInstance(phoneInput);
                    } else {
                        itiInstance = phoneInput._itiInstance || phoneInput.iti || null;
                    }
                    
                    if (itiInstance && typeof itiInstance.setNumber === 'function') {
                        itiInstance.setNumber('');
                    }
                } catch (error) {
                    console.warn('Error al limpiar teléfono:', error);
                }
            }

            // Restaurar el botón y la bandera de envío
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
            isSubmitting = false; // Permitir nuevos envíos

            // Si hay una redirección (para usuarios marketing/admin), redirigir después de mostrar el mensaje
            if (data.redirect) {
                // Mostrar mensaje de éxito brevemente y luego redirigir
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: '¡Éxito!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'Ver Contactos',
                        confirmButtonColor: '#7C3AED',
                        customClass: {
                            popup: 'rounded-2xl shadow-2xl',
                            title: 'font-bold',
                            confirmButton: 'font-bold'
                        },
                        buttonsStyling: true,
                        timer: 3000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    // Fallback si SweetAlert2 no está disponible - usar showSuccessMessage
                    showSuccessMessage(data.message, false);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                }
            } else {
                // Mostrar mensaje de éxito y cerrar el modal después de aceptar
                showSuccessMessage(data.message, true);
            }
        } else {
            // Mostrar mensaje de error
            showErrorMessage(data?.message || 'Hubo un error al procesar tu solicitud');

            // Restaurar el botón y la bandera de envío
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
            isSubmitting = false; // Permitir nuevos envíos
        }
    })
    .catch(error => {
        clearTimeout(timeoutId); // Limpiar el timeout
        
        console.error('Error completo:', error);
        if (error.stack) {
            console.error('Stack trace:', error.stack);
        }

        // Manejar errores de validación
        if (error && error.type === 'validation' && error.errors) {
            let errorMessages = [];
            for (const [field, messages] of Object.entries(error.errors)) {
                if (Array.isArray(messages)) {
                    errorMessages.push(...messages);
                } else if (typeof messages === 'string') {
                    errorMessages.push(messages);
                } else {
                    errorMessages.push(String(messages));
                }
            }
            
            // Si hay mensajes específicos, mostrarlos; si no, mostrar mensaje genérico
            if (errorMessages.length > 0) {
                showErrorMessage(errorMessages.join('\n'));
            } else {
                showErrorMessage('Por favor, completa todos los campos requeridos correctamente.');
            }
        } else if (error && error.message) {
            // Mostrar mensaje de error específico
            showErrorMessage(error.message);
        } else {
            // Mostrar mensaje de error genérico
            showErrorMessage('Hubo un error al enviar tu solicitud. Por favor, verifica tu conexión e inténtalo de nuevo.');
        }

        // Restaurar el botón y la bandera de envío
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        isSubmitting = false; // Permitir nuevos envíos
    });
}

// Función para mostrar mensaje de éxito con SweetAlert2
function showSuccessMessage(message, closeModal = false) {
    // Asegurar que SweetAlert2 esté cargado
    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 no está cargado. Asegúrate de incluir la librería.');
        // Intentar cargar SweetAlert2 dinámicamente
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
        script.onload = () => {
            mostrarMensajeExito(message, closeModal);
        };
        document.head.appendChild(script);
        return;
    }
    
    mostrarMensajeExito(message, closeModal);
}

function mostrarMensajeExito(message, closeModal) {
    const swalConfig = {
        title: '¡Éxito!',
        text: message || '¡Mensaje enviado exitosamente!',
        icon: 'success',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#7C3AED',
        customClass: {
            popup: 'rounded-2xl shadow-2xl',
            title: 'font-bold',
            confirmButton: 'font-bold'
        },
        buttonsStyling: true
    };

    if (closeModal) {
        Swal.fire(swalConfig).then(() => {
            closeContactModal();
        });
    } else {
        Swal.fire(swalConfig);
    }
}

// Función para mostrar mensaje de error con SweetAlert2
function showErrorMessage(message) {
    // Asegurar que SweetAlert2 esté cargado
    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 no está cargado. Asegúrate de incluir la librería.');
        // Intentar cargar SweetAlert2 dinámicamente
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
        script.onload = () => {
            mostrarMensajeError(message);
        };
        document.head.appendChild(script);
        return;
    }
    
    mostrarMensajeError(message);
}

function mostrarMensajeError(message) {
    Swal.fire({
        title: 'Error',
        text: message || 'Hubo un error al procesar tu solicitud',
        icon: 'error',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#ef4444',
        customClass: {
            popup: 'rounded-2xl shadow-2xl',
            title: 'font-bold',
            confirmButton: 'font-bold'
        },
        buttonsStyling: true
    });
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Agregar el event listener del formulario (solo una vez)
    const form = document.getElementById('contact-form');
    if (form && !form.hasAttribute('data-listener-added')) {
        form.addEventListener('submit', handleContactFormSubmit);
        form.setAttribute('data-listener-added', 'true');
        console.log('Event listener agregado al formulario');
    } else if (form) {
        console.log('Event listener ya estaba agregado al formulario');
    } else {
        console.warn('Formulario no encontrado en DOMContentLoaded');
    }

    // Cerrar modal al hacer clic fuera de él
    const modal = document.getElementById('contact-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeContactModal();
            }
        });
    }

    // Cerrar modal con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeContactModal();
        }
    });

    // Mostrar mensajes de sesión con SweetAlert2 al cargar la página
    @if (session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¡Éxito!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#7C3AED',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    title: 'font-bold',
                    confirmButton: 'font-bold'
                },
                buttonsStyling: true
            }).then(() => {
                closeContactModal();
            });
        }
    @endif

    @if ($errors->any())
        if (typeof Swal !== 'undefined') {
            let errorMessages = '';
            @foreach ($errors->all() as $error)
                errorMessages += '{{ $error }}\n';
            @endforeach
            
            Swal.fire({
                title: 'Error de validación',
                text: errorMessages.trim(),
                icon: 'error',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#ef4444',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    title: 'font-bold',
                    confirmButton: 'font-bold'
                },
                buttonsStyling: true
            });
        }
    @endif
});
</script>

<!-- intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<script src="{{ asset('js/nexus-academy/form-wizard.js') }}"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
