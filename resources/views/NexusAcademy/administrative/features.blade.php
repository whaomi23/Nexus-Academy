<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Características Administrativas - Nexus Academy</title>
    <meta name="description" content="Nexus Academy centraliza la operación escolar en un solo ecosistema digital. Es fácil de usar, segura y adaptable.">
    
    <!-- Favicon -->

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
    <style>
        /* Ajustes para que intl-tel-input combine con el diseño */
        .iti { width: 100%; }
        .iti__flag { box-shadow: none; }
        .iti--allow-dropdown input { padding-left: 58px; }
        /* Asegurar que el campo teléfono se vea consistente */
        .tel-input-custom { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nexus_academy': {
                            'primary': '#7C3AED',
                            'secondary': '#FACC15',
                            'accent': '#7C3AED',
                            'highlight': '#FACC15'
                        }
                    }
                }
            }
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: 'Piala';
            src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-Regular.woff2') format('woff2'),
                 url('/nexus-academy-fonts/Piala/Web-TT/Piala-Regular.woff') format('woff'),
                 url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-Regular.otf') format('opentype'),
                 url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Regular.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Piala';
            src: url('/nexus-academy-fonts/Piala/Web-PS/Piala-Italic.woff2') format('woff2'),
                 url('/nexus-academy-fonts/Piala/Web-TT/Piala-Italic.woff') format('woff'),
                 url('/nexus-academy-fonts/Piala/OpenType-PS/Piala-Italic.otf') format('opentype'),
                 url('/nexus-academy-fonts/Piala/OpenType-TT/Piala-Italic.woff') format('truetype');
            font-weight: 400;
            font-style: italic;
            font-display: swap;
        }

        @font-face {
            font-family: 'Gotham Medium';
            src: url('/nexus-academy-fonts/Gotham Medium/Gotham Medium.otf') format('opentype');
            font-weight: 500;
            font-style: normal;
            font-display: swap;
        }

        body {
            font-family: 'Piala', 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Piala', 'Poppins', sans-serif;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        html {
            scroll-behavior: smooth;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        .float-animation {
            animation: float 4s ease-in-out infinite;
        }

        .float-reverse {
            animation: floatReverse 5s ease-in-out infinite;
        }

        /* Animaciones de scroll */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in {
            opacity: 0;
            transition: opacity 0.8s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scale-in.visible {
            opacity: 1;
            transform: scale(1);
        }

        /* Delay para animaciones escalonadas */
        .delay-100 {
            transition-delay: 0.1s;
        }

        .delay-200 {
            transition-delay: 0.2s;
        }

        .delay-300 {
            transition-delay: 0.3s;
        }

        .delay-400 {
            transition-delay: 0.4s;
        }

        .delay-500 {
            transition-delay: 0.5s;
        }

        .delay-600 {
            transition-delay: 0.6s;
        }

        /* Animación de desplazamiento infinito para logos */
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .logo-scroll-container {
            overflow: hidden;
            position: relative;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        @media (min-width: 768px) {
            .logo-scroll-container {
                max-width: 1200px;
            }
        }

        .logo-scroll-wrapper {
            display: flex;
            gap: 4rem;
            width: max-content;
            animation: scroll 25s linear infinite;
        }

        .logo-scroll-wrapper:hover {
            animation-play-state: paused;
        }

        .logo-item {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: fit-content;
        }

        .logo-icon-wrapper {
            width: 5rem;
            height: 5rem;
            min-width: 5rem;
            min-height: 5rem;
            border-radius: 50%;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            padding: 0.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .logo-item img {
            max-width: 3.5rem;
            max-height: 3.5rem;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        @media (min-width: 768px) {
            .logo-icon-wrapper {
                width: 7rem;
                height: 7rem;
                min-width: 7rem;
                min-height: 7rem;
                padding: 0.75rem;
            }

            .logo-item img {
                max-width: 5rem;
                max-height: 5rem;
            }
        }
    </style>
</head>
<body class="bg-yellow-400 min-h-screen overflow-x-hidden">
    <!-- Header -->
    @include('NexusAcademy.home.components.modern-header')

    <!-- Hero Section con fondo amarillo -->
    <section class="hero-section relative pt-24 pb-16 px-4 sm:px-6 lg:px-8 overflow-x-hidden bg-yellow-400">
        <div class="max-w-7xl mx-auto">
            <!-- Contenido principal con elementos superpuestos -->
            <div class="relative flex items-center justify-center min-h-[500px] md:min-h-[600px]">
                <!-- Libros a la izquierda -->
                <div class="hero-icon-float absolute left-[-2%] md:left-[2%] lg:left-[8%] top-[30%] md:top-[28%] lg:top-[25%] transform -translate-y-1/2 z-0 w-56 h-56 md:w-72 md:h-72 lg:w-96 lg:h-96 pointer-events-none float-animation">
                    <img src="/nexus-academy-images/libros2.png" alt="Libros con sombrero de graduación" class="w-full h-full object-contain drop-shadow-2xl">
                </div>
                
                <!-- Texto principal centrado -->
                <div class="relative z-10 text-center max-w-6xl mx-auto px-8 md:px-12 fade-in-up">
                    <h1 class="text-6xl md:text-7xl lg:text-8xl xl:text-9xl font-bold uppercase leading-tight mb-[-1rem] md:mb-[-1.5rem]" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.08em;">
                        <span class="text-white block">¡TODO EN UN</span>
                        <span class="text-white block opacity-70">SOLO LUGAR!</span>
                    </h1>
                </div>
                
                <!-- Estrellas a la derecha -->
                <div class="hero-icon-float absolute right-[-12%] md:right-[-8%] lg:right-[-5%] xl:right-[-3%] top-[5%] md:top-[3%] lg:-top-[20%] transform z-0 w-64 h-64 md:w-80 md:h-80 lg:w-[28rem] lg:h-[28rem] pointer-events-none float-reverse">
                    <img src="/nexus-academy-images/estrellas.png" alt="Estrellas" class="w-full h-full object-contain drop-shadow-2xl">
                </div>
            </div>
            
            <!-- Texto secundario debajo del principal -->
            <div class="relative z-10 text-center -mt-4 md:-mt-6 max-w-6xl mx-auto fade-in-up delay-200">
                <p class="text-xl md:text-2xl lg:text-3xl xl:text-4xl font-bold text-white uppercase leading-relaxed" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.12em;">
                    LA PLATAFORMA QUE MODERNIZA<br>
                    LA GESTIÓN ESCOLAR Y<br>
                    TRANSFORMA EL APRENDIZAJE
                </p>
            </div>
        </div>
    </section>

    <!-- Sección de Plataforma Nexus Academy -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-yellow-400 overflow-x-hidden">
        <div class="max-w-7xl mx-auto">
            <!-- Logos de integración con desplazamiento infinito -->
            <div class="logo-scroll-container mb-16 fade-in-up delay-400">
                <div class="logo-scroll-wrapper">
                    <!-- Primera copia -->
                    <div class="logo-item">
                        <div class="logo-icon-wrapper">
                            <img src="/apps/meta.png" alt="Meta">
                        </div>
                        <span class="text-white font-semibold text-2xl md:text-3xl lg:text-4xl whitespace-nowrap" style="font-family: 'Gotham Medium', sans-serif;">Meta Quest 3</span>
                    </div>
                    <div class="logo-item">
                        <div class="logo-icon-wrapper">
                            <img src="/apps/zoom.png" alt="Zoom">
                        </div>
                        <span class="text-white font-semibold text-2xl md:text-3xl lg:text-4xl whitespace-nowrap" style="font-family: 'Gotham Medium', sans-serif;">Zoom</span>
                    </div>
                    <div class="logo-item">
                        <div class="logo-icon-wrapper">
                            <img src="/apps/drive.png" alt="Google Drive">
                        </div>
                        <span class="text-white font-semibold text-2xl md:text-3xl lg:text-4xl whitespace-nowrap" style="font-family: 'Gotham Medium', sans-serif;">Google Drive</span>
                    </div>
                    <!-- Segunda copia (para efecto infinito) -->
                    <div class="logo-item">
                        <div class="logo-icon-wrapper">
                            <img src="/apps/meta.png" alt="Meta">
                        </div>
                        <span class="text-white font-semibold text-2xl md:text-3xl lg:text-4xl whitespace-nowrap" style="font-family: 'Gotham Medium', sans-serif;">Meta Quest 3</span>
                    </div>
                    <div class="logo-item">
                        <div class="logo-icon-wrapper">
                            <img src="/apps/zoom.png" alt="Zoom">
                        </div>
                        <span class="text-white font-semibold text-2xl md:text-3xl lg:text-4xl whitespace-nowrap" style="font-family: 'Gotham Medium', sans-serif;">Zoom</span>
                    </div>
                    <div class="logo-item">
                        <div class="logo-icon-wrapper">
                            <img src="/apps/drive.png" alt="Google Drive">
                        </div>
                        <span class="text-white font-semibold text-2xl md:text-3xl lg:text-4xl whitespace-nowrap" style="font-family: 'Gotham Medium', sans-serif;">Google Drive</span>
                    </div>
                </div>
            </div>

            <!-- Contenido principal con monitor y texto -->
            <div class="grid md:grid-cols-2 gap-12 items-center mt-12 md:mt-16 lg:mt-20">
                <!-- Monitor con Nexus Academy Logo -->
                <div class="relative fade-in-up delay-600">
                    <div class="relative">
                        <!-- Monitor con imagen compunexus_academy.png -->
                        <div class="relative w-full max-w-xl md:max-w-2xl lg:max-w-3xl mx-auto">
                            <!-- Estrellas detrás del monitor (parcialmente ocultas en la esquina superior izquierda) -->
                            <div class="absolute -top-8 md:-top-10 lg:-top-12 -left-8 md:-left-12 lg:-left-16 w-48 h-48 md:w-56 md:h-56 lg:w-64 lg:h-64 z-0 float-animation">
                                <img src="/nexus-academy-images/estrella.png" alt="Estrellas" class="w-full h-full object-contain">
                            </div>
                            
                            <!-- Monitor con imagen (delante de las estrellas) -->
                            <div class="relative z-10">
                                <img src="/nexus-academy-images/compunexus_academy.png" alt="Monitor Nexus Academy" class="w-full h-full object-contain drop-shadow-2xl">
                            </div>
                            
                            <!-- Lápiz debajo del monitor (parcialmente oculto por el stand) -->
                            <div class="absolute bottom-8 md:bottom-12 lg:bottom-16 right-[-40px] md:right-[-50px] lg:right-[-60px] w-36 h-36 md:w-44 md:h-44 lg:w-52 lg:h-52 z-5 float-reverse" style="transform: rotate(-25deg);">
                                <img src="/nexus-academy-images/lapiz2.png" alt="Lápiz" class="w-full h-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Texto descriptivo -->
                <div class="space-y-6 fade-in-up delay-600">
                    <div class="text-white">
                        <p class="text-lg md:text-xl leading-relaxed mb-4 text-justify" style="font-family: 'Gotham Medium', sans-serif;">
                            <strong>Nexus Academy</strong> centraliza la operación escolar en un solo ecosistema digital. Es fácil de usar, segura y adaptable, con planes escalables que se adaptan al tamaño de tu institución.
                        </p>
                        <p class="text-lg md:text-xl leading-relaxed text-justify" style="font-family: 'Gotham Medium', sans-serif;">
                            Permite automatizar procesos administrativos, mejorar la comunicación con la comunidad educativa y gamificar el aprendizaje para hacerlo más dinámico y atractivo. Todo esto con soporte.
                        </p>
                        <p class="text-lg md:text-xl leading-relaxed mt-4 text-justify" style="font-family: 'Gotham Medium', sans-serif;">
                            Ecosistema digital. Es fácil de usar, segura y adaptable, con planes escalables que se adaptan al tamaño de tu institución.
                        </p>
                        <p class="text-lg md:text-xl leading-relaxed mt-4 text-justify" style="font-family: 'Gotham Medium', sans-serif;">
                            Permite automatizar procesos administrativos, mejorar la comunicación con la comunidad educativa y gamificar el aprendizaje para hacerlo más dinámico y atractivo. Todo esto con soporte.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Formulario de Demo -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-yellow-400 overflow-x-hidden">
        <div class="max-w-4xl mx-auto">
            <!-- Título -->
            <div class="text-center mb-12 fade-in-up">
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold uppercase text-white opacity-90" style="font-family: 'Piala', sans-serif; font-style: italic; letter-spacing: 0.07em;">
                    ¡SOLICITA TU DEMO GRATUITA!
                </h2>
            </div>

            <!-- Formulario -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden fade-in-up delay-200">
                <!-- Header del formulario -->
                <div class="px-6 py-4" style="background-color: #7C3AED;">
                    <div class="text-center">
                        <span class="w-16 h-16 mx-auto rounded-2xl bg-white text-[#7C3AED] flex items-center justify-center text-3xl font-black shadow-xl">N</span>
                    </div>
                </div>

                <!-- Formulario -->
                <form action="{{ route('nexus_academy.contact.store') }}" method="POST" class="p-6 md:p-8">
                    @csrf

                    <!-- Mostrar mensaje de éxito -->
                    @if (session('success'))
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <p class="text-green-800 text-sm">{{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Mostrar errores -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <ul class="list-disc pl-5 text-red-800 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Campos en dos columnas -->
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <!-- Columna Izquierda -->
                        <div class="space-y-6">
                            <!-- Nombre completo -->
                            <div>
                                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre completo
                                </label>
                                <input type="text" id="nombre" name="nombre" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Tu nombre completo"
                                       value="{{ old('nombre') }}">
                            </div>

                            <!-- Correo institucional -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Correo institucional
                                </label>
                                <input type="email" id="email" name="email" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Correo"
                                       value="{{ old('email') }}">
                            </div>

                            <!-- Puesto/Cargo -->
                            <div>
                                <label for="puesto" class="block text-sm font-medium text-gray-700 mb-2">
                                    Puesto/Cargo
                                </label>
                                <input type="text" id="puesto" name="puesto" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Correo"
                                       value="{{ old('puesto') }}">
                            </div>

                            <!-- Ciudad -->
                            <div>
                                <label for="ciudad" class="block text-sm font-medium text-gray-700 mb-2">
                                    Ciudad
                                </label>
                                <input type="text" id="ciudad" name="ciudad" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Correo"
                                       value="{{ old('ciudad') }}">
                            </div>
                        </div>

                        <!-- Columna Derecha -->
                        <div class="space-y-6">
                            <!-- Celular -->
                            <div>
                                <label for="celular" class="block text-sm font-medium text-gray-700 mb-2">
                                    Celular
                                </label>
                                <input type="tel" id="celular" name="celular" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="+1 (555) 123-4557"
                                       value="{{ old('celular') }}">
                            </div>

                            <!-- Colegio/Institución -->
                            <div>
                                <label for="institucion" class="block text-sm font-medium text-gray-700 mb-2">
                                    Colegio/Institución
                                </label>
                                <input type="text" id="institucion" name="institucion" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Nombre de colegio"
                                       value="{{ old('institucion') }}">
                            </div>

                            <!-- Sitio web (Opcional) -->
                            <div>
                                <label for="sitio_web" class="block text-sm font-medium text-gray-700 mb-2">
                                    Sitio web (Opcional)
                                </label>
                                <input type="url" id="sitio_web" name="sitio_web"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Nombre de colegio"
                                       value="{{ old('sitio_web') }}">
                            </div>

                            <!-- Estado -->
                            <div>
                                <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">
                                    Estado
                                </label>
                                <input type="text" id="estado" name="estado" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
                                       placeholder="Nombre de colegio"
                                       value="{{ old('estado') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Checkboxes -->
                    <div class="space-y-4 mb-6">
                        <div class="flex items-start space-x-3">
                            <input type="checkbox" id="terminos" name="terminos" value="1" required
                                   class="mt-1 w-5 h-5 text-cyan-600 border-gray-300 rounded focus:ring-cyan-500"
                                   {{ old('terminos') ? 'checked' : '' }}>
                            <label for="terminos" class="text-sm text-gray-700">
                                Acepto términos y condiciones, Política de privacidad y la Política de cookies.
                            </label>
                        </div>

                        <div class="flex items-start space-x-3">
                            <input type="checkbox" id="whatsapp" name="whatsapp" value="1"
                                   class="mt-1 w-5 h-5 text-cyan-600 border-gray-300 rounded focus:ring-cyan-500"
                                   {{ old('whatsapp') ? 'checked' : '' }}>
                            <label for="whatsapp" class="text-sm text-gray-700">
                                Me gustaría que me contacten via whatsapp
                            </label>
                        </div>

                        <div class="flex items-start space-x-3">
                            <input type="checkbox" id="email_contact" name="email_contact" value="1"
                                   class="mt-1 w-5 h-5 text-cyan-600 border-gray-300 rounded focus:ring-cyan-500"
                                   {{ old('email_contact') ? 'checked' : '' }}>
                            <label for="email_contact" class="text-sm text-gray-700">
                                Me gustaría que me contacten via email
                            </label>
                        </div>
                    </div>

                    <!-- Botón de envío -->
                    <div class="text-center">
                        <button type="submit"
                                class="text-white font-bold py-4 px-12 rounded-lg text-lg uppercase transition-all duration-300 transform hover:scale-105 shadow-lg hover:opacity-90 flex items-center justify-center gap-2 mx-auto"
                                style="font-family: 'Piala', sans-serif; font-style: italic; background-color: #7C3AED; letter-spacing: 0.12em;">
                            QUIERO UNA DEMO
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Modal de Formulario de Contacto -->
    @include('NexusAcademy.home.components.contact-form-modal')

    <!-- Footer -->
    @include('NexusAcademy.home.components.modern-footer')
    @include('NexusAcademy.home.components.styles.scripts')


    <!-- Scripts -->
    <!-- intl-tel-input JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
    <script>
        // Inicializar intl-tel-input
        let itiInstance = null;
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('celular');
            if (window.intlTelInput && phoneInput) {
                itiInstance = window.intlTelInput(phoneInput, {
                    initialCountry: 'mx',
                    separateDialCode: true,
                    preferredCountries: ['mx', 'us', 'es', 'co'],
                    utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js'
                });
            }
        });

        // Smooth scroll para enlaces internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Intersection Observer para animaciones al hacer scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                } else {
                    // Remover la clase visible al salir del viewport para re-animación al hacer scroll hacia arriba
                    // Solo si no es un elemento del hero section
                    if (!entry.target.closest('.hero-section')) {
                        entry.target.classList.remove('visible');
                    }
                }
            });
        }, observerOptions);

        // Observar todos los elementos con clases de animación
        const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in, .fade-in-left, .fade-in-right, .scale-in');
        animatedElements.forEach(el => {
            observer.observe(el);
        });

        // Animar elementos del hero inmediatamente al cargar y mantenerlos siempre visibles
        window.addEventListener('load', () => {
            const heroElements = document.querySelectorAll('.hero-section .fade-in-up, .hero-section .fade-in');
            heroElements.forEach(el => {
                setTimeout(() => {
                    el.classList.add('visible');
                }, 100);
            });
        });

        // Lluvia de Emojis
        document.addEventListener('DOMContentLoaded', function() {
            const emojis = ['😊', '😊', '🙂', '🎓', '📚', '✏️', '🎓', '📝', '🌟', '💡', '🎯', '📖', '🎨', '🎵', '🧮', '📊', '💼', '🔧', '⚙️'];
            const container = document.createElement('div');
            container.id = 'emoji-rain-container';
            container.className = 'fixed inset-0 pointer-events-none z-10 overflow-hidden';
            document.body.appendChild(container);

            function createEmoji() {
                const emoji = document.createElement('div');
                emoji.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                emoji.style.position = 'absolute';
                emoji.style.left = Math.random() * window.innerWidth + 'px';
                emoji.style.top = '-50px';
                emoji.style.fontSize = (Math.random() * 20 + 15) + 'px';
                emoji.style.opacity = Math.random() * 0.8 + 0.2;
                emoji.style.zIndex = '1000';
                emoji.style.pointerEvents = 'none';
                emoji.style.userSelect = 'none';

                // Animación de caída
                const fallDuration = Math.random() * 3 + 2;
                emoji.style.animation = `emojiFall ${fallDuration}s linear forwards`;

                container.appendChild(emoji);

                // Remover emoji después de la animación
                setTimeout(() => {
                    if (emoji.parentNode) {
                        emoji.parentNode.removeChild(emoji);
                    }
                }, fallDuration * 1000 + 100);
            }

            // CSS para la animación de caída
            const style = document.createElement('style');
            style.textContent = `
                @keyframes emojiFall {
                    to {
                        transform: translateY(${window.innerHeight + 100}px) rotate(360deg);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);

            // Función para iniciar la lluvia continuamente
            function startEmojiRain() {
                createEmoji();
                setTimeout(startEmojiRain, Math.random() * 1000 + 500);
            }

            // Iniciar lluvia después de 2 segundos
            setTimeout(startEmojiRain, 2000);
        });
    </script>
</body>
</html>

