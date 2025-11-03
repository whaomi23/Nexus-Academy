<!-- Header Moderno inspirado en Edifice -->
<header id="main-header" class="bg-white border-b border-gray-100 transition-all duration-300 ease-in-out z-40 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo KIBI -->
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <img src="/kibbi-images/kibi-logo.webp" alt="KIBI Logo" class="h-10 md:h-12 w-auto">
                </div>
            </div>

            <!-- Navegación Principal -->
            <nav class="hidden md:flex items-center space-x-6 lg:space-x-8">
                <a href="{{ route('kibi.home') }}" class="text-slate-700 hover:text-kibi-primary font-medium transition-colors text-sm lg:text-base">
                    Inicio
                </a>
                <a href="#mision" class="text-slate-700 hover:text-kibi-secondary font-medium transition-colors text-sm lg:text-base">
                    Misión
                </a>
                <a href="#vision" class="text-slate-700 hover:text-kibi-highlight font-medium transition-colors text-sm lg:text-base">
                    Visión
                </a>
                <a href="#valores" class="text-slate-700 hover:text-kibi-accent font-medium transition-colors text-sm lg:text-base">
                    Valores
                </a>
                <a href="#equipo" class="text-slate-700 hover:text-kibi-accent font-medium transition-colors text-sm lg:text-base">
                    Equipo
                </a>
                <a href="#contacto" class="text-slate-700 hover:text-kibi-secondary font-medium transition-colors text-sm lg:text-base">
                    Contacto
                </a>
            </nav>

            <!-- Botones de Acción -->
            <div class="hidden md:flex items-center space-x-3 lg:space-x-4">
                <!-- Botón Contacto -->
                <button onclick="openContactModal()" class="flex items-center space-x-2 px-3 lg:px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:border-kibi-primary hover:text-kibi-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm font-medium hidden lg:inline">Contáctanos</span>
                </button>

                <!-- Botón Principal -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2 px-4 lg:px-6 py-2 bg-gradient-to-r from-kibi-secondary to-kibi-primary text-white rounded-lg hover:from-kibi-highlight hover:to-kibi-accent transition-all">
                    <span class="text-sm font-medium">SoftLinkIA</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>

            <!-- Menú móvil -->
            <div class="md:hidden">
                <button onclick="toggleMobileMenu()" class="text-slate-700 hover:text-kibi-primary p-1 transition-colors">
                    <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menú móvil desplegable -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <!-- Enlaces de navegación móvil -->
                <div class="space-y-2">
                    <a href="{{ route('kibi.home') }}" class="mobile-menu-link block px-3 py-2 text-slate-700 hover:text-kibi-primary hover:bg-gray-50 rounded-lg transition-colors">
                        Inicio
                    </a>
                    <a href="#mision" class="mobile-menu-link block px-3 py-2 text-slate-700 hover:text-kibi-secondary hover:bg-gray-50 rounded-lg transition-colors">
                        Misión
                    </a>
                    <a href="#vision" class="mobile-menu-link block px-3 py-2 text-slate-700 hover:text-kibi-highlight hover:bg-gray-50 rounded-lg transition-colors">
                        Visión
                    </a>
                    <a href="#valores" class="mobile-menu-link block px-3 py-2 text-slate-700 hover:text-kibi-accent hover:bg-gray-50 rounded-lg transition-colors">
                        Valores
                    </a>
                    <a href="#equipo" class="mobile-menu-link block px-3 py-2 text-slate-700 hover:text-kibi-accent hover:bg-gray-50 rounded-lg transition-colors">
                        Equipo
                    </a>
                    <a href="#contacto" class="mobile-menu-link block px-3 py-2 text-slate-700 hover:text-kibi-secondary hover:bg-gray-50 rounded-lg transition-colors">
                        Contacto
                    </a>
                </div>

                <!-- Botones de acción móvil -->
                <div class="pt-4 border-t border-gray-200 space-y-3">
                    <button onclick="openContactModal()" class="w-full flex items-center justify-center space-x-2 px-4 py-3 border border-slate-300 rounded-lg text-slate-700 hover:border-kibi-primary hover:text-kibi-primary transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span class="font-medium">Contáctanos</span>
                    </button>
                    <a href="{{ route('home') }}" class="flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-kibi-secondary to-kibi-primary text-white rounded-lg hover:from-kibi-highlight hover:to-kibi-accent transition-all">
                        <span class="font-medium">SoftLinkIA</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Estilos adicionales para el comportamiento de scroll -->
<style>
/* Transición suave para el header */
#main-header {
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

/* Sombra cuando el header está visible */
#main-header:not(.header-hidden) {
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}

/* Sombra más pronunciada cuando se hace scroll */
#main-header.scrolled {
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15);
}

/* Mejorar el backdrop blur */
#main-header {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

/* Header sticky que se vuelve fixed al hacer scroll */
#main-header {
    position: sticky;
    top: 0;
    z-index: 50;
}

/* Cuando se hace scroll, el header se vuelve fixed */
#main-header.scrolled {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
}

/* Transición suave para el menú móvil */
#mobile-menu {
    transition: all 0.3s ease-in-out;
}

/* Mejorar la visibilidad del botón hamburguesa */
button[onclick="toggleMobileMenu()"] {
    transition: all 0.2s ease-in-out;
}

button[onclick="toggleMobileMenu()"]:hover {
    transform: scale(1.1);
}
</style>

<!-- JavaScript para el Menú Móvil -->
<script>
// Función global para alternar el menú móvil
function toggleMobileMenu() {
    console.log('toggleMobileMenu called');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');
    
    console.log('Elements found:', { mobileMenu, menuIcon, closeIcon });
    
    if (!mobileMenu || !menuIcon || !closeIcon) {
        console.log('Some elements not found');
        return;
    }

    const isHidden = mobileMenu.classList.contains('hidden');
    console.log('Menu is hidden:', isHidden);
    
    if (isHidden) {
        // Mostrar menú
        mobileMenu.classList.remove('hidden');
        menuIcon.classList.add('hidden');
        closeIcon.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        console.log('Menu opened');
    } else {
        // Ocultar menú
        mobileMenu.classList.add('hidden');
        menuIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        document.body.style.overflow = '';
        console.log('Menu closed');
    }
}

// Función para cerrar el menú
function closeMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');
    
    if (mobileMenu && menuIcon && closeIcon) {
        mobileMenu.classList.add('hidden');
        menuIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Función para navegar a una sección
function navigateToSection(sectionId) {
    closeMobileMenu();
    
    setTimeout(() => {
        const targetElement = document.getElementById(sectionId);
        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }, 200);
}

// Variables para el comportamiento de scroll
let lastScrollTop = 0;
let isScrolling = false;
let scrollTimeout;

// Función para manejar el scroll del header
function handleHeaderScroll() {
    const header = document.getElementById('main-header');
    if (!header) return;

    const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;
    const scrollDifference = Math.abs(currentScrollTop - lastScrollTop);

    // Solo aplicar cambios si hay un scroll significativo
    if (scrollDifference < 5) return;

    // Agregar/quitar clase de scroll para cambiar de sticky a fixed
    if (currentScrollTop > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
        header.classList.remove('header-hidden');
        header.style.transform = 'translateY(0)';
    }

    // Solo aplicar el comportamiento de ocultar/mostrar cuando el header es fixed
    if (currentScrollTop > 50) {
        if (currentScrollTop > lastScrollTop && currentScrollTop > 100) {
            // Scrolling hacia abajo - ocultar header
            header.style.transform = 'translateY(-100%)';
            header.classList.add('header-hidden');
        } else if (currentScrollTop < lastScrollTop) {
            // Scrolling hacia arriba - mostrar header
            header.style.transform = 'translateY(0)';
            header.classList.remove('header-hidden');
        }
    }

    lastScrollTop = currentScrollTop <= 0 ? 0 : currentScrollTop;
}

// Función optimizada para scroll con throttling
function throttledScroll() {
    if (!isScrolling) {
        requestAnimationFrame(() => {
            handleHeaderScroll();
            isScrolling = false;
        });
        isScrolling = true;
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing mobile menu and scroll behavior');
    
    // Event listeners para los enlaces del menú
    const mobileMenuLinks = document.querySelectorAll('.mobile-menu-link');
    console.log('Found mobile menu links:', mobileMenuLinks.length);
    
    mobileMenuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Solo interceptar enlaces que son anclas (empiezan con #)
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                navigateToSection(targetId);
            }
            
            // Cerrar modal de contacto si está abierto
            if (typeof closeContactModal === 'function') {
                closeContactModal();
            }
        });
    });

    // Cerrar menú al hacer clic fuera de él
    document.addEventListener('click', function(e) {
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenu && !mobileMenu.contains(e.target) && !e.target.closest('button[onclick="toggleMobileMenu()"]')) {
            if (!mobileMenu.classList.contains('hidden')) {
                closeMobileMenu();
            }
        }
    });

    // Cerrar menú al redimensionar la ventana
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 640) {
            closeMobileMenu();
        }
    });

    // Cerrar menú con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMobileMenu();
        }
    });

    // Event listener para el scroll del header
    window.addEventListener('scroll', throttledScroll, { passive: true });
    
    // Inicializar posición del scroll
    lastScrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    console.log('Mobile menu and scroll behavior initialized');
});
</script>

