{{-- Modal Not Permitted - Dialog untuk akses yang tidak diizinkan --}}
<div id="modalNotPermitted" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center" style="z-index: 10100;">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 transform transition-all">
        {{-- Header --}}
        <div class="bg-red-500 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <h3 class="text-lg font-semibold">Access Denied</h3>
            </div>
            <button id="btnCloseNotPermitted" class="text-white hover:text-gray-200 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-8">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <svg class="h-10 w-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Permission Required</h4>
                <p id="notPermittedMessage" class="text-gray-600 mb-1">
                    You don't have permission to perform this action.
                </p>
                <p class="text-sm text-gray-500">
                    Please contact your administrator if you need access.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 rounded-b-lg flex justify-end">
            <button id="btnOkNotPermitted" class="bg-red-500 hover:bg-red-600 text-white font-medium px-6 py-2 rounded-lg transition-colors">
                OK, I Understand
            </button>
        </div>
    </div>
</div>

<script>
// Global function untuk show modal
window.showNotPermittedModal = function(message = null) {
    const modal = document.getElementById('modalNotPermitted');
    const messageEl = document.getElementById('notPermittedMessage');
    
    if (message) {
        messageEl.textContent = message;
    } else {
        messageEl.textContent = "You don't have permission to perform this action.";
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
};

// Global function untuk hide modal
window.hideNotPermittedModal = function() {
    const modal = document.getElementById('modalNotPermitted');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto';
};

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const btnClose = document.getElementById('btnCloseNotPermitted');
    const btnOk = document.getElementById('btnOkNotPermitted');
    const modal = document.getElementById('modalNotPermitted');
    
    if (btnClose) {
        btnClose.addEventListener('click', hideNotPermittedModal);
    }
    
    if (btnOk) {
        btnOk.addEventListener('click', hideNotPermittedModal);
    }
    
    // Close on outside click
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideNotPermittedModal();
            }
        });
    }
    
    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            hideNotPermittedModal();
        }
    });
});
</script>
