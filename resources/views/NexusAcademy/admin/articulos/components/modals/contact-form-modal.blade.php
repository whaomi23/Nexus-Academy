<!-- Modal de Contacto -->
<div id="contactFormModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-[9999999] transition-all duration-500 ease-out flex items-center justify-center p-2 sm:p-4">
    <div class="relative mx-auto p-0 border-0 w-11/12 max-w-2xl shadow-2xl rounded-3xl bg-white/95 dark:bg-slate-800/95 backdrop-blur-xl overflow-hidden border border-white/20 dark:border-slate-700/50 max-h-[95vh] overflow-y-auto">
        <!-- Header con gradiente -->
        <div class="sticky top-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-6 text-white overflow-hidden z-10">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/90 via-purple-600/90 to-pink-600/90"></div>
            <div class="absolute -top-10 -right-10 w-20 h-20 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 w-20 h-20 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm border border-white/30">
                        <span class="material-icons text-2xl">contact_mail</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Contáctanos</h3>
                        <p class="text-blue-100 text-sm">Estamos aquí para ayudarte</p>
                    </div>
                </div>
                <button onclick="closeContactForm()"
                    class="p-3 text-white hover:bg-white/20 rounded-2xl transition-all duration-300 hover:scale-110 backdrop-blur-sm border border-white/30 hover:border-white/50">
                    <span class="material-icons text-xl">close</span>
                </button>
            </div>
        </div>

        <!-- Contenido del formulario -->
        <div class="p-8">
            <form id="contactForm" action="{{ route('nexus_academy.contact.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div>
                        <label for="contact_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Nombre *
                        </label>
                        <input type="text" id="contact_name" name="name" required
                            class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-slate-700 dark:text-white transition-all duration-200 hover:border-gray-300 dark:hover:border-gray-500"
                            placeholder="Tu nombre completo">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="contact_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Email *
                        </label>
                        <input type="email" id="contact_email" name="email" required
                            class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-slate-700 dark:text-white transition-all duration-200 hover:border-gray-300 dark:hover:border-gray-500"
                            placeholder="tu@email.com">
                    </div>
                </div>

                <!-- Asunto -->
                <div>
                    <label for="contact_subject" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Asunto *
                    </label>
                    <input type="text" id="contact_subject" name="subject" required
                        class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-slate-700 dark:text-white transition-all duration-200 hover:border-gray-300 dark:hover:border-gray-500"
                        placeholder="¿En qué podemos ayudarte?">
                </div>

                <!-- Mensaje -->
                <div>
                    <label for="contact_message" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Mensaje *
                    </label>
                    <textarea id="contact_message" name="message" rows="5" required
                        class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-slate-700 dark:text-white transition-all duration-200 hover:border-gray-300 dark:hover:border-gray-500"
                        placeholder="Cuéntanos más detalles..."></textarea>
                </div>

                <!-- Botones -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="closeContactForm()"
                        class="px-6 py-3 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition-all duration-200 hover:scale-105">
                        Cancelar
                    </button>
                    <button type="submit" id="contactSubmitBtn"
                        class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-400 hover:to-purple-500 transition-all duration-200 hover:scale-105 hover:shadow-lg">
                        Enviar Mensaje
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript para el Modal de Contacto -->
<script>
// Función para abrir el modal de contacto
function openContactForm() {
    const modal = document.getElementById('contactFormModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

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
function closeContactForm() {
    const modal = document.getElementById('contactFormModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';

        // Limpiar el formulario
        const form = document.getElementById('contactForm');
        if (form) {
            form.reset();
            // Remover mensajes anteriores
            const existingMessages = document.querySelectorAll('.alert-message');
            existingMessages.forEach(msg => msg.remove());
        }
    }
}

// Función para manejar el envío del formulario
function handleContactFormSubmit(e) {
    e.preventDefault(); // Prevenir el envío normal del formulario

    console.log('Formulario enviándose vía AJAX...', e.target);

    // Mostrar loading en el botón
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Enviando...';
    submitBtn.disabled = true;

    // Recopilar datos del formulario
    const formData = new FormData(e.target);

    // Enviar datos vía AJAX
    fetch(e.target.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (response.ok) {
            return response.json();
        }
        throw new Error('Error en la respuesta del servidor');
    })
    .then(data => {
        if (data.success) {
            // Mostrar mensaje de éxito
            showContactSuccessMessage(data.message);

            // Limpiar el formulario
            e.target.reset();

            // Restaurar el botón
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;

            // Cerrar modal después de 3 segundos
            setTimeout(() => {
                closeContactForm();
            }, 3000);
        } else {
            // Mostrar mensaje de error
            showContactErrorMessage(data.message);

            // Restaurar el botón
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);

        // Mostrar mensaje de error
        showContactErrorMessage('Hubo un error al enviar tu solicitud. Por favor, inténtalo de nuevo.');

        // Restaurar el botón
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}

// Función para mostrar mensaje de éxito
function showContactSuccessMessage(message) {
    // Remover mensajes anteriores
    const existingMessages = document.querySelectorAll('.alert-message');
    existingMessages.forEach(msg => msg.remove());

    // Crear mensaje de éxito
    const successDiv = document.createElement('div');
    successDiv.className = 'alert-message bg-green-50 border border-green-200 rounded-lg p-4 mb-4';
    successDiv.innerHTML = `
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-green-800">
                    ¡Mensaje enviado exitosamente!
                </h3>
                <div class="mt-2 text-sm text-green-700">
                    ${message}
                </div>
            </div>
        </div>
    `;

    // Insertar al inicio del formulario
    const form = document.getElementById('contactForm');
    form.insertBefore(successDiv, form.firstChild);
}

// Función para mostrar mensaje de error
function showContactErrorMessage(message) {
    // Remover mensajes anteriores
    const existingMessages = document.querySelectorAll('.alert-message');
    existingMessages.forEach(msg => msg.remove());

    // Crear mensaje de error
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert-message bg-red-50 border border-red-200 rounded-lg p-4 mb-4';
    errorDiv.innerHTML = `
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">
                    Error al enviar el formulario
                </h3>
                <div class="mt-2 text-sm text-red-700">
                    ${message}
                </div>
            </div>
        </div>
    `;

    // Insertar al inicio del formulario
    const form = document.getElementById('contactForm');
    form.insertBefore(errorDiv, form.firstChild);
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', handleContactFormSubmit);
    }

    // Cerrar modal al hacer clic fuera de él
    const modal = document.getElementById('contactFormModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeContactForm();
            }
        });
    }

    // Cerrar modal con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeContactForm();
        }
    });
});
</script>
