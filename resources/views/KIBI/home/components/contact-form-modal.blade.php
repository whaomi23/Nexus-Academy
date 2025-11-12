<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />

<!-- Google Fonts: Montserrat (similar a Gotham) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Estilos CSS para optimización móvil -->
<style>
/* Fuente Gotham Medium para el formulario */
@font-face {
    font-family: 'Gotham Medium';
    src: url('/kibbi-fonts/Gotham/Gotham-Medium.woff2') format('woff2'),
         url('/kibbi-fonts/Gotham/Gotham-Medium.woff') format('woff'),
         url('/kibbi-fonts/Gotham/Gotham-Medium.otf') format('opentype'),
         url('/kibbi-fonts/Gotham/Gotham-Medium.ttf') format('truetype');
    font-weight: 500;
    font-style: normal;
    font-display: swap;
}

/* Aplicar Gotham Medium a todo el formulario */
#contact-modal {
    font-family: 'Gotham Medium', 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
}

#contact-modal * {
    font-family: 'Gotham Medium', 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
}

/* Ajustes para intl-tel-input - Todo en un mismo cuadro */
#contact-modal .iti {
    width: 100% !important;
    position: relative;
    display: block;
    margin: 0;
}

#contact-modal .iti__flag-container {
    position: absolute !important;
    top: 0 !important;
    bottom: 0 !important;
    left: 0 !important;
    right: auto !important;
    z-index: 2;
    border-right: 1px solid #d1d5db;
    background-color: #f3f4f6;
    border-radius: 0.5rem 0 0 0.5rem;
    height: 100%;
    width: auto !important;
}

#contact-modal .iti__selected-flag {
    padding: 0 8px 0 10px !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    width: auto !important;
    min-width: 80px !important;
    max-width: 100px !important;
    box-sizing: border-box !important;
}

#contact-modal .iti__flag {
    box-shadow: none !important;
    margin-right: 6px !important;
    width: 20px !important;
    height: 15px !important;
    flex-shrink: 0 !important;
}

#contact-modal .iti__selected-dial-code {
    font-weight: 600 !important;
    color: #1f2937 !important;
    margin-right: 4px !important;
    font-size: 14px !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
}

#contact-modal .iti__arrow {
    border-top: 4px solid #374151 !important;
    border-left: 4px solid transparent !important;
    border-right: 4px solid transparent !important;
    margin-left: 2px !important;
    margin-top: 0 !important;
    flex-shrink: 0 !important;
    width: 0 !important;
    height: 0 !important;
}

#contact-modal .iti--allow-dropdown input,
#contact-modal .iti--allow-dropdown input[type=tel],
#contact-modal .iti--allow-dropdown input[type=text] {
    padding-left: 100px !important;
    padding-right: 16px !important;
    width: 100% !important;
    box-sizing: border-box !important;
    overflow: visible !important;
    text-overflow: clip !important;
    border: none !important;
    border-radius: 0 !important;
    background: transparent !important;
}

#contact-modal .iti input {
    border: none !important;
    background: transparent !important;
}

#contact-modal .iti__country-list {
    z-index: 30 !important;
    max-height: 200px !important;
    overflow-y: auto !important;
    position: absolute !important;
}

/* Asegurar que el dropdown se cierre correctamente */
#contact-modal .iti__country-list.iti__country-list--dropup {
    bottom: 100% !important;
    top: auto !important;
}

/* Prevenir que el dropdown tenga position fixed */
#contact-modal .iti__country-list[style*="position: fixed"] {
    position: absolute !important;
}

/* Asegurar que el contenedor .iti tenga position relative para que el dropdown se posicione correctamente */
#contact-modal .iti {
    position: relative !important;
}

/* Asegurar que el contenedor del input tenga suficiente espacio */
#contact-modal .iti > input {
    min-width: 0 !important;
    flex: 1 1 auto !important;
}

/* Asegurar que el borde del input envuelva todo - UN SOLO BORDE */
#contact-modal .iti {
    border: 2px solid #02AFC9 !important;
    border-radius: 0.5rem !important;
    background: white;
    overflow: hidden;
    display: flex;
    align-items: stretch;
}

#contact-modal .iti input {
    border: none !important;
    background: transparent !important;
    outline: none !important;
}

#contact-modal .iti input:focus {
    outline: none !important;
    box-shadow: none !important;
    border: none !important;
}

#contact-modal .iti:focus-within {
    box-shadow: 0 0 0 3px rgba(2, 175, 201, 0.12) !important;
    border-color: #0087AD !important;
}

/* Contornos azules en campos del formulario del modal */
#contact-modal input[type="text"],
#contact-modal input[type="email"],
#contact-modal input[type="url"],
#contact-modal textarea,
#contact-modal select {
    border-color: #02AFC9 !important; /* azul KIBI */
    border-width: 2px !important;
    color: #000000 !important;
}

/* Excluir el input de teléfono porque ya tiene su propio borde en .iti */
#contact-modal input[type="tel"]:not(.iti__tel-input) {
    border-color: #02AFC9 !important;
    border-width: 2px !important;
    color: #000000 !important;
}

#contact-modal input[type="text"]:focus,
#contact-modal input[type="email"]:focus,
#contact-modal input[type="url"]:focus,
#contact-modal textarea:focus,
#contact-modal select:focus {
    border-color: #0087AD !important; /* azul profundo */
    box-shadow: 0 0 0 3px rgba(2, 175, 201, 0.12) !important;
}

/* Excluir el input de teléfono del focus porque ya tiene su propio manejo en .iti */
#contact-modal .iti input:focus {
    border: none !important;
    box-shadow: none !important;
}

#contact-modal input::placeholder,
#contact-modal textarea::placeholder {
    color: rgba(0, 0, 0, 0.45) !important;
}

#contact-modal input[type="checkbox"] {
    border-color: #02AFC9 !important;
    accent-color: #02AFC9 !important;
}

/* Optimización del modal para móvil */
@media (max-width: 639px) {
    #contact-modal {
        padding: 0.25rem;
    }

    #contact-modal .bg-white {
        margin: 0.25rem;
        max-height: calc(100vh - 0.5rem);
        border-radius: 1rem;
    }

    /* Mejorar el scroll en móvil */
    #contact-modal .overflow-y-auto {
        -webkit-overflow-scrolling: touch;
    }

    /* Optimizar inputs para móvil */
    #contact-modal input[type="text"],
    #contact-modal input[type="email"],
    #contact-modal input[type="tel"],
    #contact-modal input[type="url"],
    #contact-modal textarea,
    #contact-modal select {
        font-size: 16px !important; /* Previene zoom en iOS */
        padding: 0.875rem !important;
        min-height: 44px; /* Tamaño mínimo para touch */
    }

    /* Optimizar textarea en móvil */
    #contact-modal textarea {
        min-height: 120px;
        padding: 0.875rem !important;
    }

    /* Mejorar checkboxes en móvil */
    #contact-modal input[type="checkbox"],
    #contact-modal input[type="radio"] {
        width: 1.25rem !important;
        height: 1.25rem !important;
        min-width: 1.25rem;
        min-height: 1.25rem;
        margin-top: 0.125rem;
    }

    /* Optimizar botones para touch */
    #contact-modal button {
        min-height: 48px !important; /* Tamaño mínimo recomendado para touch */
        touch-action: manipulation;
        padding: 0.75rem 1rem !important;
        font-size: 0.9375rem !important;
    }

    /* Mejorar labels en móvil */
    #contact-modal label {
        font-size: 0.875rem;
        line-height: 1.25rem;
        margin-bottom: 0.5rem;
    }

    /* Ajustar padding del formulario en móvil */
    #contact-form {
        padding: 1rem !important;
        gap: 1rem !important;
    }

    /* Ajustar header del modal en móvil */
    #contact-modal .sticky {
        padding: 0.75rem 1rem !important;
    }

    /* Ajustar grid de ciudad y estado en móvil */
    #contact-modal .grid {
        gap: 1rem !important;
    }

    /* Ajustar selector de país en móvil */
    #contact-modal .iti__selected-flag {
        min-width: 70px !important;
        max-width: 85px !important;
        padding: 0 6px 0 8px !important;
    }

    #contact-modal .iti--allow-dropdown input {
        padding-left: 85px !important;
    }

    /* Ajustar iconos en móvil */
    #contact-modal svg {
        width: 1.125rem;
        height: 1.125rem;
    }

    /* Mejorar espaciado de checkboxes de preferencia */
    #contact-modal .space-y-2 > div {
        padding: 0.5rem 0;
    }
}

/* Mejorar el modal en pantallas muy pequeñas */
@media (max-width: 375px) {
    #contact-modal .bg-white {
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
</style>

<!-- Modal de Formulario de Contacto -->
<div id="contact-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-2 sm:p-4">
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full max-h-[95vh] sm:max-h-[90vh] overflow-y-auto">
        <!-- Header del Modal -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-4 sm:px-6 py-3 sm:py-4 rounded-t-xl sm:rounded-t-2xl z-40">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white border-2 border-gray-200 rounded-lg sm:rounded-xl flex items-center justify-center shadow-lg">
                        <div class="font-bold text-base sm:text-lg" style="font-family: 'Gotham Medium', 'Montserrat', sans-serif;">
                            <span style="color: #02AFC9;">K</span><span style="color: #6D9F3E;">i</span><span style="color: #F5C234;">b</span><span style="color: #6D9F3E;">i</span>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">Formulario de Contacto</h2>
                        <p class="text-xs sm:text-sm text-slate-600 hidden sm:block">Completa tus datos para contactarte contigo</p>
                    </div>
                </div>
                <button onclick="closeContactModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-1">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Formulario -->
        <form id="contact-form" action="{{ route('kibi.contact.store') }}" method="POST" class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            @csrf

            <!-- Mostrar mensaje de éxito -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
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
                                {{ session('success') }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Mostrar errores de validación -->
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                Por favor corrige los siguientes errores:
                            </h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">
                    Nombre <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nombre" name="nombre" required
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                       placeholder="Ingresa tu nombre"
                       value="{{ old('nombre') }}">
            </div>

            <!-- Apellidos -->
            <div>
                <label for="apellidos" class="block text-sm font-medium text-slate-700 mb-2">
                    Apellidos <span class="text-red-500">*</span>
                </label>
                <input type="text" id="apellidos" name="apellidos" required
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                       placeholder="Ingresa tus apellidos"
                       value="{{ old('apellidos') }}">
            </div>

            <!-- Celular con selector de país -->
            <div>
                <label for="celular" class="block text-sm font-medium text-slate-700 mb-2">
                    Celular <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="tel" id="celular" name="celular" required
                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                           placeholder="Número de celular"
                           value="{{ old('celular') }}">
                </div>
            </div>

            <!-- Correo Institucional -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                    Correo Institucional <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" required
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                       placeholder="tu.correo@institucion.edu"
                       value="{{ old('email') }}">
            </div>

            <!-- Institución Educativa -->
            <div>
                <label for="institucion" class="block text-sm font-medium text-slate-700 mb-2">
                    Institución Educativa <span class="text-red-500">*</span>
                </label>
                <input type="text" id="institucion" name="institucion" required
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                       placeholder="Nombre de tu institución educativa"
                       value="{{ old('institucion') }}">
            </div>

            <!-- Puesto/Cargo -->
            <div>
                <label for="puesto" class="block text-sm font-medium text-slate-700 mb-2">
                    Puesto/Cargo <span class="text-red-500">*</span>
                </label>
                <input type="text" id="puesto" name="puesto" required
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                       placeholder="Tu puesto o cargo actual"
                       value="{{ old('puesto') }}">
            </div>

            <!-- Ciudad y Estado -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label for="ciudad" class="block text-sm font-medium text-slate-700 mb-2">
                        Ciudad <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="ciudad" name="ciudad" required
                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                           placeholder="Tu ciudad"
                           value="{{ old('ciudad') }}">
                </div>
                <div>
                    <label for="estado" class="block text-sm font-medium text-slate-700 mb-2">
                        Estado <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="estado" name="estado" required
                                class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base appearance-none cursor-pointer bg-white pr-10">
                            <option value="">Selecciona tu estado</option>
                            <option value="Aguascalientes" {{ old('estado') == 'Aguascalientes' ? 'selected' : '' }}>Aguascalientes</option>
                            <option value="Baja California" {{ old('estado') == 'Baja California' ? 'selected' : '' }}>Baja California</option>
                            <option value="Baja California Sur" {{ old('estado') == 'Baja California Sur' ? 'selected' : '' }}>Baja California Sur</option>
                            <option value="Campeche" {{ old('estado') == 'Campeche' ? 'selected' : '' }}>Campeche</option>
                            <option value="Chiapas" {{ old('estado') == 'Chiapas' ? 'selected' : '' }}>Chiapas</option>
                            <option value="Chihuahua" {{ old('estado') == 'Chihuahua' ? 'selected' : '' }}>Chihuahua</option>
                            <option value="Ciudad de México" {{ old('estado') == 'Ciudad de México' ? 'selected' : '' }}>Ciudad de México</option>
                            <option value="Coahuila" {{ old('estado') == 'Coahuila' ? 'selected' : '' }}>Coahuila</option>
                            <option value="Colima" {{ old('estado') == 'Colima' ? 'selected' : '' }}>Colima</option>
                            <option value="Durango" {{ old('estado') == 'Durango' ? 'selected' : '' }}>Durango</option>
                            <option value="Estado de México" {{ old('estado') == 'Estado de México' ? 'selected' : '' }}>Estado de México</option>
                            <option value="Guanajuato" {{ old('estado') == 'Guanajuato' ? 'selected' : '' }}>Guanajuato</option>
                            <option value="Guerrero" {{ old('estado') == 'Guerrero' ? 'selected' : '' }}>Guerrero</option>
                            <option value="Hidalgo" {{ old('estado') == 'Hidalgo' ? 'selected' : '' }}>Hidalgo</option>
                            <option value="Jalisco" {{ old('estado') == 'Jalisco' ? 'selected' : '' }}>Jalisco</option>
                            <option value="Michoacán" {{ old('estado') == 'Michoacán' ? 'selected' : '' }}>Michoacán</option>
                            <option value="Morelos" {{ old('estado') == 'Morelos' ? 'selected' : '' }}>Morelos</option>
                            <option value="Nayarit" {{ old('estado') == 'Nayarit' ? 'selected' : '' }}>Nayarit</option>
                            <option value="Nuevo León" {{ old('estado') == 'Nuevo León' ? 'selected' : '' }}>Nuevo León</option>
                            <option value="Oaxaca" {{ old('estado') == 'Oaxaca' ? 'selected' : '' }}>Oaxaca</option>
                            <option value="Puebla" {{ old('estado') == 'Puebla' ? 'selected' : '' }}>Puebla</option>
                            <option value="Querétaro" {{ old('estado') == 'Querétaro' ? 'selected' : '' }}>Querétaro</option>
                            <option value="Quintana Roo" {{ old('estado') == 'Quintana Roo' ? 'selected' : '' }}>Quintana Roo</option>
                            <option value="San Luis Potosí" {{ old('estado') == 'San Luis Potosí' ? 'selected' : '' }}>San Luis Potosí</option>
                            <option value="Sinaloa" {{ old('estado') == 'Sinaloa' ? 'selected' : '' }}>Sinaloa</option>
                            <option value="Sonora" {{ old('estado') == 'Sonora' ? 'selected' : '' }}>Sonora</option>
                            <option value="Tabasco" {{ old('estado') == 'Tabasco' ? 'selected' : '' }}>Tabasco</option>
                            <option value="Tamaulipas" {{ old('estado') == 'Tamaulipas' ? 'selected' : '' }}>Tamaulipas</option>
                            <option value="Tlaxcala" {{ old('estado') == 'Tlaxcala' ? 'selected' : '' }}>Tlaxcala</option>
                            <option value="Veracruz" {{ old('estado') == 'Veracruz' ? 'selected' : '' }}>Veracruz</option>
                            <option value="Yucatán" {{ old('estado') == 'Yucatán' ? 'selected' : '' }}>Yucatán</option>
                            <option value="Zacatecas" {{ old('estado') == 'Zacatecas' ? 'selected' : '' }}>Zacatecas</option>
                        </select>
                        <!-- Ícono de flecha personalizado -->
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-[#02AFC9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sitio Web -->
            <div>
                <label for="sitio_web" class="block text-sm font-medium text-slate-700 mb-2">
                    Sitio Web
                </label>
                <input type="url" id="sitio_web" name="sitio_web"
                       class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base"
                       placeholder="https://tu-sitio-web.com"
                       value="{{ old('sitio_web') }}">
            </div>

            <!-- Tipo de Solicitud -->
            <div>
                <label for="tipo_solicitud" class="block text-sm font-medium text-slate-700 mb-2">
                    Tipo de Solicitud <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <select id="tipo_solicitud" name="tipo_solicitud" required
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base appearance-none cursor-pointer bg-white pr-10">
                        <option value="">Selecciona una opción</option>
                        <option value="demo" {{ old('tipo_solicitud') == 'demo' ? 'selected' : '' }}>Demo</option>
                        <option value="experiencia_vr" {{ old('tipo_solicitud') == 'experiencia_vr' ? 'selected' : '' }}>Experiencia VR</option>
                    </select>
                    <!-- Ícono de flecha personalizado -->
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-[#02AFC9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Preferencia de Contacto -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Preferencia de Contacto <span class="text-red-500">*</span>
                </label>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="pref_whatsapp" name="preferencia_contacto[]" value="whatsapp"
                               class="w-4 h-4 text-kibi-primary border-gray-300 focus:ring-kibi-primary rounded"
                               {{ (is_array(old('preferencia_contacto')) && in_array('whatsapp', old('preferencia_contacto'))) || old('preferencia_contacto') == 'whatsapp' ? 'checked' : '' }}>
                        <label for="pref_whatsapp" class="text-sm text-slate-700 flex items-center space-x-2 cursor-pointer">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            <span>WhatsApp</span>
                        </label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="pref_email" name="preferencia_contacto[]" value="email"
                               class="w-4 h-4 text-kibi-primary border-gray-300 focus:ring-kibi-primary rounded"
                               {{ (is_array(old('preferencia_contacto')) && in_array('email', old('preferencia_contacto'))) || old('preferencia_contacto') == 'email' ? 'checked' : '' }}>
                        <label for="pref_email" class="text-sm text-slate-700 flex items-center space-x-2 cursor-pointer">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>Correo Electrónico</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Mensaje -->
            <div>
                <label for="mensaje" class="block text-sm font-medium text-slate-700 mb-2">
                    Mensaje
                </label>
                <textarea id="mensaje" name="mensaje" rows="4"
                          class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-kibi-primary focus:border-transparent transition-colors text-sm sm:text-base resize-y"
                          placeholder="Escribe tu mensaje aquí (opcional)">{{ old('mensaje') }}</textarea>
            </div>

            <!-- Checkboxes de Términos y Condiciones -->
            <div class="space-y-3 sm:space-y-4 pt-3 sm:pt-4 border-t border-gray-200">
                <div class="flex items-start space-x-2 sm:space-x-3">
                    <input type="checkbox" id="terminos" name="terminos" value="1" required
                           class="mt-1 w-4 h-4 text-kibi-primary border-gray-300 rounded focus:ring-kibi-primary"
                           {{ old('terminos') ? 'checked' : '' }}>
                    <label for="terminos" class="text-xs sm:text-sm text-slate-700">
                        Acepto los <a href="#" class="text-kibi-primary hover:text-kibi-secondary underline">términos y condiciones</a> <span class="text-red-500">*</span>
                    </label>
                </div>

            </div>

            <!-- Botones -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4 sm:pt-6">
                <button type="button" onclick="closeContactModal()"
                        class="w-full sm:flex-1 px-4 sm:px-6 py-3 sm:py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors font-medium text-base sm:text-base min-h-[48px] touch-manipulation">
                    Cancelar
                </button>
                <button type="submit"
                        class="w-full sm:flex-1 px-4 sm:px-6 py-3 sm:py-3 bg-gradient-to-r from-kibi-primary to-kibi-secondary text-white rounded-lg hover:from-kibi-secondary hover:to-kibi-highlight active:opacity-90 transition-all font-medium shadow-lg hover:shadow-xl text-base sm:text-base min-h-[48px] touch-manipulation">
                    Enviar Solicitud
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- intl-tel-input JS - Debe cargarse antes del script del modal -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<!-- JavaScript para el Modal de Contacto -->
<script>
// Variable global para la instancia de intl-tel-input
let itiInstance = null;

// Función para abrir el modal de contacto
function openContactModal() {
    const modal = document.getElementById('contact-modal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Inicializar intl-tel-input si aún no está inicializado
        const phoneInput = document.getElementById('celular');
        if (phoneInput && window.intlTelInput && !itiInstance) {
            itiInstance = window.intlTelInput(phoneInput, {
                initialCountry: 'mx',
                separateDialCode: true,
                preferredCountries: ['mx', 'us', 'es', 'co'],
                utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js'
            });

            // Forzar position absolute en el dropdown cuando se abra
            setTimeout(function() {
                const flagContainer = document.querySelector('#contact-modal .iti__flag-container');
                if (flagContainer) {
                    flagContainer.addEventListener('click', function() {
                        setTimeout(function() {
                            const countryList = document.querySelector('#contact-modal .iti__country-list');
                            if (countryList) {
                                // Forzar position absolute
                                countryList.style.position = 'absolute';
                                // Asegurar que esté dentro del modal
                                const modalContent = modal.querySelector('.bg-white');
                                if (modalContent) {
                                    countryList.style.maxHeight = '200px';
                                    countryList.style.overflowY = 'auto';
                                }
                            }
                        }, 10);
                    });
                }

                // Observer para forzar position absolute cuando el dropdown se active
                const observer = new MutationObserver(function(mutations) {
                    const countryList = document.querySelector('#contact-modal .iti__country-list');
                    if (countryList && countryList.classList.contains('iti__country-list--active')) {
                        if (countryList.style.position === 'fixed') {
                            countryList.style.position = 'absolute';
                        }
                    }
                });

                observer.observe(modal, {
                    childList: true,
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['class', 'style']
                });
            }, 100);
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
            // Remover mensajes anteriores
            const existingMessages = document.querySelectorAll('.alert-message');
            existingMessages.forEach(msg => msg.remove());
        }
        
        // Resetear intl-tel-input si existe y cerrar dropdown
        if (itiInstance) {
            const phoneInput = document.getElementById('celular');
            if (phoneInput) {
                itiInstance.setNumber('');
                // Cerrar el dropdown si está abierto
                if (typeof itiInstance.closeDropdown === 'function') {
                    itiInstance.closeDropdown();
                } else {
                    const countryList = document.querySelector('#contact-modal .iti__country-list');
                    if (countryList) {
                        countryList.classList.remove('iti__country-list--active');
                        countryList.setAttribute('aria-hidden', 'true');
                    }
                }
            }
        }
    }
}

// Función para manejar el envío del formulario
function handleContactFormSubmit(e) {
    e.preventDefault(); // Prevenir el envío normal del formulario

    // Validar que al menos una preferencia de contacto esté seleccionada
    const preferencias = document.querySelectorAll('input[name="preferencia_contacto[]"]:checked');
    if (preferencias.length === 0) {
        Swal.fire({
            title: 'Preferencia requerida',
            text: 'Por favor selecciona al menos una preferencia de contacto (WhatsApp o Correo Electrónico).',
            icon: 'warning',
            confirmButtonColor: '#02AFC9',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        });
        return;
    }

    // Si intl-tel-input está inicializado, validar y obtener el número en formato E.164
    let internationalNumber = document.getElementById('celular').value;
    if (typeof itiInstance !== 'undefined' && itiInstance && itiInstance.getNumber) {
        try {
            if (!itiInstance.isValidNumber()) {
                Swal.fire({
                    title: 'Número inválido',
                    text: 'Por favor ingresa un número de teléfono válido.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl',
                        title: 'text-2xl font-bold text-gray-800',
                        content: 'text-gray-600',
                        confirmButton: 'px-6 py-3 rounded-lg font-semibold'
                    }
                });
                return;
            }
            internationalNumber = itiInstance.getNumber();
        } catch (err) {
            Swal.fire({
                title: 'Número inválido',
                text: err.message || 'Por favor verifica tu número de teléfono.',
                icon: 'error',
                confirmButtonColor: '#EF4444',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    title: 'text-2xl font-bold text-gray-800',
                    content: 'text-gray-600',
                    confirmButton: 'px-6 py-3 rounded-lg font-semibold'
                }
            });
            return;
        }
    }

    const formData = new FormData(e.target);
    // Asegurarnos de enviar el número en formato internacional esperado por el backend
    formData.set('celular', internationalNumber);
    // Asegurar que el token CSRF esté incluido en el FormData
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    formData.set('_token', csrfToken);
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    // Mostrar estado de carga
    submitBtn.innerHTML = `
        <svg class="animate-spin w-5 h-5 mr-2 inline-block" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Enviando...
    `;
    submitBtn.disabled = true;

    fetch(e.target.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        // Si la respuesta no es exitosa, manejar el error
        if (!response.ok) {
            // Si es un error 419 (CSRF token mismatch), recargar la página
            if (response.status === 419) {
                Swal.fire({
                    title: 'Sesión Expirada',
                    text: 'Tu sesión ha expirado. Por favor, recarga la página e intenta de nuevo.',
                    icon: 'warning',
                    confirmButtonColor: '#02AFC9',
                    confirmButtonText: 'Recargar Página',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl',
                        title: 'text-2xl font-bold text-gray-800',
                        content: 'text-gray-600',
                        confirmButton: 'px-6 py-3 rounded-lg font-semibold'
                    }
                }).then(() => {
                    window.location.reload();
                });
                return;
            }
            // Para otros errores, intentar parsear como JSON o devolver error genérico
            return response.json().catch(() => {
                throw new Error(`Error del servidor (${response.status}). Por favor, inténtalo de nuevo.`);
            });
        }
        // Verificar si la respuesta es JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('El servidor devolvió una respuesta no válida. Por favor, inténtalo de nuevo.');
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            // Mostrar SweetAlert de éxito
            Swal.fire({
                title: 'Enviado con Éxito',
                text: data.message || 'Tu mensaje ha sido enviado correctamente. Te contactaremos pronto.',
                icon: 'success',
                confirmButtonColor: '#02AFC9',
                confirmButtonText: 'Perfecto',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl',
                    title: 'text-2xl font-bold text-gray-800',
                    content: 'text-gray-600',
                    confirmButton: 'px-6 py-3 rounded-lg font-semibold'
                }
            }).then(() => {
                // Limpiar el formulario
                e.target.reset();
                
                // Resetear intl-tel-input si existe
                if (itiInstance) {
                    const phoneInput = document.getElementById('celular');
                    if (phoneInput) {
                        itiInstance.setNumber('');
                    }
                }
                
                // Cerrar modal
                closeContactModal();
            });
        } else {
            throw new Error(data.message || 'Error al enviar el formulario');
        }
    })
    .catch(error => {
        console.error('Error al enviar formulario:', error);
        
        // Mostrar SweetAlert de error
        Swal.fire({
            title: 'Error al Enviar',
            text: error.message || 'Hubo un problema al enviar tu mensaje. Por favor, inténtalo de nuevo.',
            icon: 'error',
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Reintentar',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl',
                title: 'text-2xl font-bold text-gray-800',
                content: 'text-gray-600',
                confirmButton: 'px-6 py-3 rounded-lg font-semibold'
            }
        });

        // Restaurar botón
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar intl-tel-input para el modal
    let itiInstanceModal = null;
    const phoneInputModal = document.querySelector('#contact-modal #celular');
    if (window.intlTelInput && phoneInputModal) {
        itiInstanceModal = window.intlTelInput(phoneInputModal, {
            initialCountry: 'mx',
            separateDialCode: true,
            preferredCountries: ['mx', 'us', 'es', 'co'],
            utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js'
        });
    }
    
    const form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', handleContactFormSubmit);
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
            // Cerrar dropdown del selector de país primero
            if (itiInstance && typeof itiInstance.closeDropdown === 'function') {
                itiInstance.closeDropdown();
            } else {
                const countryList = document.querySelector('#contact-modal .iti__country-list');
                if (countryList && countryList.classList.contains('iti__country-list--active')) {
                    countryList.classList.remove('iti__country-list--active');
                    countryList.setAttribute('aria-hidden', 'true');
                } else {
                    closeContactModal();
                }
            }
        }
    });

    // Cerrar el dropdown del selector de país al hacer scroll en el modal
    const modalContent = modal.querySelector('.bg-white');
    if (modalContent) {
        let scrollTimeout;
        modalContent.addEventListener('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function() {
                if (itiInstance) {
                    // Cerrar dropdown
                    if (typeof itiInstance.closeDropdown === 'function') {
                        itiInstance.closeDropdown();
                    } else {
                        const countryList = document.querySelector('#contact-modal .iti__country-list');
                        if (countryList && countryList.classList.contains('iti__country-list--active')) {
                            countryList.classList.remove('iti__country-list--active');
                            countryList.setAttribute('aria-hidden', 'true');
                        }
                    }
                }
            }, 100);
        }, { passive: true });
    }

    // Cerrar dropdown cuando se hace clic fuera del selector
    document.addEventListener('click', function(e) {
        if (itiInstance) {
            const flagContainer = document.querySelector('#contact-modal .iti__flag-container');
            const countryList = document.querySelector('#contact-modal .iti__country-list');
            
            if (countryList && countryList.classList.contains('iti__country-list--active')) {
                // Si el clic no fue en el selector ni en el dropdown, cerrarlo
                if (!flagContainer.contains(e.target) && !countryList.contains(e.target)) {
                    if (typeof itiInstance.closeDropdown === 'function') {
                        itiInstance.closeDropdown();
                    } else {
                        countryList.classList.remove('iti__country-list--active');
                        countryList.setAttribute('aria-hidden', 'true');
                    }
                }
            }
        }
    });

    // Cerrar modal automáticamente después de 3 segundos si hay mensaje de éxito
    @if (session('success'))
        setTimeout(() => {
            closeContactModal();
        }, 3000);
    @endif

    // Inicializar intl-tel-input cuando el script esté disponible
    function initPhoneInput() {
        const phoneInput = document.getElementById('celular');
        if (phoneInput && window.intlTelInput && !itiInstance) {
            itiInstance = window.intlTelInput(phoneInput, {
                initialCountry: 'mx',
                separateDialCode: true,
                preferredCountries: ['mx', 'us', 'es', 'co'],
                utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js'
            });

            // Forzar position absolute en el dropdown cuando se abra
            const flagContainer = document.querySelector('#contact-modal .iti__flag-container');
            if (flagContainer) {
                flagContainer.addEventListener('click', function() {
                    setTimeout(function() {
                        const countryList = document.querySelector('#contact-modal .iti__country-list');
                        if (countryList) {
                            // Forzar position absolute
                            countryList.style.position = 'absolute';
                            // Asegurar que esté dentro del modal
                            const modalContent = modal.querySelector('.bg-white');
                            if (modalContent) {
                                countryList.style.maxHeight = '200px';
                                countryList.style.overflowY = 'auto';
                            }
                        }
                    }, 10);
                });
            }

            // Observer para forzar position absolute cuando el dropdown se active
            const observer = new MutationObserver(function(mutations) {
                const countryList = document.querySelector('#contact-modal .iti__country-list');
                if (countryList && countryList.classList.contains('iti__country-list--active')) {
                    if (countryList.style.position === 'fixed') {
                        countryList.style.position = 'absolute';
                    }
                }
            });

            if (modal) {
                observer.observe(modal, {
                    childList: true,
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['class', 'style']
                });
            }
        }
    }

    // Intentar inicializar cuando el script esté cargado
    if (window.intlTelInput) {
        initPhoneInput();
    } else {
        // Esperar a que el script se cargue
        window.addEventListener('load', function() {
            setTimeout(initPhoneInput, 100);
        });
    }

    // Actualizar el manejo del envío del formulario para incluir el número internacional
    if (form) {
        form.addEventListener('submit', function(e) {
            // Si intl-tel-input está inicializado, obtener el número en formato internacional
            const phoneInput = document.getElementById('celular');
            if (itiInstance && phoneInput && itiInstance.getNumber) {
                try {
                    if (itiInstance.isValidNumber()) {
                        const internationalNumber = itiInstance.getNumber();
                        // Actualizar el valor del campo con el número internacional
                        phoneInput.value = internationalNumber;
                    } else {
                        e.preventDefault();
                        showErrorMessage('Por favor ingresa un número de teléfono válido.');
                        return false;
                    }
                } catch (err) {
                    e.preventDefault();
                    showErrorMessage('Por favor verifica tu número de teléfono.');
                    return false;
                }
            }
        });
    }
});
</script>

<!-- intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
