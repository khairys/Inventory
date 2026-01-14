{{-- Komponen Sidebar/Navbar Responsif --}}
@php
    $user = Session::get('user');
    $userId = $user['UserId'] ?? null;
    $userModules = Session::get('user_modules', []);
    
    // Helper function to check if user has access to a module
    function hasModuleAccess($moduleId, $userModules, $userId) {
        // SuperAdmin always has access
        if ($userId == 1) return true;
        
        // Check if module exists with Choice=1
        $hasChoiceOne = false;
        foreach ($userModules as $module) {
            if ($module->Id == $moduleId && $module->Choice == 1) {
                $hasChoiceOne = true;
                break;
            }
        }
        
        // If user has explicit Choice=1, grant access
        if ($hasChoiceOne) {
            return true;
        }
        
        // IMPORTANT: Default behavior for compatibility with existing database
        // If NO modules have Choice=1 (database permissions not set up yet),
        // allow access to Material modules for all logged-in users
        // This matches the original application behavior
        $totalChoiceOne = 0;
        foreach ($userModules as $module) {
            if ($module->Choice == 1) {
                $totalChoiceOne++;
            }
        }
        
        // If user has NO permissions set (all Choice=0), allow Material access
        // This prevents breaking existing users when migrating from old system
        if ($totalChoiceOne == 0) {
            // Material modules: 6=Stock, 7=Received, 8=Issued
            if (in_array($moduleId, [6, 7, 8])) {
                return true;
            }
        }
        
        return false;
    }
    
    // Module IDs
    $canAccessReceived = hasModuleAccess(7, $userModules, $userId);
    $canAccessIssued = hasModuleAccess(8, $userModules, $userId);
    $canAccessStock = hasModuleAccess(6, $userModules, $userId);
@endphp

<nav id="desktopSidebar" class="hidden lg:flex w-64 flex-shrink-0 flex-col px-6 py-7 rounded-2xl shadow-xl h-full">
    <div class="mb-9 pb-5">
        <h2 class="text-[1.75rem] font-bold text-white m-0">
            IM<span class="text-blue-400 font-bold">MEI</span>
        </h2>
    </div>
    <ul class="flex-1 flex flex-col gap-1.5 p-0 m-0 list-none overflow-y-auto">
        <li>
            <a href="{{ route('dashboard') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('dashboard') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Dashboard
            </a>
        </li>
        
        @if($canAccessReceived)
        <li>
            <a href="{{ route('material.received.index') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('material.received.*') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Material Received
            </a>
        </li>
        @endif
        
        @if($canAccessIssued)
        <li>
            <a href="{{ route('material.issued.index') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('material.issued.*') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Material Issued
            </a>
        </li>
        @endif
        
        @if($canAccessStock)
        <li>
            <a href="{{ route('material.stock.index') }}" 
               class="block px-4 py-3.5 rounded-lg text-[0.95rem] font-medium transition-all duration-300 no-underline {{ Request::routeIs('material.stock.*') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-blue-500/15 hover:text-white' }}">
                Material Stock
            </a>
        </li>
        @endif
    </ul>
    <div class="mt-auto pt-4">
        <button onclick="showLogoutModal()" 
           class="logout-btn w-full block px-4 py-3.5 rounded-lg text-center text-[0.95rem] font-medium transition-all duration-300 no-underline text-red-300 hover:bg-red-500/35 hover:text-red-200 hover:border-red-500/50 cursor-pointer border">
            Logout
        </button>
    </div>
</nav>

<nav class="mobile-navbar lg:hidden fixed top-0 left-0 right-0 z-50 shadow-lg">
    <div class="flex items-center justify-between px-3 sm:px-4 py-2.5 sm:py-3">
        <div class="flex items-center gap-2 flex-shrink-0">
            <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-white m-0 whitespace-nowrap">
                IM<span class="text-blue-400 font-bold">MEI</span>
            </h2>
        </div>
        
        <!-- Menu Horizontal -->
        <ul class="hidden md:flex items-center gap-1 lg:gap-2 p-0 m-0 list-none flex-wrap justify-end ml-auto">
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="block px-2 lg:px-3 py-1.5 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 no-underline text-center leading-tight {{ Request::routeIs('dashboard') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Dashboard
                </a>
            </li>
            
            @if($canAccessReceived)
            <li>
                <a href="{{ route('material.received.index') }}" 
                   class="mobile-menu-item-text block px-2 lg:px-3 py-1.5 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 no-underline text-center leading-tight {{ Request::routeIs('material.received.*') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Material<br class="md:inline lg:hidden">Received
                </a>
            </li>
            @endif
            
            @if($canAccessIssued)
            <li>
                <a href="{{ route('material.issued.index') }}" 
                   class="mobile-menu-item-text block px-2 lg:px-3 py-1.5 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 no-underline text-center leading-tight {{ Request::routeIs('material.issued.*') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Material<br class="md:inline lg:hidden">Issued
                </a>
            </li>
            @endif
            
            @if($canAccessStock)
            <li>
                <a href="{{ route('material.stock.index') }}" 
                   class="mobile-menu-item-text block px-2 lg:px-3 py-1.5 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 no-underline text-center leading-tight {{ Request::routeIs('material.stock.*') ? 'bg-blue-500 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Material<br class="md:inline lg:hidden">Stock
                </a>
            </li>
            @endif
        </ul>
        
        <!-- Tombol Logout -->
        <button onclick="showLogoutModal()" 
                class="hidden md:block ml-4 px-2 lg:px-3 py-1.5 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 text-red-300 hover:bg-red-500/35 hover:text-red-200 cursor-pointer border border-red-500/30 hover:border-red-500/50 bg-red-500/10 flex-shrink-0">
            Logout
        </button>
        
        <!-- Hamburger Button -->
        <button id="mobileMenuToggle" class="md:hidden w-10 h-10 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-all flex-shrink-0">
            <svg id="menuIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg id="closeMenuIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobileMenuDropdown" class="md:hidden hidden border-t border-white/10">
        <ul class="flex flex-col p-0 m-0 list-none">
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="block px-4 py-3 text-sm font-medium transition-all duration-200 no-underline border-b border-white/5 {{ Request::routeIs('dashboard') ? 'bg-blue-500/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Dashboard
                </a>
            </li>
            
            @if($canAccessReceived)
            <li>
                <a href="{{ route('material.received.index') }}" 
                   class="block px-4 py-3 text-sm font-medium transition-all duration-200 no-underline border-b border-white/5 {{ Request::routeIs('material.received.*') ? 'bg-blue-500/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Material Received
                </a>
            </li>
            @endif
            
            @if($canAccessIssued)
            <li>
                <a href="{{ route('material.issued.index') }}" 
                   class="block px-4 py-3 text-sm font-medium transition-all duration-200 no-underline border-b border-white/5 {{ Request::routeIs('material.issued.*') ? 'bg-blue-500/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Material Issued
                </a>
            </li>
            @endif
            
            @if($canAccessStock)
            <li>
                <a href="{{ route('material.stock.index') }}" 
                   class="block px-4 py-3 text-sm font-medium transition-all duration-200 no-underline border-b border-white/5 {{ Request::routeIs('material.stock.*') ? 'bg-blue-500/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Material Stock
                </a>
            </li>
            @endif
            
            <li>
                <button onclick="showLogoutModal()" 
                   class="w-full text-left px-4 py-3 text-sm font-medium transition-all duration-200 no-underline text-red-300 hover:bg-red-500/20 hover:text-red-200 cursor-pointer border-0">
                    Logout
                </button>
            </li>
        </ul>
    </div>
</nav>

<!-- Modal Konfirmasi Logout -->
<div id="logoutModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] flex items-center justify-center p-4">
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
                <a href="{{ route('logout') }}" 
                   class="flex-1 px-3 py-2 rounded bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-colors text-center no-underline">
                    Yes, Logout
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
    
    // Tutup jika klik di luar modal
    modal.onclick = function(e) {
        if (e.target === modal) {
            hideLogoutModal();
        }
    };
    
    // Tutup dengan ESC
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

// Mobile Menu Toggle
const mobileMenuToggle = document.getElementById('mobileMenuToggle');
const mobileMenuDropdown = document.getElementById('mobileMenuDropdown');
const menuIcon = document.getElementById('menuIcon');
const closeMenuIcon = document.getElementById('closeMenuIcon');

if (mobileMenuToggle && mobileMenuDropdown) {
    mobileMenuToggle.addEventListener('click', function() {
        const isOpen = !mobileMenuDropdown.classList.contains('hidden');
        
        if (isOpen) {
            // Close menu
            mobileMenuDropdown.classList.add('hidden');
            menuIcon.classList.remove('hidden');
            closeMenuIcon.classList.add('hidden');
        } else {
            // Open menu
            mobileMenuDropdown.classList.remove('hidden');
            menuIcon.classList.add('hidden');
            closeMenuIcon.classList.remove('hidden');
        }
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!mobileMenuToggle.contains(e.target) && !mobileMenuDropdown.contains(e.target)) {
            mobileMenuDropdown.classList.add('hidden');
            menuIcon.classList.remove('hidden');
            closeMenuIcon.classList.add('hidden');
        }
    });
    
    // Close menu on window resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            mobileMenuDropdown.classList.add('hidden');
            menuIcon.classList.remove('hidden');
            closeMenuIcon.classList.add('hidden');
        }
    });
}
</script>

