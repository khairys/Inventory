<!-- Filter & Search Card -->
<section class="bg-white rounded-xl border border-gray-200 shadow-md flex-shrink-0">
    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
        <h4 class="text-sm font-semibold text-gray-800">Filter & Search</h4>
    </div>
    <div class="p-2.5 sm:p-3">
        <div class="flex flex-col gap-2">
            <!-- Mobile -->
            <div class="md:hidden flex flex-col gap-2">
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                        <input type="date" id="dateFrom" value="{{ $dateFrom }}" 
                            class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                        <input type="date" id="dateTo" value="{{ $dateTo }}" 
                            class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="w-full">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                    <select id="department" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="ALL">ALL DEPARTMENT</option>
                        @if(count($departments ?? []) > 0)
                            @foreach($departments as $dept)
                                <option value="{{ $dept->Id }}" {{ $department == $dept->Id ? 'selected' : '' }}>
                                    {{ $dept->Department }} ({{ $dept->Initial }})
                                </option>
                            @endforeach
                        @else
                            <option value="" disabled>No departments found</option>
                        @endif
                    </select>
                </div>
            </div>
            
            <!-- TABLET & DESKTOP (≥768px) -->
            <div class="hidden md:flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                    <input type="date" id="dateFrom" value="{{ $dateFrom }}" 
                        class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                    <input type="date" id="dateTo" value="{{ $dateTo }}" 
                        class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                    <select id="department" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="ALL">ALL DEPARTMENT</option>
                        @if(count($departments ?? []) > 0)
                            @foreach($departments as $dept)
                                <option value="{{ $dept->Id }}" {{ $department == $dept->Id ? 'selected' : '' }}>
                                    {{ $dept->Department }} ({{ $dept->Initial }})
                                </option>
                            @endforeach
                        @else
                            <option value="" disabled>No departments found</option>
                        @endif
                    </select>
                </div>
            </div>
            
            <!-- Mobile Buttons -->
            <div class="md:hidden flex flex-col gap-1.5">
                <!-- Search Item -->
                <div class="w-full">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Search Item</label>
                    <input type="text" id="searchInputMobile" class="search-input-field w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Search by Item Code, Name, Category...">
                </div>
                
                <!-- Find & Clear -->
                <div class="flex gap-1.5">
                    <button onclick="doSearch()" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button onclick="clearSearch()" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium text-gray-700 transition-all duration-300 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Clear
                    </button>
                </div>
                
                <!-- To Excel (Full Width) -->
                @if(can_perform_action(85, 'Print'))
                <button onclick="exportExcel()" class="w-full px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                </button>
                @else
                <button onclick="showNotPermittedModal('You do not have permission to export data')" class="w-full px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> To Excel (No Permission)
                </button>
                @endif
            </div>
            
            <!-- Desktop Search -->
            <div class="hidden md:flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Search Item</label>
                    <input type="text" id="searchInputDesktop" class="search-input-field w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Search by Item Code, Name, Category...">
                </div>
            </div>
            
            <!-- Desktop Buttons -->
            <div class="hidden md:flex flex-wrap gap-1.5 items-center">
                <button onclick="doSearch()" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Find
                </button>
                
                <button onclick="clearSearch()" class="px-3 py-1.5 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium text-gray-700 transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Clear
                </button>
                
                @if(can_perform_action(85, 'Print'))
                <button onclick="exportExcel()" class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                </button>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Error Message -->
    <div class="error-message" id="errorMessage" style="display: none; margin: 0 12px 12px 12px;">
        <strong>Error:</strong> <span id="errorText"></span>
    </div>
    
    <!-- Filter Info Message -->
    <div id="filterInfoMessage" style="display: none; padding: 12px; margin: 0 12px 12px 12px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%); border-left: 4px solid #3b82f6; border-radius: 8px; color: #1e40af;">
        <strong>ℹ️ Info Filter:</strong> <span id="filterInfoText"></span>
    </div>
</section>
