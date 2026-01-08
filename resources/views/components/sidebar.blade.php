{{-- Sidebar Component - Tailwind CSS Version (Matching Original Dashboard CSS) --}}
<nav class="w-64 flex-shrink-0 flex flex-col px-6 py-7 rounded-2xl shadow-xl" style="background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%);">
    <div class="mb-9 pb-5" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
        <h2 class="text-[1.75rem] font-bold text-white m-0">
            WMS<span class="text-blue-400 font-normal">Pro</span>
        </h2>
    </div>
    <ul class="flex-1 flex flex-col gap-1.5 p-0 m-0 list-none">
        <li>
            <a href="{{ route('dashboard') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('dashboard') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('material-received') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('material-received') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Material Received
            </a>
        </li>
        <li>
            <a href="{{ route('material-issued') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('material-issued') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Material Issued
            </a>
        </li>
        <li>
            <a href="{{ route('material-stock') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('material-stock') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Material Stock
            </a>
        </li>
    </ul>
    <div class="mt-auto">
        <button onclick="showLogoutModal()" 
           class="w-full block px-4 py-3.5 rounded-lg text-center text-[0.95rem] font-medium transition-all duration-300 no-underline text-red-300 hover:bg-red-500/35 hover:text-red-200 hover:border-red-500/50 cursor-pointer border" 
           style="background: rgba(239, 68, 68, 0.15); border-color: rgba(239, 68, 68, 0.3);">
            Logout
        </button>
    </div>
</nav>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all scale-95" onclick="event.stopPropagation()">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Logout</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Anda yakin ingin keluar?</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <p class="text-gray-600 text-sm mb-6">
                Anda akan keluar dari sistem dan harus login kembali untuk mengakses halaman ini.
            </p>
            <div class="flex gap-3">
                <button onclick="hideLogoutModal()" 
                        class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <a href="{{ route('logout') }}" 
                   class="flex-1 px-4 py-2.5 rounded-lg bg-red-600 text-white font-medium hover:bg-red-700 transition-colors text-center no-underline">
                    Ya, Logout
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function showLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    
    // Close on backdrop click
    modal.onclick = function(e) {
        if (e.target === modal) {
            hideLogoutModal();
        }
    };
    
    // Close on ESC key
    document.addEventListener('keydown', handleEscKey);
}

function hideLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
    document.removeEventListener('keydown', handleEscKey);
}

function handleEscKey(e) {
    if (e.key === 'Escape') {
        hideLogoutModal();
    }
}
</script>

