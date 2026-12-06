{{-- Modal Konfirmasi Logout --}}
<div id="logoutModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" style="z-index: 10000;">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full" onclick="event.stopPropagation()">
        <div class="px-4 py-3 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
            <h3 class="text-base font-semibold text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout Confirmation
            </h3>
        </div>
        
        <div class="p-4">
            <p class="text-gray-700 text-sm mb-4">
                Are you sure you want to logout from the system?
            </p>
            <div class="flex gap-2">
                <button onclick="hideLogoutModal()" 
                        class="flex-1 px-3 py-2 rounded border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1 m-0">
                   @csrf
                   <button type="submit" class="w-full px-3 py-2 rounded bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-colors text-center">
                       Yes, Logout
                   </button>
                </form>
            </div>
        </div>
    </div>
</div>
