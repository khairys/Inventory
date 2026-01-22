<!-- Modal Period -->
<div id="periodModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden border border-gray-200 animate-fade-in" style="max-height: 90vh; display: flex; flex-direction: column;">
        <!-- Header  -->
        <div class="px-5 py-3 bg-gradient-to-r from-gray-600 to-gray-700 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Select Period</h3>
                        <p class="text-xs text-gray-200">Current Period: <span id="currentPeriodDisplay" class="font-medium text-white">{{ $periode ?? date('Ym') }}</span></p>
                    </div>
                </div>
                <button onclick="closePeriodModal()" class="w-7 h-7 rounded-lg bg-white bg-opacity-20 hover:bg-opacity-30 transition-all duration-200 flex items-center justify-center group">
                    <svg class="w-4 h-4 text-white group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Search Bar  -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="periodSearch" 
                        placeholder="Search period..." 
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        onkeypress="if(event.key === 'Enter') searchPeriods()">
                </div>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 active:scale-95 transition-all duration-200 flex items-center gap-2" onclick="searchPeriods()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Find
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 active:scale-95 transition-all duration-200 flex items-center gap-2" onclick="clearPeriodSearch()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Clear
                </button>
            </div>
        </div>
        
        <!-- Table dengan design modern -->
        <div class="flex-1 overflow-hidden px-6 pb-6 pt-4" style="min-height: 400px;">
            <div class="h-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-sm" style="max-height: calc(90vh - 240px);">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 sticky top-0 shadow-sm">
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors border-r border-gray-200" onclick="sortPeriods('JournalPeriod')">
                                <div class="flex items-center justify-between group">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        Journal Period
                                    </span>
                                    <span class="sort-indicator text-gray-400 group-hover:text-blue-600 transition-colors" data-column="JournalPeriod">↕</span>
                                </div>
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors border-r border-gray-200" onclick="sortPeriods('PeriodCode')">
                                <div class="flex items-center justify-between group">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                        </svg>
                                        Period Code
                                    </span>
                                    <span class="sort-indicator text-blue-600 font-bold group-hover:text-blue-700 transition-colors" data-column="PeriodCode">↓</span>
                                </div>
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors" onclick="sortPeriods('Posted')">
                                <div class="flex items-center justify-between group">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Posted
                                    </span>
                                    <span class="sort-indicator text-gray-400 group-hover:text-blue-600 transition-colors" data-column="Posted">↕</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="periodTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="3" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="w-12 h-12 text-gray-300 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-gray-400 text-sm">Loading periods...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 0.2s ease-out;
    }
    
    #periodTableBody tr {
        transition: all 0.15s ease;
    }
    
    #periodTableBody tr:hover {
        background-color: #f0f9ff;
        transform: scale(1.001);
    }
    
    #periodTableBody tr.selected-period {
        background-color: #dbeafe;
        border-left: 3px solid #2563eb;
    }
    
    /* Always show delete button with consistent style */
    .delete-btn {
        opacity: 1 !important;
    }
    
    /* Row hover effect */
    #itemTableBody tr.group:hover {
        background-color: #eff6ff !important;
    }
</style>
