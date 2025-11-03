/* Estilos específicos para vista móvil de KIBI Nosotros */

/* Hero Section Mobile */
@media (max-width: 768px) {
    .nosotros-hero-mobile {
        padding-top: 1rem;
        min-height: calc(100vh - 60px);
    }
    
    .nosotros-hero-mobile h1 {
        font-size: 2rem;
        line-height: 1.2;
        margin-bottom: 2rem;
    }
    
    .nosotros-hero-mobile .hero-buttons {
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .nosotros-hero-mobile .hero-buttons a {
        width: 100%;
        padding: 1rem;
        font-size: 1rem;
    }
}

/* Misión Section Mobile */
@media (max-width: 768px) {
    .nosotros-mision-mobile {
        padding: 2rem 0;
    }
    
    .nosotros-mision-mobile .mision-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
        text-align: center;
    }
    
    .nosotros-mision-mobile .mision-content {
        padding: 1.5rem;
    }
    
    .nosotros-mision-mobile .mision-card {
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .nosotros-mision-mobile .mision-card h3 {
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-mision-mobile .mision-card p {
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .nosotros-mision-mobile .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .nosotros-mision-mobile .stats-grid .stat-item {
        font-size: 2rem;
    }
}

/* Visión Section Mobile */
@media (max-width: 768px) {
    .nosotros-vision-mobile {
        padding: 2rem 0;
    }
    
    .nosotros-vision-mobile .vision-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
        text-align: center;
    }
    
    .nosotros-vision-mobile .vision-content {
        padding: 1.5rem;
    }
    
    .nosotros-vision-mobile .vision-card {
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .nosotros-vision-mobile .roadmap-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-top: 2rem;
    }
    
    .nosotros-vision-mobile .roadmap-item {
        padding: 1.5rem;
        text-align: center;
    }
    
    .nosotros-vision-mobile .roadmap-item .year-badge {
        width: 3rem;
        height: 3rem;
        font-size: 1rem;
    }
}

/* Valores Section Mobile */
@media (max-width: 768px) {
    .nosotros-valores-mobile {
        padding: 2rem 0;
    }
    
    .nosotros-valores-mobile .valores-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .nosotros-valores-mobile .valor-card {
        padding: 1.5rem;
        text-align: center;
    }
    
    .nosotros-valores-mobile .valor-card:hover {
        transform: none;
    }
    
    .nosotros-valores-mobile .valor-icon {
        width: 3rem;
        height: 3rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-valores-mobile .valor-card h3 {
        font-size: 1.25rem;
        margin-bottom: 0.75rem;
    }
    
    .nosotros-valores-mobile .valor-card p {
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .nosotros-valores-mobile .compromiso-section {
        padding: 2rem;
        margin-top: 2rem;
    }
    
    .nosotros-valores-mobile .compromiso-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-top: 1.5rem;
    }
}

/* Equipo Section Mobile */
@media (max-width: 768px) {
    .nosotros-equipo-mobile {
        padding: 2rem 0;
    }
    
    .nosotros-equipo-mobile .liderazgo-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .nosotros-equipo-mobile .lider-card {
        padding: 1.5rem;
        text-align: center;
    }
    
    .nosotros-equipo-mobile .lider-avatar {
        width: 6rem;
        height: 6rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-equipo-mobile .lider-card h4 {
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
    }
    
    .nosotros-equipo-mobile .lider-card p {
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .nosotros-equipo-mobile .equipos-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .nosotros-equipo-mobile .equipo-card {
        padding: 1rem;
        text-align: center;
    }
    
    .nosotros-equipo-mobile .equipo-icon {
        width: 3rem;
        height: 3rem;
        margin-bottom: 0.75rem;
    }
    
    .nosotros-equipo-mobile .equipo-card h4 {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
    
    .nosotros-equipo-mobile .equipo-card p {
        font-size: 0.8rem;
        line-height: 1.4;
    }
    
    .nosotros-equipo-mobile .cultura-section {
        padding: 2rem;
        margin-top: 2rem;
    }
    
    .nosotros-equipo-mobile .cultura-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-top: 1.5rem;
    }
}

/* Contacto Section Mobile */
@media (max-width: 768px) {
    .nosotros-contacto-mobile {
        padding: 2rem 0;
    }
    
    .nosotros-contacto-mobile .contacto-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .nosotros-contacto-mobile .contacto-info {
        padding: 1.5rem;
    }
    
    .nosotros-contacto-mobile .contacto-form {
        padding: 1.5rem;
    }
    
    .nosotros-contacto-mobile .contacto-item {
        padding: 1rem 0;
    }
    
    .nosotros-contacto-mobile .contacto-icon {
        width: 2.5rem;
        height: 2.5rem;
        margin-right: 0.75rem;
    }
    
    .nosotros-contacto-mobile .contacto-item h4 {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    .nosotros-contacto-mobile .contacto-item p {
        font-size: 0.9rem;
    }
    
    .nosotros-contacto-mobile .form-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .nosotros-contacto-mobile .form-group {
        margin-bottom: 1rem;
    }
    
    .nosotros-contacto-mobile .form-group label {
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    
    .nosotros-contacto-mobile .form-group input,
    .nosotros-contacto-mobile .form-group select,
    .nosotros-contacto-mobile .form-group textarea {
        padding: 0.75rem;
        font-size: 0.9rem;
    }
    
    .nosotros-contacto-mobile .form-button {
        width: 100%;
        padding: 0.75rem;
        font-size: 1rem;
    }
}

/* Footer Mobile */
@media (max-width: 768px) {
    .nosotros-footer-mobile {
        padding: 2rem 0;
    }
    
    .nosotros-footer-mobile .footer-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
        text-align: center;
    }
    
    .nosotros-footer-mobile .footer-logo {
        margin-bottom: 1.5rem;
    }
    
    .nosotros-footer-mobile .footer-social {
        justify-content: center;
        gap: 0.75rem;
    }
    
    .nosotros-footer-mobile .footer-social a {
        width: 2rem;
        height: 2rem;
    }
    
    .nosotros-footer-mobile .footer-links {
        margin-bottom: 1rem;
    }
    
    .nosotros-footer-mobile .footer-links h3 {
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-footer-mobile .footer-links ul {
        gap: 0.75rem;
    }
    
    .nosotros-footer-mobile .footer-links a {
        font-size: 0.9rem;
    }
    
    .nosotros-footer-mobile .footer-contact h3 {
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-footer-mobile .footer-contact .contact-item {
        margin-bottom: 0.75rem;
    }
    
    .nosotros-footer-mobile .footer-contact .contact-item p {
        font-size: 0.9rem;
    }
    
    .nosotros-footer-mobile .footer-bottom {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .nosotros-footer-mobile .footer-bottom p {
        font-size: 0.8rem;
    }
    
    .nosotros-footer-mobile .footer-bottom .footer-links-bottom {
        gap: 1rem;
    }
    
    .nosotros-footer-mobile .footer-bottom .footer-links-bottom a {
        font-size: 0.8rem;
    }
}

/* Animaciones específicas para móvil */
@media (max-width: 768px) {
    .nosotros-mobile-animate {
        animation-duration: 0.6s;
    }
    
    .nosotros-mobile-hover {
        transform: none !important;
    }
    
    .nosotros-mobile-hover:hover {
        transform: none !important;
    }
}

/* Optimizaciones de rendimiento para móvil */
@media (max-width: 768px) {
    .nosotros-mobile-optimize {
        will-change: auto;
        transform: translateZ(0);
    }
    
    .nosotros-mobile-particles {
        display: none; /* Ocultar partículas en móvil para mejor rendimiento */
    }
    
    .nosotros-mobile-effects {
        opacity: 0.5; /* Reducir efectos en móvil */
    }
    
    .nosotros-mobile-glow {
        box-shadow: none; /* Desactivar efectos de brillo en móvil */
    }
}

/* Mejoras de usabilidad para móvil */
@media (max-width: 768px) {
    .nosotros-mobile-touch {
        min-height: 44px; /* Tamaño mínimo recomendado para elementos táctiles */
        min-width: 44px;
    }
    
    .nosotros-mobile-scroll {
        -webkit-overflow-scrolling: touch; /* Scroll suave en iOS */
    }
    
    .nosotros-mobile-text {
        -webkit-text-size-adjust: 100%; /* Prevenir zoom automático en iOS */
        text-size-adjust: 100%;
    }
}

/* Espaciado específico para móvil */
@media (max-width: 768px) {
    .nosotros-mobile-spacing {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .nosotros-mobile-section {
        margin-bottom: 2rem;
    }
    
    .nosotros-mobile-card {
        margin-bottom: 1rem;
    }
}

/* Optimizaciones para figuras animadas en móvil */
@media (max-width: 768px) {
    .floating-shapes {
        display: none; /* Ocultar figuras en móvil para mejor rendimiento */
    }
    
    .shape,
    .geometric-shape,
    .particle {
        display: none;
    }
}

/* Alternativa ligera para móvil */
@media (max-width: 768px) {
    .mobile-shapes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
        overflow: hidden;
    }
    
    .mobile-shape {
        position: absolute;
        width: 30px;
        height: 30px;
        background: linear-gradient(45deg, #16a34a, #2563eb);
        border-radius: 50%;
        opacity: 0.1;
        animation: mobileFloat 30s infinite linear;
    }
    
    .mobile-shape:nth-child(1) {
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }
    
    .mobile-shape:nth-child(2) {
        top: 60%;
        left: 80%;
        animation-delay: -10s;
    }
    
    .mobile-shape:nth-child(3) {
        top: 40%;
        left: 50%;
        animation-delay: -20s;
    }
    
    @keyframes mobileFloat {
        0% {
            transform: translateY(100vh) rotate(0deg);
            opacity: 0;
        }
        10% {
            opacity: 0.1;
        }
        90% {
            opacity: 0.1;
        }
        100% {
            transform: translateY(-100px) rotate(360deg);
            opacity: 0;
        }
    }
}
