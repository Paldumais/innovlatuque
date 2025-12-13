/**
 * Animation on Scroll (AOS) Initialization
 * @package InnovLaTuque_Thème
 */
(function() {
    'use strict';
    
    /**
     * Observer for animation on scroll
     */
    const AnimationObserver = {
        observer: null,
        
        /**
         * Initialize the animation observer
         */
        init: function() {
            // Create intersection observer
            this.observer = new IntersectionObserver(
                this.handleIntersection.bind(this),
                {
                    root: null,
                    rootMargin: '0px 0px -100px 0px',
                    threshold: 0.1
                }
            );
            
            // Observe all elements with aos-animate class
            this.observeElements();
        },
        
        /**
         * Observe elements that need animation
         */
        observeElements: function() {
            const elements = document.querySelectorAll('.aos-animate');
            elements.forEach(el => {
                this.observer.observe(el);
            });
        },
        
        /**
         * Handle intersection changes
         */
        handleIntersection: function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    // Optionally unobserve after animation
                    // this.observer.unobserve(entry.target);
                }
            });
        },
        
        /**
         * Add new elements to observe (useful for dynamic content)
         */
        observe: function(element) {
            if (this.observer && element) {
                this.observer.observe(element);
            }
        },
        
        /**
         * Refresh observer (useful after content updates)
         */
        refresh: function() {
            if (this.observer) {
                this.observer.disconnect();
                this.observeElements();
            }
        }
    };
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => AnimationObserver.init());
    } else {
        AnimationObserver.init();
    }
    
    // Expose to global scope for external access
    window.InnovLaTuqueAOS = AnimationObserver;
})();
