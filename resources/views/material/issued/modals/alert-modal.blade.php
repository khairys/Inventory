    <!-- Modal Alert -->
    <div id="customAlert" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-3 sm:px-4 py-2 bg-gradient-to-r from-gray-600 to-gray-700 border-b border-gray-800">
                <h3 id="alertTitle" class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> Alert</h3>
            </div>
            <div class="p-4">
                <p id="alertMessage" class="text-gray-700 text-sm leading-relaxed"></p>
            </div>
            <div class="px-3 py-2 bg-gray-50 border-t border-gray-200 flex justify-end gap-2">
                <button id="alertBtnCancel" class="px-4 py-1.5 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 font-medium text-xs transition-colors" onclick="closeCustomAlert(false)" style="display: none;">Cancel</button>
                <button id="alertBtnOk" class="px-4 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 font-semibold text-xs transition-colors" onclick="closeCustomAlert(true)">OK</button>
            </div>
        </div>
    </div>

    <!-- Material Issued JavaScript -->
    <script src="{{ asset('js/material-issued.js') }}?v={{ time() }}"></script>
