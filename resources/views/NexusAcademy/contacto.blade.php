<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Contacto Nexus Academy - Solución de Inteligencia de Negocios</title>
    <meta name="description" content="Contacta con el equipo de Nexus Academy para conocer cómo podemos transformar tus datos en decisiones inteligentes.">

    <!-- Favicon -->



    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                            'accent': '#5B21B6',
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
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
        .iti { width: 100%; }
        .iti__flag { box-shadow: none; }
        .iti--allow-dropdown input { padding-left: 58px; }
        #contact-form input:not([type="checkbox"]),
        #contact-form select,
        #contact-form textarea {
            border-color: #e2e8f0;
            color: #0f172a;
        }
        #contact-form input:focus,
        #contact-form select:focus,
        #contact-form textarea:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.12);
            outline: none;
        }
        #contact-form input[type="checkbox"] { accent-color: #7c3aed; }
        @media (max-width: 639px) {
            #contact-form input:not([type="checkbox"]),
            #contact-form select,
            #contact-form textarea {
                font-size: 16px;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#f7f7fb] text-slate-900">
    <!-- Header -->
    <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/90 shadow-sm backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-3.5">
                <a href="{{ route('nexus_academy.home') }}" class="inline-flex items-center gap-3" aria-label="Ir a Nexus Academy">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-indigo-700 text-lg font-extrabold text-white shadow-md">N</span>
                    <span class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">
                        Nexus Academy
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">Inteligencia educativa</span>
                    </span>
                </a>
                <a href="{{ route('nexus_academy.home') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7M8 12h13"></path>
                    </svg>
                    <span class="hidden sm:inline">Volver al inicio</span>
                    <span class="sm:hidden">Inicio</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-6 px-4 py-6 sm:px-6 sm:py-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-8 lg:px-8">
        <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#17112f] via-[#342064] to-[#5b21b6] p-7 text-white shadow-xl shadow-violet-950/10 sm:p-9 lg:sticky lg:top-28">
            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-violet-300/10 blur-2xl" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-cyan-300/10 blur-2xl" aria-hidden="true"></div>
            <div class="relative">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-violet-100">
                    <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                    Hablemos de tu institución
                </span>
                <h1 class="mt-7 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                    Mejores decisiones empiezan con una conversación.
                </h1>
                <p class="mt-4 max-w-xl text-sm leading-7 text-violet-100 sm:text-base">
                    Cuéntanos qué necesita tu equipo. Te mostraremos cómo Nexus Academy puede convertir tus datos en acciones claras para tu comunidad educativa.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-amber-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <div><p class="text-sm font-semibold">Asesoría personalizada</p><p class="mt-1 text-xs leading-5 text-violet-200">Una conversación enfocada en tus objetivos y retos.</p></div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-amber-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h7a3 3 0 003-3V9a3 3 0 00-3-3H5a3 3 0 00-3 3v6a3 3 0 003 3z"></path></svg>
                        </span>
                        <div><p class="text-sm font-semibold">Demo a tu medida</p><p class="mt-1 text-xs leading-5 text-violet-200">Conoce las herramientas que mejor se adaptan a tu institución.</p></div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-amber-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        <div><p class="text-sm font-semibold">Respuesta en menos de 24 horas</p><p class="mt-1 text-xs leading-5 text-violet-200">Nuestro equipo te contactará para dar seguimiento.</p></div>
                    </div>
                </div>
                <div class="mt-9 border-t border-white/15 pt-5 text-xs leading-5 text-violet-200">
                    Tus datos se utilizarán únicamente para responder a esta solicitud.
                </div>
            </div>
        </section>

        <section class="rounded-[2rem] border border-slate-200/80 bg-white p-5 shadow-xl shadow-slate-900/5 sm:p-8">
            <div class="mb-7">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-700">Solicitud de contacto</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Cuéntanos un poco más</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Completa los pasos y nos pondremos en contacto contigo.</p>
            </div>
            <form id="contact-form" data-step-form method="POST" action="{{ route('nexus_academy.contact.store') }}" class="space-y-6">
                @csrf

                <div data-wizard-step="Datos de contacto" class="space-y-5">
                <!-- Información Personal -->
                <div class="grid grid-cols-1 gap-4 sm:gap-5 xl:grid-cols-2">
                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nombre *
                        </label>
                        <input type="text" id="nombre" name="nombre" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="Tu nombre completo">
                    </div>

                    <div>
                        <label for="apellidos" class="block text-sm font-semibold text-gray-700 mb-2">
                            Apellidos *
                        </label>
                        <input type="text" id="apellidos" name="apellidos" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="Tus apellidos">
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="grid grid-cols-1 gap-4 sm:gap-5 xl:grid-cols-2">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email *
                        </label>
                        <input type="email" id="email" name="email" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="tu@email.com">
                    </div>

                    <div>
                        <label for="celular" class="block text-sm font-semibold text-gray-700 mb-2">
                            Teléfono *
                        </label>
                        <input type="tel" id="celular" name="celular" required aria-required="true"
                               class="tel-input-custom w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="Teléfono">
                    </div>
                </div>
                </div>

                <!-- Información Institucional -->
                <div data-wizard-step="Tu institución" class="space-y-5">
                <div class="grid grid-cols-1 gap-4 sm:gap-5 xl:grid-cols-2">
                    <div>
                        <label for="institucion" class="block text-sm font-semibold text-gray-700 mb-2">
                            Institución *
                        </label>
                        <input type="text" id="institucion" name="institucion" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="Nombre de tu institución">
                    </div>

                    <div>
                        <label for="puesto" class="block text-sm font-semibold text-gray-700 mb-2">
                            Puesto *
                        </label>
                        <input type="text" id="puesto" name="puesto" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="Tu puesto o cargo">
                    </div>
                </div>

                <!-- Ubicación -->
                <div class="grid grid-cols-1 gap-4 sm:gap-5 xl:grid-cols-3">
                    <div>
                        <label for="ciudad" class="block text-sm font-semibold text-gray-700 mb-2">
                            Ciudad *
                        </label>
                        <input type="text" id="ciudad" name="ciudad" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="Tu ciudad">
                    </div>

                    <div>
                        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
                            Estado *
                        </label>
                        <select id="estado" name="estado" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-violet-600">
                            <option value="">Selecciona tu estado</option>
                            <option value="CDMX">Ciudad de México</option>
                            <option value="Jalisco">Jalisco</option>
                            <option value="Nuevo León">Nuevo León</option>
                            <option value="Puebla">Puebla</option>
                            <option value="Veracruz">Veracruz</option>
                            <option value="Guanajuato">Guanajuato</option>
                            <option value="Yucatán">Yucatán</option>
                            <option value="Quintana Roo">Quintana Roo</option>
                            <option value="Chihuahua">Chihuahua</option>
                            <option value="Sonora">Sonora</option>
                            <option value="Coahuila">Coahuila</option>
                            <option value="Tamaulipas">Tamaulipas</option>
                            <option value="Michoacán">Michoacán</option>
                            <option value="Oaxaca">Oaxaca</option>
                            <option value="Chiapas">Chiapas</option>
                            <option value="Tabasco">Tabasco</option>
                            <option value="Campeche">Campeche</option>
                            <option value="Durango">Durango</option>
                            <option value="Sinaloa">Sinaloa</option>
                            <option value="Zacatecas">Zacatecas</option>
                            <option value="San Luis Potosí">San Luis Potosí</option>
                            <option value="Aguascalientes">Aguascalientes</option>
                            <option value="Querétaro">Querétaro</option>
                            <option value="Hidalgo">Hidalgo</option>
                            <option value="Tlaxcala">Tlaxcala</option>
                            <option value="Morelos">Morelos</option>
                            <option value="Guerrero">Guerrero</option>
                            <option value="Colima">Colima</option>
                            <option value="Nayarit">Nayarit</option>
                            <option value="Baja California">Baja California</option>
                            <option value="Baja California Sur">Baja California Sur</option>
                        </select>
                    </div>

                    <div>
                        <label for="sitio_web" class="block text-sm font-semibold text-gray-700 mb-2">
                            Sitio Web
                        </label>
                        <input type="url" id="sitio_web" name="sitio_web"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                               placeholder="https://tu-institucion.com">
                    </div>
                </div>
                </div>

                <!-- Preferencias de Contacto -->
                <div data-wizard-step="Tu solicitud" class="space-y-5">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="mb-4 text-sm font-semibold text-slate-900">¿Cómo prefieres que te contactemos?</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" name="whatsapp" value="1"
                                   class="h-4 w-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600">
                            <span class="text-sm font-medium text-slate-700">WhatsApp</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" name="email_contact" value="1"
                                   class="h-4 w-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600">
                            <span class="text-sm font-medium text-slate-700">Email</span>
                        </label>
                    </div>
                </div>

                <!-- Tipo de Solicitud -->
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <label for="tipo_solicitud" class="mb-3 block text-sm font-semibold text-slate-900">¿Qué te interesa explorar?</label>
                    <div>
                        <select id="tipo_solicitud" name="tipo_solicitud" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-violet-600">
                            <option value="">Selecciona una opción</option>
                            <option value="experiencia_vr">Experiencia VR</option>
                            <option value="demo">Demo</option>
                        </select>
                    </div>
                </div>

                <!-- Mensaje -->
                <div>
                    <label for="mensaje" class="mb-2 block text-sm font-semibold text-slate-800">
                        Cuéntanos sobre tu proyecto <span class="font-normal text-slate-500">(opcional)</span>
                    </label>
                    <textarea id="mensaje" name="mensaje" rows="4"
                              class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-600"
                              placeholder="Cuéntanos sobre tu proyecto o necesidades específicas..."></textarea>
                </div>

                <!-- Términos y Condiciones -->
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox" name="terminos" value="1" required
                               class="mt-1 h-4 w-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600">
                        <span class="text-sm leading-6 text-slate-600">
                            Acepto los términos y condiciones y la política de privacidad *
                        </span>
                    </label>
                </div>

                <!-- Botón de Envío -->
                <div class="text-center">
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-violet-700 px-6 py-3.5 font-semibold text-white shadow-lg shadow-violet-700/20 transition hover:bg-violet-800 hover:shadow-xl sm:w-auto sm:min-w-52">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Enviar Solicitud
                    </button>
                </div>
                </div>
            </form>
        </section>

        <!-- Información Adicional -->
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Respuesta rápida</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Te responderemos en menos de 24 horas.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Primera consulta sin costo</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Conoce la plataforma sin compromiso.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Demo personalizada</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Una demostración centrada en tus necesidades.</p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-6 border-t border-slate-200 bg-white/70 py-6 text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs">&copy; {{ date('Y') }} Nexus Academy. Todos los derechos reservados.</p>
        </div>
    </footer>

    @if(auth('nexus_academy')->check() && in_array(auth('nexus_academy')->user()->rol, ['marketing', 'administrador'], true))
    <!-- Panel de Contactos para el equipo -->
    <div class="fixed bottom-6 right-6 z-50">
        <button onclick="goToContactsPanel()" aria-label="Abrir panel de contactos"
                class="group relative rounded-full bg-violet-700 p-3.5 text-white shadow-xl shadow-violet-900/20 transition hover:scale-105 hover:bg-violet-800">
            <!-- Icono principal -->
            <svg class="w-6 h-6 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>

            <!-- Tooltip -->
            <div class="absolute bottom-full right-0 mb-2 px-3 py-2 bg-gray-900 text-white text-sm rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap">
                Panel de Contactos
                <div class="absolute top-full right-4 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
            </div>

            <!-- Efecto de pulso -->
            <div class="absolute inset-0 rounded-full bg-violet-500 animate-ping opacity-20"></div>
        </button>
    </div>
    @endif

    <!-- Scripts -->
    <!-- intl-tel-input JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
    <script src="{{ asset('js/nexus-academy/form-wizard.js') }}"></script>

    <script>
        // Inicializar intl-tel-input y manejar su integración con el formulario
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

                // Ajustes visuales: mover el padding-left si separateDialCode está activo
                if (itiInstance.isValidNumber && itiInstance.getSelectedCountryData) {
                    phoneInput.classList.add('iti--allow-dropdown');
                }
            }
        });
        // Función para ir al panel de contactos
        function goToContactsPanel() {
            Swal.fire({
                title: 'Acceder al Panel',
                text: '¿Deseas acceder al panel de gestión de contactos?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7C3AED',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ir al Panel',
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
                    // Mostrar loading
                    Swal.fire({
                        title: 'Redirigiendo...',
                        text: 'Accediendo al panel de contactos',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        background: '#ffffff',
                        customClass: {
                            popup: 'rounded-2xl shadow-2xl'
                        },
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Redirigir después de 1 segundo
                    setTimeout(() => {
                        window.location.href = '{{ route("nexus_academy.contacts.index") }}';
                    }, 1000);
                }
            });
        }

        // Función para el formulario de contacto
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();

            // Si intl-tel-input está inicializado, validar y obtener el número en formato E.164
            let internationalNumber = document.getElementById('celular').value;
            if (typeof itiInstance !== 'undefined' && itiInstance && itiInstance.getNumber) {
                try {
                    if (!itiInstance.isValidNumber()) {
                        throw new Error('Por favor ingresa un número de teléfono válido.');
                    }
                    internationalNumber = itiInstance.getNumber();
                } catch (err) {
                    Swal.fire({
                        title: 'Número inválido',
                        text: err.message || 'Por favor verifica tu número de teléfono.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                    return;
                }
            }

            const formData = new FormData(this);
            // Asegurarnos de enviar el número en formato internacional esperado por el backend
            formData.set('celular', internationalNumber);
            // Asegurar que el token CSRF esté incluido en el FormData
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            formData.set('_token', csrfToken);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            // Mostrar estado de carga
            submitBtn.innerHTML = `
                <svg class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Enviando...
            `;
            submitBtn.disabled = true;

            fetch(this.action, {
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
                            confirmButtonColor: '#7C3AED',
                            confirmButtonText: 'Recargar Página'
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
                if (data.success) {
                    // Mostrar SweetAlert de éxito
                    Swal.fire({
                        title: 'Enviado con Éxito',
                        text: 'Tu mensaje ha sido enviado correctamente. Te contactaremos pronto.',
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
                        // Redirigir a página de éxito
                        window.location.href = '{{ route("nexus_academy.contact.success") }}';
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
        });
    </script>
</body>
</html>

