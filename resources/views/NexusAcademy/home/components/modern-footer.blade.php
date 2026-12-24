@php
    $footerPrimaryColor = '#9B5DE5';
    $focusRingColor = 'focus:ring-cyan-400';
@endphp
<footer class="relative isolate overflow-hidden bg-[#2E1065] text-white">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-28 right-[-5rem] h-72 w-72 rounded-full bg-[#7C3AED]/35 blur-3xl"></div>
        <div class="absolute -bottom-36 left-[-4rem] h-80 w-80 rounded-full bg-yellow-400/10 blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-10 mb-10">
            <!-- Logo y Newsletter -->
            <div class="lg:col-span-2">
                <div class="flex items-center mb-5">
                    <div class="w-12 h-12 bg-yellow-400 rounded-2xl flex items-center justify-center mr-3 shadow-lg shadow-yellow-900/20">
                        <span class="font-black text-xl text-[#4C1D95]">N</span>
                    </div>
                    <span class="text-white font-bold text-2xl" style="font-family: 'Piala', sans-serif; letter-spacing: 0.04em;">Nexus Academy</span>
                </div>
                <p class="text-white/75 text-sm sm:text-base leading-relaxed mb-6 max-w-md" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">
                    Ayudamos a las escuelas a simplificar su gestión, conectar a sus comunidades y mejorar el aprendizaje con tecnología.
                </p>
                <div class="bg-white/5 rounded-2xl p-5 sm:p-6 border border-white/10 shadow-xl shadow-black/10 backdrop-blur-sm max-w-2xl">
                    <p class="text-sm font-bold text-white mb-1" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Ideas y novedades para tu escuela</p>
                    <p class="text-xs text-white/65 mb-4">Recibe noticias de Nexus Academy para tu comunidad educativa.</p>
                    <form id="subscription-form" class="space-y-3" aria-label="Suscribirse a las novedades de Nexus Academy">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-2">
                            <label for="subscription-email" class="sr-only">Correo electrónico</label>
                            <input type="email" name="email" id="subscription-email" placeholder="tu@escuela.com" autocomplete="email" required
                                   class="min-w-0 flex-1 px-4 py-3 border border-white/15 bg-[#100B1E] rounded-xl text-sm text-white placeholder:text-white/45 focus:ring-2 {{ $focusRingColor }} focus:border-transparent">
                            <button type="submit" id="subscription-btn" class="text-white px-5 py-3 rounded-xl text-sm font-bold transition-colors shadow-sm" style="font-family: 'Piala', sans-serif; background-color: {{ $footerPrimaryColor }}; letter-spacing: 0.02em;">
                                Suscribirse
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información de Contacto -->
            <div>
                <h3 class="text-sm uppercase font-bold tracking-[0.18em] text-yellow-300 mb-5" style="font-family: 'Piala', sans-serif;">Contacto</h3>
                <div class="space-y-5">
                    <!-- Email -->
                    <div class="flex items-start">
                        <div class="w-9 h-9 bg-yellow-400 rounded-xl flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-4 h-4 text-[#4C1D95]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Email</h4>
                            <a href="mailto:nexus.academy@educacion.com.mx" class="text-white/70 text-sm break-all hover:text-cyan-300 transition-colors" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">nexus.academy@educacion.com.mx</a>
                        </div>
                    </div>
                    
                    <!-- Teléfono -->
                    <div class="flex items-start">
                        <div class="w-9 h-9 bg-yellow-400 rounded-xl flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-4 h-4 text-[#4C1D95]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Teléfono</h4>
                            <a href="tel:+525522614633" class="text-white/70 text-sm hover:text-cyan-300 transition-colors" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">+52 55 2261 4633</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Soporte y Horarios -->
            <div>
                <h3 class="text-sm uppercase font-bold tracking-[0.18em] text-yellow-300 mb-5" style="font-family: 'Piala', sans-serif;">Soporte</h3>
                <div class="space-y-3">
                    <div class="bg-white/10 border border-yellow-300/25 rounded-2xl p-4 mb-4">
                        <p class="text-yellow-300 text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif; letter-spacing: 0.05em;">SOPORTE 24/7</p>
                        <p class="text-white/70 text-xs mb-3" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Clientes Premium</p>
                        <a href="https://wa.me/5215522614633" target="_blank" rel="noopener noreferrer" class="block text-center bg-yellow-400 px-3 py-2 rounded-xl text-xs font-bold hover:bg-yellow-300 transition-colors w-full" style="font-family: 'Piala', sans-serif; color: #4C1D95; letter-spacing: 0.02em;">
                            Contactar Soporte
                        </a>
                    </div>
                    <div class="text-white/70 text-xs space-y-2 px-1">
                        <div class="flex justify-between">
                            <span style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Lun-Vie:</span>
                            <span style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">09:00-15:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Sáb:</span>
                            <span style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">10:00-16:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Dom:</span>
                            <span style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Cerrado</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redes Sociales -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8">
            <p class="text-sm font-semibold text-white/80">Síguenos y mantente al día</p>
            <div class="flex justify-center gap-3">
            <!-- Facebook -->
            <a href="https://www.facebook.com/profile.php?id=61583026116662" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Nexus Academy" class="group relative">
                <div class="w-11 h-11 bg-white/10 border border-white/15 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 transform group-hover:bg-yellow-400 group-hover:scale-105 group-hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:text-[#4C1D95] group-hover:scale-110 transition-all duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </div>
            </a>

            <!-- LinkedIn -->
            <a href="https://www.linkedin.com/company/kibibysoftlinkia/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn de Nexus Academy" class="group relative">
                <div class="w-11 h-11 bg-white/10 border border-white/15 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 transform group-hover:bg-yellow-400 group-hover:scale-105 group-hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:text-[#4C1D95] group-hover:scale-110 transition-all duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </div>
            </a>

            <!-- Instagram -->
            <a href="https://www.instagram.com/nexus_academy.softlinkia?igsh=OTJobXRkMWxmZ2dq&utm_source=qr" target="_blank" rel="noopener noreferrer" aria-label="Instagram de Nexus Academy" class="group relative">
                <div class="w-11 h-11 bg-white/10 border border-white/15 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 transform group-hover:bg-yellow-400 group-hover:scale-105 group-hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:text-[#4C1D95] group-hover:scale-110 transition-all duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
            </a>
            </div>
        </div>

        <div class="border-t border-yellow-300/25 pt-5">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-4">
                <div class="text-xs text-white/65 text-center lg:text-left" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">
                    © {{ date('Y') }} Nexus Academy. Todos los derechos reservados.
                </div>
                <div class="text-xs text-yellow-200/80 font-medium">
                    Aprender. Crecer. Conectar.
                </div>
                <div class="flex flex-wrap justify-center gap-x-3 text-xs">
                    <a href="#" class="text-white/80 hover:text-white transition-colors" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Privacidad</a>
                    <span class="text-white/60">|</span>
                    <a href="#" class="text-white/80 hover:text-white transition-colors" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Términos</a>
                    <span class="text-white/60">|</span>
                    <a href="#" class="text-white/80 hover:text-white transition-colors" style="font-family: 'Piala', sans-serif; letter-spacing: 0.02em;">Cookies</a>
                </div>
            </div>
        </div>
    </div>
</footer>
