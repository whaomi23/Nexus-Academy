/* Estilos específicos para vista de escritorio de KIBI Nosotros */

/* Hero Section Desktop */
@media (min-width: 1024px) {
    .nosotros-hero-desktop {
        padding-top: 2rem;
        min-height: calc(100vh - 80px);
    }
    
    .nosotros-hero-desktop h1 {
        font-size: 4rem;
        line-height: 1.1;
        margin-bottom: 4rem;
    }
    
    .nosotros-hero-desktop .hero-buttons {
        flex-direction: row;
        gap: 2rem;
        margin-bottom: 4rem;
    }
    
    .nosotros-hero-desktop .hero-buttons a {
        padding: 1.5rem 2rem;
        font-size: 1.25rem;
    }
}

/* Misión Section Desktop */
@media (min-width: 1024px) {
    .nosotros-mision-desktop {
        padding: 4rem 0;
    }
    
    .nosotros-mision-desktop .mision-grid {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }
    
    .nosotros-mision-desktop .mision-content {
        padding: 3rem;
    }
    
    .nosotros-mision-desktop .mision-card {
        padding: 3rem;
        min-height: 300px;
    }
    
    .nosotros-mision-desktop .mision-card h3 {
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
    }
    
    .nosotros-mision-desktop .mision-card p {
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    .nosotros-mision-desktop .stats-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
        margin-top: 3rem;
    }
    
    .nosotros-mision-desktop .stats-grid .stat-item {
        font-size: 3rem;
    }
}

/* Visión Section Desktop */
@media (min-width: 1024px) {
    .nosotros-vision-desktop {
        padding: 4rem 0;
    }
    
    .nosotros-vision-desktop .vision-grid {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }
    
    .nosotros-vision-desktop .vision-content {
        padding: 3rem;
    }
    
    .nosotros-vision-desktop .vision-card {
        padding: 3rem;
        min-height: 300px;
    }
    
    .nosotros-vision-desktop .roadmap-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 3rem;
    }
    
    .nosotros-vision-desktop .roadmap-item {
        padding: 2rem;
        text-align: center;
    }
    
    .nosotros-vision-desktop .roadmap-item .year-badge {
        width: 4rem;
        height: 4rem;
        font-size: 1.5rem;
    }
}

/* Valores Section Desktop */
@media (min-width: 1024px) {
    .nosotros-valores-desktop {
        padding: 4rem 0;
    }
    
    .nosotros-valores-desktop .valores-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .nosotros-valores-desktop .valor-card {
        padding: 3rem;
        min-height: 350px;
        text-align: center;
    }
    
    .nosotros-valores-desktop .valor-card:hover {
        transform: translateY(-10px) scale(1.02);
    }
    
    .nosotros-valores-desktop .valor-icon {
        width: 4rem;
        height: 4rem;
        margin-bottom: 1.5rem;
    }
    
    .nosotros-valores-desktop .valor-card h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-valores-desktop .compromiso-section {
        padding: 4rem;
        margin-top: 3rem;
    }
    
    .nosotros-valores-desktop .compromiso-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 2rem;
    }
}

/* Equipo Section Desktop */
@media (min-width: 1024px) {
    .nosotros-equipo-desktop {
        padding: 4rem 0;
    }
    
    .nosotros-equipo-desktop .liderazgo-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .nosotros-equipo-desktop .lider-card {
        padding: 3rem;
        min-height: 400px;
    }
    
    .nosotros-equipo-desktop .lider-avatar {
        width: 8rem;
        height: 8rem;
        margin-bottom: 2rem;
    }
    
    .nosotros-equipo-desktop .equipos-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    
    .nosotros-equipo-desktop .equipo-card {
        padding: 2rem;
        min-height: 200px;
    }
    
    .nosotros-equipo-desktop .equipo-icon {
        width: 4rem;
        height: 4rem;
        margin-bottom: 1rem;
    }
    
    .nosotros-equipo-desktop .cultura-section {
        padding: 4rem;
        margin-top: 3rem;
    }
    
    .nosotros-equipo-desktop .cultura-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-top: 2rem;
    }
}

/* Contacto Section Desktop */
@media (min-width: 1024px) {
    .nosotros-contacto-desktop {
        padding: 4rem 0;
    }
    
    .nosotros-contacto-desktop .contacto-grid {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
    }
    
    .nosotros-contacto-desktop .contacto-info {
        padding: 3rem;
    }
    
    .nosotros-contacto-desktop .contacto-form {
        padding: 3rem;
    }
    
    .nosotros-contacto-desktop .contacto-item {
        padding: 1.5rem 0;
    }
    
    .nosotros-contacto-desktop .contacto-icon {
        width: 3rem;
        height: 3rem;
        margin-right: 1rem;
    }
    
    .nosotros-contacto-desktop .form-grid {
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    
    .nosotros-contacto-desktop .form-group {
        margin-bottom: 1.5rem;
    }
    
    .nosotros-contacto-desktop .form-group input,
    .nosotros-contacto-desktop .form-group select,
    .nosotros-contacto-desktop .form-group textarea {
        padding: 1rem;
        font-size: 1rem;
    }
    
    .nosotros-contacto-desktop .form-button {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }
}

/* Footer Desktop */
@media (min-width: 1024px) {
    .nosotros-footer-desktop {
        padding: 4rem 0;
    }
    
    .nosotros-footer-desktop .footer-grid {
        grid-template-columns: 2fr 1fr 1fr;
        gap: 3rem;
    }
    
    .nosotros-footer-desktop .footer-logo {
        margin-bottom: 2rem;
    }
    
    .nosotros-footer-desktop .footer-social {
        gap: 1rem;
    }
    
    .nosotros-footer-desktop .footer-social a {
        width: 2.5rem;
        height: 2.5rem;
    }
}

/* Efectos avanzados para escritorio */
@media (min-width: 1024px) {
    .nosotros-desktop-effects {
        position: relative;
        overflow: hidden;
    }
    
    .nosotros-desktop-effects::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s;
    }
    
    .nosotros-desktop-effects:hover::before {
        left: 100%;
    }
    
    .nosotros-desktop-glow {
        box-shadow: 0 0 30px rgba(34, 211, 238, 0.3);
    }
    
    .nosotros-desktop-glow:hover {
        box-shadow: 0 0 50px rgba(34, 211, 238, 0.5);
    }
}

/* Animaciones específicas para escritorio */
@media (min-width: 1024px) {
    .nosotros-desktop-animate {
        animation-duration: 0.8s;
    }
    
    .nosotros-desktop-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .nosotros-desktop-hover:hover {
        transform: translateY(-5px) scale(1.02);
    }
    
    .nosotros-desktop-parallax {
        transform: translateZ(0);
        will-change: transform;
    }
}

/* Efectos de scroll para escritorio */
@media (min-width: 1024px) {
    .nosotros-scroll-reveal {
        opacity: 0;
        transform: translateY(50px);
        transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .nosotros-scroll-reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Optimizaciones de rendimiento para escritorio */
@media (min-width: 1024px) {
    .nosotros-desktop-optimize {
        will-change: transform;
        transform: translateZ(0);
    }
    
    .nosotros-desktop-gpu {
        transform: translate3d(0, 0, 0);
        backface-visibility: hidden;
        perspective: 1000px;
    }
}
