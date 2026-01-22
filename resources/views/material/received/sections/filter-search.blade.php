<section id="filter-section" class="bg-white rounded-xl border border-gray-200 shadow-md flex-shrink-0">
    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
        <h4 class="text-sm font-semibold text-gray-800">Filter & Search</h4>
        <span class="text-xs text-gray-600">Period: <strong class="text-blue-600" id="activePeriodDisplay">{{ $periode ?? date('Ym') }}</strong></span>
    </div>
    <div class="p-2.5 sm:p-3">
        <form method="GET" action="{{ route('material.received.index') }}" class="flex flex-col gap-2">
            <!-- Mobile -->
            <div class="md:hidden flex flex-col gap-2">
                <div class="w-full">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No / Ref</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                        <input type="date" name="date_from" value="{{ $dateFrom }}" 
                               class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                        <input type="date" name="date_to" value="{{ $dateTo }}" 
                               class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>
            
            <!-- Desktop -->
            <div class="hidden md:flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No / Ref</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            <!-- Mobile Buttons -->
            <div class="md:hidden flex flex-col gap-1.5">
                <!-- Find & Period -->
                <div class="flex gap-1.5">
                    <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button type="button" id="btnPeriodMobile" class="btn-period flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Period
                    </button>
                </div>
                
<!-- New (Full Width) with Dropdown -->
            @if(can_perform_action(83, 'ADD'))
            <div class="relative w-full" id="newButtonWrapper" style="z-index: 40;">
                <button type="button" class="w-full px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="window.toggleReceivedDocTypeDropdown(event)">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> New
                </button>
                <div id="docTypeDropdown" class="doc-type-dropdown hidden absolute left-0 right-0 mt-2 bg-white border border-gray-200 shadow-lg" style="max-height: 380px; overflow-y: auto; z-index: 50;">
                    <!-- Dropdown content will be populated by JavaScript -->
                </div>
            </div>
                @else
                <button type="button" class="w-full px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> New (No Permission)
                </button>
                @endif
                
                <!-- Edit & To Excel -->
                <div class="flex gap-1.5">
                    @if(can_perform_action(83, 'EDIT'))
                    <button type="button" id="btnEditMobile" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1 disabled:opacity-50 disabled:cursor-not-allowed" onclick="editSelectedRow()" disabled>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                    </button>
                    @else
                    <button type="button" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Edit
                    </button>
                    @endif
                    
                    @if(can_perform_action(83, 'Print'))
                    <a href="{{ route('material.received.export', array_filter(['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo])) }}" 
                       class="flex-1 px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                    </a>
                    @else
                    <button type="button" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Export
                    </button>
                    @endif
                </div>
            </div>
            
            <!-- Desktop Buttons -->
            <div class="hidden md:flex flex-wrap gap-1.5 items-center">
                <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Find
                </button>
                
                <button type="button" id="btnPeriodDesktop" class="btn-period px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Period
                </button>
                
<!-- New Button with Dropdown -->
            @if(can_perform_action(83, 'ADD'))
            <div class="relative" id="newButtonWrapperDesktop" style="z-index: 50;">
                <button type="button" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="window.toggleReceivedDocTypeDropdown(event)">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New
                </button>
                <div id="docTypeDropdownDesktop" class="doc-type-dropdown hidden absolute left-0 mt-2 bg-white border border-gray-200 shadow-lg" style="min-width: 400px; max-height: 450px; overflow-y: auto; z-index: 9999;">
                    <!-- Dropdown content will be populated by JavaScript -->
                </div>
            </div>
                @else
                <button type="button" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    New
                </button>
                @endif
                
                @if(can_perform_action(83, 'EDIT'))
                <button type="button" id="btnEdit" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center gap-1 disabled:opacity-50 disabled:cursor-not-allowed" onclick="editSelectedRow()" disabled>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </button>
                @else
                <button type="button" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Edit
                </button>
                @endif
                
                @if(can_perform_action(83, 'Print'))
                <a href="{{ route('material.received.export', array_filter(['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo])) }}" 
                   class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    To Excel
                </a>
                @else
                <button type="button" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Export
                </button>
                @endif
            </div>
        </form>
    </div>
</section>

