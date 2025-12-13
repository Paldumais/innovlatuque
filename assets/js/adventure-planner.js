/**
 * Adventure Planner Functionality
 * @package InnovLaTuque_Thème
 */
(function() {
    'use strict';
    
    /**
     * Initialize adventure planner on DOM ready
     */
    function initAdventurePlanner() {
        const checkboxes = document.querySelectorAll('.adventure-checkbox');
        const planButton = document.getElementById('plan-adventure-btn');
        const seasonButtons = document.querySelectorAll('.season-btn');
        
        if (!planButton || checkboxes.length === 0) {
            return; // Exit if elements not found
        }
        
        /**
         * Update plan button state based on selections
         */
        function updateButton() {
            const checkedCount = document.querySelectorAll('.adventure-checkbox:checked').length;
            planButton.disabled = checkedCount === 0;
        }
        
        /**
         * Handle plan button click
         */
        function handlePlanClick() {
            const selected = Array.from(document.querySelectorAll('.adventure-checkbox:checked'))
                .map(cb => cb.value);
            const selectedSeason = document.querySelector('.season-btn.active')?.dataset.season;
            
            console.log('Selected activities:', selected);
            console.log('Selected season:', selectedSeason);
            
            // TODO: Implement actual functionality here
            // For now, we'll show a simple browser notification
            // In production, this should redirect to a planning page or show a modal
            if (selected.length > 0) {
                // Create a simple toast-like notification
                const message = 'Planification de votre aventure en cours...';
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('InnovLaTuque', { body: message });
                } else {
                    // Fallback to alert for now
                    alert(message);
                }
            }
        }
        
        /**
         * Handle season button click
         */
        function handleSeasonClick(event) {
            // Remove active class from all buttons
            seasonButtons.forEach(btn => {
                btn.classList.remove('active', 'border-emerald-500', 'dark:border-emerald-400', 'bg-emerald-50', 'dark:bg-emerald-900/20');
            });
            
            // Add active class to clicked button
            event.currentTarget.classList.add('active', 'border-emerald-500', 'dark:border-emerald-400', 'bg-emerald-50', 'dark:bg-emerald-900/20');
        }
        
        // Bind events
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateButton);
        });
        
        planButton.addEventListener('click', handlePlanClick);
        
        seasonButtons.forEach(btn => {
            btn.addEventListener('click', handleSeasonClick);
        });
    }
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAdventurePlanner);
    } else {
        initAdventurePlanner();
    }
})();
