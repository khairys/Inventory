{{-- Material Received - Confirmation Modal --}}
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-[60] flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
            <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2" id="confirmModalTitle">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Confirm Action
            </h3>
        </div>
        <div class="p-4">
            <p class="text-gray-700 text-sm leading-relaxed" id="confirmModalMessage">Are you sure you want to proceed?</p>
        </div>
        <div class="px-3 py-2 bg-gray-50 rounded-b-xl flex justify-end gap-2 border-t border-gray-200">
            <button class="px-4 py-1.5 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-xs font-medium transition-colors" onclick="closeConfirmModal()">Cancel</button>
            <button class="px-4 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors" id="confirmModalBtn" onclick="confirmModalAction()">Confirm</button>
        </div>
    </div>
</div>
