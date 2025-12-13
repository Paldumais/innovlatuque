/**
 * Swiper Carousel Initialization
 * @package InnovLaTuque_Thème
 */
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si Swiper est disponible
    if (typeof Swiper !== 'undefined') {
        const featuredSwiper = new Swiper('.featured-posts-swiper', {
            // Paramètres de base
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            
            // Navigation
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            
            // Pagination
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            
            // Responsive breakpoints
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
            
            // Effets
            effect: 'slide',
            speed: 300,
            
            // Accessibilité
            a11y: {
                prevSlideMessage: 'Article précédent',
                nextSlideMessage: 'Article suivant',
            },
        });
    } else {
        console.warn('Swiper.js n\'est pas chargé. Veuillez inclure la librairie Swiper.');
    }
});
