/**
 * Modal History Manager
 * Manages browser history for modals and detail views
 * Allows back button to close modals without navigating away from page
 */

(function(window) {
    'use strict';
    
    // Modal stack to track open modals
    const modalStack = [];
    let isDetailViewOpen = false;
    let historyInitialized = false;
    let detailViewCloseCallback = null;
    
    /**
     * Push modal state to browser history
     * @param {string} modalId - ID of the modal element
     * @param {string} modalType - Type: 'modal' or 'view'
     */
    function pushModalState(modalId, modalType = 'modal') {
        const state = {
            modalId: modalId,
            modalType: modalType,
            timestamp: Date.now()
        };
        
        // Push state without changing URL
        history.pushState(state, '', window.location.href);
        
        // Track in stack
        modalStack.push(modalId);
        
        if (modalType === 'view') {
            isDetailViewOpen = true;
        }
    }
    
    /**
     * Remove modal from stack
     * @param {string} modalId - ID of the modal to remove
     */
    function removeFromStack(modalId) {
        const index = modalStack.indexOf(modalId);
        if (index > -1) {
            modalStack.splice(index, 1);
        }
    }
    
    /**
     * Close modal by ID
     * @param {string} modalId - ID of the modal to close
     * @returns {boolean} - Whether modal was closed successfully
     */
    function closeModalById(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return false;
        
        // Special case for customAlert - call global closeCustomAlert function
        if (modalId === 'customAlert' && typeof window.closeCustomAlert === 'function') {
            window.closeCustomAlert(false); // false = user pressed back, not OK
            return true;
        }
        
        // Try to find registered close function
        const closeFunction = window[`close${capitalizeFirst(modalId)}`];
        if (typeof closeFunction === 'function') {
            closeFunction();
            return true;
        }
        
        // Fallback: direct close
        modal.style.display = 'none';
        if (modal.classList.contains('flex')) {
            modal.classList.remove('flex');
        }
        document.body.classList.remove('modal-open');
        
        removeFromStack(modalId);
        return true;
    }
    
    /**
     * Handle browser back button
     * @param {PopStateEvent} event - The popstate event
     */
    function handlePopState(event) {
        // Check if last item in stack is detailView
        if (modalStack.length > 0 && modalStack[modalStack.length - 1] === 'detailView') {
            modalStack.pop(); // Remove detailView from stack
            if (isDetailViewOpen && detailViewCloseCallback) {
                isDetailViewOpen = false;
                detailViewCloseCallback();
                return;
            }
        }
        
        // If there's a regular modal in the stack
        if (modalStack.length > 0) {
            const lastModal = modalStack.pop();
            closeModalById(lastModal);
            return;
        }
        
        // No modal/view to close - allow normal navigation
        // Browser will handle the navigation
    }
    
    /**
     * Initialize history management
     */
    function init() {
        if (historyInitialized) return;
        
        window.addEventListener('popstate', handlePopState);
        historyInitialized = true;
        
        // Set initial state
        history.replaceState({ page: 'main' }, '', window.location.href);
    }
    
    /**
     * Set callback for detail view close
     * @param {function} callback - Function to call when closing detail view
     */
    function setDetailViewCloseCallback(callback) {
        detailViewCloseCallback = callback;
    }
    
    /**
     * Mark detail view as open
     */
    function openDetailView() {
        // Push state to history
        const state = {
            modalId: 'detailView',
            modalType: 'view',
            timestamp: Date.now()
        };
        history.pushState(state, '', window.location.href);
        
        // Track in stack
        modalStack.push('detailView');
        isDetailViewOpen = true;
    }
    
    /**
     * Mark detail view as closed
     */
    function closeDetailView() {
        isDetailViewOpen = false;
        // Remove detailView from stack if exists
        const index = modalStack.indexOf('detailView');
        if (index > -1) {
            modalStack.splice(index, 1);
        }
    }
    
    /**
     * Capitalize first letter of string
     * @param {string} str - String to capitalize
     * @returns {string} - Capitalized string
     */
    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    /**
     * Check if user pressed back button (for confirmation dialogs)
     * @returns {boolean} - Whether back button was pressed
     */
    function wasBackButtonPressed() {
        return modalStack.length > 0 || isDetailViewOpen;
    }
    
    /**
     * When user cancels a confirmation, restore the state
     */
    function restoreState() {
        if (isDetailViewOpen) {
            // Push state to history - detail view is still open
            const state = {
                modalId: 'detailView',
                modalType: 'view',
                timestamp: Date.now()
            };
            history.pushState(state, '', window.location.href);
            
            // Add back to stack if not already there
            if (!modalStack.includes('detailView')) {
                modalStack.push('detailView');
            }
        }
    }
    
    // Export to window
    window.ModalHistoryManager = {
        init: init,
        pushModalState: pushModalState,
        removeFromStack: removeFromStack,
        closeModalById: closeModalById,
        setDetailViewCloseCallback: setDetailViewCloseCallback,
        openDetailView: openDetailView,
        closeDetailView: closeDetailView,
        wasBackButtonPressed: wasBackButtonPressed,
        restoreState: restoreState,
        // Expose for debugging
        getStack: () => [...modalStack],
        isDetailOpen: () => isDetailViewOpen
    };
    
    // Create shorter alias for convenience
    window.ModalHistory = window.ModalHistoryManager;
    
    // Auto-init if DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})(window);
