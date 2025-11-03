// Funcionalidad del carrusel de categorías
document.addEventListener('DOMContentLoaded', function() {
    let carouselInterval;
    const autoScrollDelay = 3000; // 3 segundos
    const scrollAmount = 200; // píxeles a desplazar

    function initCarousel() {
        const carousel = document.getElementById('categoryCarousel');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        if (!carousel || !prevBtn || !nextBtn) return;

        updateArrowVisibility();

        prevBtn.addEventListener('click', () => {
            stopAutoScroll();
            const containerWidth = carousel.clientWidth;
            const scrollWidth = carousel.scrollWidth;
            const scrollLeft = carousel.scrollLeft;
            
            if (scrollLeft <= 10) {
                // Si está al principio, ir al final
                carousel.scrollTo({
                    left: scrollWidth - containerWidth,
                    behavior: 'smooth'
                });
            } else {
                carousel.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            }
            startAutoScroll();
        });

        nextBtn.addEventListener('click', () => {
            stopAutoScroll();
            const containerWidth = carousel.clientWidth;
            const scrollWidth = carousel.scrollWidth;
            const scrollLeft = carousel.scrollLeft;
            
            if (scrollLeft >= (scrollWidth - containerWidth - 10)) {
                // Si está al final, ir al principio
                carousel.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });
            } else {
                carousel.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }
            startAutoScroll();
        });

        carousel.addEventListener('mouseenter', stopAutoScroll);
        carousel.addEventListener('mouseleave', startAutoScroll);

        startAutoScroll();
        window.addEventListener('resize', updateArrowVisibility);
    }

    function updateArrowVisibility() {
        const carousel = document.getElementById('categoryCarousel');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        if (!carousel || !prevBtn || !nextBtn) return;

        const containerWidth = carousel.clientWidth;
        const scrollWidth = carousel.scrollWidth;
        
        if (scrollWidth <= containerWidth) {
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';
            stopAutoScroll();
        } else {
            prevBtn.style.display = 'flex';
            nextBtn.style.display = 'flex';
            
            // En un carousel infinito, las flechas siempre están activas
            prevBtn.style.opacity = '1';
            nextBtn.style.opacity = '1';
        }
    }

    function startAutoScroll() {
        stopAutoScroll();
        
        carouselInterval = setInterval(() => {
            const carousel = document.getElementById('categoryCarousel');
            if (!carousel) return;

            const containerWidth = carousel.clientWidth;
            const scrollWidth = carousel.scrollWidth;
            const scrollLeft = carousel.scrollLeft;
            
            if (scrollLeft >= (scrollWidth - containerWidth - 10)) {
                // Cuando llega al final, regresa al principio suavemente
                carousel.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });
            } else {
                carousel.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }
            
            setTimeout(updateArrowVisibility, 500);
        }, autoScrollDelay);
    }

    function stopAutoScroll() {
        if (carouselInterval) {
            clearInterval(carouselInterval);
            carouselInterval = null;
        }
    }

    initCarousel();
});
