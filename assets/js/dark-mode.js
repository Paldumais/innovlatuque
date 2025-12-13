/**
 * Dark Mode Toggle Functionality
 * @package InnovLaTuque_Thème
 */
(function() {
    'use strict';
    
    /**
     * Initialize dark mode based on user preference or saved state
     */
    function initDarkMode() {
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            document.documentElement.classList.add('dark');
        }
    }
    
    /**
     * Toggle dark mode on/off
     */
    function toggleDarkMode() {
        const html = document.documentElement;
        const isDark = html.classList.contains('dark');
        
        if (isDark) {
            html.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            html.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }
        
        // Trigger animation on the indicator if present
        const indicator = document.querySelector('#dark-mode-toggle #dark-mode-indicator');
        if (indicator) {
            indicator.style.transform = isDark ? 'rotate(0deg)' : 'rotate(180deg)';
        }
    }
    
    /**
     * Setup dark mode toggle listeners
     */
    function setupDarkModeToggle() {
        const toggleButtons = document.querySelectorAll('[data-dark-mode-toggle]');
        
        toggleButtons.forEach(button => {
            button.addEventListener('click', toggleDarkMode);
        });
    }
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initDarkMode();
            setupDarkModeToggle();
        });
    } else {
        initDarkMode();
        setupDarkModeToggle();
    }
})();
