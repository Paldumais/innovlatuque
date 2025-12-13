/**
 * Modal Functionality
 * @package InnovLaTuque_Thème
 */
(function() {
    'use strict';
    
    const ModalModule = {
        modal: null,
        overlay: null,
        closeButtons: [],
        
        /**
         * Initialize modal functionality
         */
        init: function() {
            this.modal = document.getElementById('project-modal');
            this.overlay = this.modal?.querySelector('.modal-overlay');
            this.closeButtons = [
                document.getElementById('close-modal-btn'),
                document.getElementById('cancel-modal-btn')
            ].filter(Boolean);
            
            this.bindEvents();
        },
        
        /**
         * Bind event listeners
         */
        bindEvents: function() {
            if (!this.modal) return;
            
            // Open modal buttons
            document.querySelectorAll('.js-open-modal').forEach(btn => {
                btn.addEventListener('click', this.open.bind(this));
            });
            
            // Close modal buttons
            this.closeButtons.forEach(btn => {
                btn.addEventListener('click', this.close.bind(this));
            });
            
            // Close on overlay click
            if (this.overlay) {
                this.overlay.addEventListener('click', (e) => {
                    if (e.target === this.overlay) {
                        this.close();
                    }
                });
            }
            
            // Close on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen()) {
                    this.close();
                }
            });
        },
        
        /**
         * Open the modal
         */
        open: function() {
            if (!this.modal) return;
            
            this.modal.classList.remove('hidden');
            this.modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            
            // Focus first input in modal
            const firstInput = this.modal.querySelector('input, textarea');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
        },
        
        /**
         * Close the modal
         */
        close: function() {
            if (!this.modal) return;
            
            this.modal.classList.add('hidden');
            this.modal.classList.remove('flex');
            document.body.style.overflow = '';
        },
        
        /**
         * Check if modal is open
         */
        isOpen: function() {
            return this.modal && !this.modal.classList.contains('hidden');
        }
    };
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => ModalModule.init());
    } else {
        ModalModule.init();
    }
    
    // Expose to global scope for external access if needed
    window.InnovLaTuqueModal = ModalModule;
})();
