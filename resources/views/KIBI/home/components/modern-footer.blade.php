<!-- Footer KIBI Compacto -->
<footer class="bg-[#018BB0] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Contenido principal del footer -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
            <!-- Logo y Newsletter -->
            <div class="lg:col-span-2">
                <div class="flex items-center mb-4">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center mr-3">
                        <span class="text-[#018BB0] font-bold text-sm">K</span>
                    </div>
                    <span class="text-white font-bold text-xl" style="font-family: 'Piala', sans-serif;">KIBI</span>
                </div>
                <p class="text-white text-sm leading-relaxed mb-4 max-w-md" style="font-family: 'Piala', sans-serif;">
                    Transformamos la educación empresarial a través de tecnología de vanguardia y contenido especializado.
                </p>
                <!-- Newsletter compacto -->
                <div class="bg-white rounded-lg p-4 mb-4">
                    <p class="text-[#018BB0] text-sm mb-3" style="font-family: 'Piala', sans-serif;">Mantente actualizado</p>
                    <form id="subscription-form" class="space-y-3">
                        @csrf
                        <div class="flex space-x-2">
                            <input type="email" name="email" id="subscription-email" placeholder="tu@email.com" required
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-[#018BB0] focus:border-transparent">
                            <button type="submit" id="subscription-btn" class="bg-[#018BB0] text-white px-4 py-2 rounded text-sm font-bold hover:bg-[#016a8a] transition-colors" style="font-family: 'Piala', sans-serif;">
                                Suscribirse
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información de Contacto -->
            <div>
                <h3 class="text-base font-semibold mb-3" style="font-family: 'Piala', sans-serif;">Contacto</h3>
                <div class="space-y-3">
                    <!-- Email -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-4 h-4 text-[#018BB0]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif;">Email</h4>
                            <p class="text-white text-xs" style="font-family: 'Piala', sans-serif;">contacto@kibi.com</p>
                            <p class="text-white text-xs" style="font-family: 'Piala', sans-serif;">ventas@kibi.com</p>
                        </div>
                    </div>
                    
                    <!-- Teléfono -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-4 h-4 text-[#018BB0]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif;">Teléfono</h4>
                            <p class="text-white text-xs" style="font-family: 'Piala', sans-serif;">+1(555) 123-4557</p>
                            <p class="text-white text-xs" style="font-family: 'Piala', sans-serif;">+1 (555) 987-5543</p>
                        </div>
                    </div>
                    
                    <!-- Oficina -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-4 h-4 text-[#018BB0]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif;">Oficina Principal</h4>
                            <p class="text-white text-xs" style="font-family: 'Piala', sans-serif;">123 Business District</p>
                            <p class="text-white text-xs" style="font-family: 'Piala', sans-serif;">San Francisco, CA 94105</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Soporte y Horarios -->
            <div>
                <h3 class="text-base font-semibold mb-3" style="font-family: 'Piala', sans-serif;">Soporte</h3>
                <div class="space-y-3">
                    <div class="bg-[#F4C336] rounded-lg p-3 mb-3">
                        <p class="text-white text-sm font-bold mb-1" style="font-family: 'Piala', sans-serif;">SOPORTE 24/7</p>
                        <p class="text-white text-xs mb-2" style="font-family: 'Piala', sans-serif;">Clientes Premium</p>
                        <a href="https://wa.me/5215522614633" target="_blank" rel="noopener noreferrer" class="block text-center bg-white text-[#018BB0] px-3 py-1 rounded text-xs font-bold hover:bg-gray-100 transition-colors w-full" style="font-family: 'Piala', sans-serif;">
                            Contactar Soporte
                        </a>
                    </div>
                    <div class="text-white text-xs space-y-1">
                        <div class="flex justify-between">
                            <span style="font-family: 'Piala', sans-serif;">Lun-Vie:</span>
                            <span style="font-family: 'Piala', sans-serif;">09:00-15:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span style="font-family: 'Piala', sans-serif;">Sáb:</span>
                            <span style="font-family: 'Piala', sans-serif;">10:00-16:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span style="font-family: 'Piala', sans-serif;">Dom:</span>
                            <span style="font-family: 'Piala', sans-serif;">Cerrado</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redes Sociales -->
        <div class="flex justify-center space-x-6 mb-6">
            <!-- Facebook -->
            <a href="https://www.facebook.com/profile.php?id=61583026116662" target="_blank" rel="noopener noreferrer" class="group relative">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-800 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </div>
                <!-- Efecto de brillo -->
                <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>

            <!-- LinkedIn -->
            <a href="https://www.linkedin.com/company/kibibysoftlinkia/" target="_blank" rel="noopener noreferrer" class="group relative">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-700 to-blue-900 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </div>
                <!-- Efecto de brillo -->
                <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>

            <!-- Instagram -->
            <a href="https://www.instagram.com/kibi.softlinkia?igsh=OTJobXRkMWxmZ2dq&utm_source=qr" target="_blank" rel="noopener noreferrer" class="group relative">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 via-pink-500 to-orange-400 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
                <!-- Efecto de brillo -->
                <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>

            <!-- TikTok -->
            <a href="https://www.tiktok.com/@softlinkia" target="_blank" rel="noopener noreferrer" class="group relative">
                <div class="w-12 h-12 bg-gradient-to-br from-gray-900 to-black rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                    </svg>
                </div>
                <!-- Efecto de brillo -->
                <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
        </div>

        <!-- Línea divisoria y copyright -->
        <div class="border-t border-white/20 pt-4">
            <div class="flex flex-col lg:flex-row justify-between items-center space-y-2 lg:space-y-0">
                <div class="text-xs text-white/80" style="font-family: 'Piala', sans-serif;">
                    © {{ date('Y') }} SoftLinkIA. Todos los derechos reservados.
                </div>
                <div class="flex items-center space-x-2 text-xs text-white/80">
                    <span class="font-bold" style="font-family: 'Piala', sans-serif;">KIBI</span>
                    <span style="font-family: 'Piala', sans-serif;">HECHO POR</span>
                    <span class="font-bold" style="font-family: 'Piala', sans-serif;">SOFTLINKIA</span>
                </div>
                <div class="flex space-x-3 text-xs">
                    <a href="#" class="text-white/80 hover:text-white transition-colors" style="font-family: 'Piala', sans-serif;">Privacidad</a>
                    <span class="text-white/60">|</span>
                    <a href="#" class="text-white/80 hover:text-white transition-colors" style="font-family: 'Piala', sans-serif;">Términos</a>
                    <span class="text-white/60">|</span>
                    <a href="#" class="text-white/80 hover:text-white transition-colors" style="font-family: 'Piala', sans-serif;">Cookies</a>
                </div>
            </div>
        </div>
    </div>
</footer>
