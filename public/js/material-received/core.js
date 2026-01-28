/**
 * Material Received - Core Module
 * Global variables, utilities, alerts, and notifications
 */

// Global state variables
let isEditMode = false;
let originalData = null;
let hasChanges = false;
let currentItems = [];
let selectedDocType = null;
let selectedItems = [];

/**
 * Custom Alert Modal (replaces browser alert)
 */
function customAlert(message, title = 'Information') {
    return new Promise(resolve => {
        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center';
        overlay.innerHTML = `
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 animate-fade-in">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full ${title === 'Error' ? 'bg-red-100' : title === 'Warning' ? 'bg-amber-100' : 'bg-blue-100'} flex items-center justify-center">
                        ${title === 'Error' 
                            ? '<svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'
                            : title === 'Warning'
                            ? '<svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
                            : '<svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                        }
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">${title}</h3>
                </div>
                <div class="px-6 py-5">
                    <p class="text-gray-600">${message}</p>
                </div>
                <div class="px-6 py-4 bg-gray-50 rounded-b-xl flex justify-end">
                    <button onclick="this.closest('.fixed').remove(); window._alertResolve && window._alertResolve()" 
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors text-sm">
                        OK
                    </button>
                </div>
            </div>
        `;
        window._alertResolve = resolve;
        document.body.appendChild(overlay);
        overlay.querySelector('button').focus();
    });
}

/**
 * Custom Confirm Modal (replaces browser confirm)
 */
function customConfirm(message, title = 'Confirm') {
    return new Promise(resolve => {
        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center';
        overlay.innerHTML = `
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 animate-fade-in">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">${title}</h3>
                </div>
                <div class="px-6 py-5">
                    <p class="text-gray-600">${message}</p>
                </div>
                <div class="px-6 py-4 bg-gray-50 rounded-b-xl flex justify-end gap-3">
                    <button id="cancelBtn" class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition-colors text-sm">
                        Cancel
                    </button>
                    <button id="confirmBtn" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors text-sm">
                        Confirm
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        overlay.querySelector('#cancelBtn').onclick = () => { overlay.remove(); resolve(false); };
        overlay.querySelector('#confirmBtn').onclick = () => { overlay.remove(); resolve(true); };
        overlay.querySelector('#confirmBtn').focus();
    });
}

/**
 * Show Confirm Modal (alternative style)
 */
function showConfirmModal(title, message, onConfirm, onCancel = null) {
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center';
    overlay.innerHTML = `
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 animate-fade-in">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">${title}</h3>
            </div>
            <div class="px-6 py-5">
                <p class="text-gray-600">${message}</p>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-xl flex justify-end gap-3">
                <button id="cancelBtn" class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition-colors text-sm">
                    Cancel
                </button>
                <button id="confirmBtn" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors text-sm">
                    Confirm
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    overlay.querySelector('#cancelBtn').onclick = () => { 
        overlay.remove(); 
        if (onCancel) onCancel();
    };
    overlay.querySelector('#confirmBtn').onclick = () => { 
        overlay.remove(); 
        if (onConfirm) onConfirm();
    };
    overlay.querySelector('#confirmBtn').focus();
}

/**
 * Show Loading Overlay
 */
function showLoadingOverlay(message = 'Processing...') {
    const existingOverlay = document.getElementById('loadingOverlay');
    if (existingOverlay) {
        existingOverlay.querySelector('span').textContent = message;
        return;
    }
    
    const overlay = document.createElement('div');
    overlay.id = 'loadingOverlay';
    overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-[9998] flex items-center justify-center';
    overlay.innerHTML = `
        <div class="bg-white rounded-xl shadow-2xl p-6 flex flex-col items-center gap-4">
            <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-gray-700 font-medium">${message}</span>
        </div>
    `;
    document.body.appendChild(overlay);
}

/**
 * Hide Loading Overlay
 */
function hideLoadingOverlay() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.remove();
}

/**
 * Show Notification Toast
 */
function showNotification(message, type = 'info') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-amber-500',
        info: 'bg-blue-500'
    };
    
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-[9999] ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in`;
    notification.innerHTML = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/**
 * Mark form as changed
 */
function markFormChanged() {
    hasChanges = true;
}

/**
 * Reset form change state
 */
function resetFormChangeState() {
    hasChanges = false;
}

// Export to global scope
window.MaterialReceived = window.MaterialReceived || {};
window.MaterialReceived.Core = {
    customAlert,
    customConfirm,
    showConfirmModal,
    showLoadingOverlay,
    hideLoadingOverlay,
    showNotification,
    markFormChanged,
    resetFormChangeState
};

// Also export functions directly for backward compatibility
window.customAlert = customAlert;
window.customConfirm = customConfirm;
window.showConfirmModal = showConfirmModal;
window.showLoadingOverlay = showLoadingOverlay;
window.hideLoadingOverlay = hideLoadingOverlay;
window.showNotification = showNotification;
window.markFormChanged = markFormChanged;
