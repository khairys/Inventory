<!-- Header -->
<header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
    <div class="flex justify-between items-start gap-3">
        <div class="flex-1 min-w-0">
            <h3 class="text-sm sm:text-base font-semibold text-gray-800 page-title">
                Material Stock Monitoring - IM MEI
            </h3>
            <p class="text-xs text-gray-500">Monitoring Posisi Stok Material - Inventory Management</p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <div class="hidden sm:flex flex-col items-end">
                <span class="text-sm font-semibold text-gray-800">{{ $user['NamaUser'] ?? 'User' }}</span>
               
            </div>
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-semibold shadow-md">
                {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
            </div>
        </div>
    </div>
</header>
