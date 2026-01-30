<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Received - IM MEI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Pra-koneksi ke CDN -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-received.css') }}?v={{ time() }}">
    
    <!-- Konfigurasi Routes dan Data untuk JavaScript -->
    <script>
        window.APP_ROUTES = {
            materialReceivedIndex: '{{ route("material.received.index") }}',
            materialReceivedShow: '{{ route("material.received.show", ["docNo" => "__ID__"]) }}'.replace('/__ID__', ''),
            materialReceivedDetails: '{{ route("material.received.details", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
            materialReceivedUpdateDetails: '{{ route("material.received.update-details") }}',
            materialReceivedExport: '{{ route("material.received.export") }}',
            materialReceivedDepartments: '{{ route("material.received.departments") }}',
            materialReceivedDocumentSeries: '{{ route("material.received.document-series") }}',
            materialReceivedSearchItems: '{{ route("material.received.search-items") }}',
            materialReceivedGenerateDocNo: '{{ route("material.received.generate-docno") }}',
            materialReceivedSuppliers: '{{ route("material.received.suppliers") }}',
            materialReceivedGetItemPOPR: '{{ route("material.received.get-item-popr") }}',
            materialReceivedPeriods: '{{ route("material.received.periods") }}',
            materialReceivedSavePeriod: '{{ route("material.received.save-period") }}',
            materialReceivedStore: '{{ route("material.received.store") }}',
            materialReceivedUpdate: '{{ route("material.received.update", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
            materialReceivedTransactionLog: '{{ route("material.received.transaction-log", ["trxUid" => "__ID__"]) }}',
            materialReceivedActionPrint: '{{ route("material.received.action.print", ["trxUid" => "__TRXUID__"]) }}',
            materialReceivedActionAppDept: '{{ route("material.received.action.app-dept", ["trxUid" => "__TRXUID__"]) }}',
            // Dynamic Actions & Approval Routes
            materialReceivedAvailableActions: '{{ route("material.received.available-actions") }}',
            materialReceivedApprove: '{{ route("material.received.approve", ["trxUid" => "__TRXUID__"]) }}',
            materialReceivedApprovalHistory: '{{ route("material.received.approval-history", ["trxUid" => "__TRXUID__"]) }}'
        };
        
        // Data dari server
        window.APP_DATA = {
            periode: {{ $periode ?? 'null' }},
            currentPeriode: '{{ $periode ?? date("Ym") }}'
        };
    </script>
</head>
<body class="bg-linear-to-br from-gray-100 via-gray-50 to-blue-50">

    <!-- Wrapper -->
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <!-- Main content -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2.5 sm:py-3 shadow-md shrink-0">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <div class="flex-1 min-w-0 max-w-[60%] sm:max-w-none">
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800 page-title truncate">
                            Material Received - IM MEI
                        </h3>
                        <p class="text-xs text-gray-500 truncate">Penerimaan Material Masuk - Inventory Management</p>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0 min-w-[150px]">
                        <div class="hidden sm:flex flex-col items-end min-w-0">
                            <span class="text-sm font-semibold text-gray-800 truncate max-w-[150px]">{{ $user['NamaUser'] ?? 'User' }}</span>
                            <span class="text-xs text-gray-500 truncate max-w-[150px]">{{ $user['DeptName'] ?? 'No Department' }}</span>
                        </div>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-linear-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs sm:text-sm font-semibold shadow-md shrink-0">
                            {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">
                
                <!-- Bagian Filter & Pencarian -->
                <section id="filter-section" class="bg-white rounded-xl border border-gray-200 shadow-md shrink-0">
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

                <!-- List View Wrapper -->
                <div id="view-list" class="flex flex-col gap-2 flex-1" style="min-height: 0;">
                <!-- Bagian Tabel Data -->
                <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable">
                    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between shrink-0">
                        <h4 class="text-sm font-semibold text-gray-800">Item Received List</h4>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-600">Period: <strong class="text-blue-600">{{ $periode }}</strong></span>
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">{{ count($receivedItems) }} Records</span>
                        </div>
                    </div>
                    <div class="table-wrapper-scroll">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-100 sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 50px;">Actions</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 40px;"></th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Doc Series</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Doc Num</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Doc References</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Remark</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Created By</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Created Date</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Payment Due</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Vendor</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receivedItems as $item)
                                <tr class="hover:bg-gray-50 border-b border-gray-100 cursor-pointer transition-colors row-selectable" 
                                    id="row-{{ $item->TRX_UID }}"
                                    data-trx-uid="{{ $item->TRX_UID }}" 
                                    data-docno="{{ $item->DocNo }}"
                                    data-status="{{ $item->DataStatus }}"
                                    data-dept-from="{{ $item->DeptIdFrom ?? '' }}"
                                    onclick="selectRow('{{ $item->TRX_UID }}', '{{ $item->DocNo }}', '{{ $item->DataStatus }}')"
                                    ondblclick="openDetailWithStatusCheck('{{ $item->DocNo }}', '{{ $item->DataStatus }}')">
                                    <td class="px-2 py-1.5 text-center relative">
                                        <div class="action-dropdown-container inline-block">
                                            <button class="action-btn w-6 h-6 flex items-center justify-center text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors mx-auto" onclick="event.stopPropagation(); toggleActionDropdown(this, '{{ $item->TRX_UID }}')" title="Actions">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                </svg>
                                            </button>
                                            <div class="action-dropdown hidden absolute left-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50" onclick="event.stopPropagation()">
                                                <div class="py-1">
                                                    <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('appCEO', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                                        <span class="flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            AppCEO
                                                        </span>
                                                    </a>
                                                    <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('openDoc', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                                        <span class="flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                            Open Doc
                                                        </span>
                                                    </a>
                                                    <a href="#" class="block px-4 py-2 text-xs text-red-600 hover:bg-red-50 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('cancel', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                                        <span class="flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                            Cancel
                                                        </span>
                                                    </a>
                                                    <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('appDept', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                                        <span class="flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            AppDept
                                                        </span>
                                                    </a>
                                                    <!-- Approve Inter-Warehouse -->
                                                    @if(isset($item->DeptIdFrom) && !empty($item->DeptIdFrom) && $item->LastDocStatus == 1)
                                                    <a href="#" class="block px-4 py-2 text-xs text-green-600 hover:bg-green-50 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('approve', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                                        <span class="flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            Approve
                                                        </span>
                                                    </a>
                                                    @endif
                                                    <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('print', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                                        <span class="flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                            Print
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-2 py-1.5 text-center">
                                        <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="event.stopPropagation(); toggleDetails('{{ $item->TRX_UID }}')">
                                            <span class="icon-expand">?</span>
                                        </button>
                                    </td>
                                    <td class="px-2 py-1.5 text-center text-gray-700">{{ date('d/m/Y', strtotime($item->TRX_Date)) }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden md:table-cell">{{ $item->DocSeriesName ?? 'N/A' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DocNum ?? '-' }}</td>
                                    <td class="px-2 py-1.5 text-center">
                                        <span class="font-semibold text-blue-600">{{ $item->DocNo }}</span>
                                    </td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->RefNumber }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptFrom ?? 'N/A' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptTo ?? 'OFFICE' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->Remarks ?? '' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->Operator ?? 'N/A' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->CreatedDate ? date('d/m/Y', strtotime($item->CreatedDate)) : '-' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->PaymentDue ? date('d/m/Y', strtotime($item->PaymentDue)) : '-' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->BPName ?? '-' }}</td>
                                    <td class="px-2 py-1.5 text-center">
                                        @php
                                            $statusText = $item->DataStatus ?? 'Unknown';
                                            
                                            // Map status berdasarkan LastDocStatus (berdasarkan data database)
                                            // 1 = Open Data (hijau), 3 = Dept Verified (biru)
                                            if ($item->LastDocStatus == 1) {
                                                $statusConfig = ['class' => 'bg-green-100 text-green-800 border-green-200', 'text' => 'Open Data'];
                                            } elseif ($item->LastDocStatus == 3) {
                                                $statusConfig = ['class' => 'bg-blue-100 text-blue-800 border-blue-200', 'text' => 'Dept Verified'];
                                            } else {
                                                // Fallback untuk status lain yang tidak diketahui
                                                $statusConfig = ['class' => 'bg-gray-100 text-gray-800 border-gray-200', 'text' => $statusText];
                                            }
                                        @endphp
                                        <span class="status-badge inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusConfig['class'] }} cursor-pointer" 
                                              onclick="event.stopPropagation(); showTransactionLog('{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                                            {{ $statusConfig['text'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="detail-row" id="detail-{{ $item->TRX_UID }}" style="display: none;">
                                    <td colspan="15" class="px-0 py-0">
                                        <div class="detail-container bg-gray-50 px-2 py-2 border-t border-gray-200">
                                            <div class="loading-spinner flex flex-col items-center justify-center py-4">
                                                <svg class="animate-spin h-8 w-8 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <p class="mt-2 text-xs text-gray-600 font-medium">Loading details...</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-12">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                            <p class="text-gray-600 font-medium text-base mb-2">No Material Received</p>
                                            <p class="text-gray-400 text-sm">No data found for period <strong class="text-blue-600">{{ $periode }}</strong> ({{ $periodeName }})</p>
                                            <p class="text-gray-400 text-xs mt-2">Try selecting a different period or date range</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
                </div>
                <!-- End List View Wrapper -->

                <!-- Form Edit -->
                <section id="view-detail" class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
                    <!-- Toolbar -->
                    <div class="border-b border-gray-200 p-2.5 sm:p-3 bg-gray-50 shrink-0">
                        <div class="flex flex-wrap gap-1.5">
                            <button class="px-3 py-1.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="handleBack()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                            </button>
                            
                            @if(can_perform_action(83, 'EXPORT'))
                            <a id="btnExcelDetail" href="{{ route('material.received.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                               class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>To Excel</span>
                            </a>
                            @else
                            <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> <span>Export</span>
                            </button>
                            @endif
                            
                            <!-- Save & Cancel Buttons -->
                            <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleSave()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save</span>
                            </button>
                            <button class="px-3 py-1.5 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleCancel()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                            </button>
                        </div>
                    </div>

                    <!-- Badge Status -->
                    <div class="px-3 py-1.5 bg-gray-50 border-b border-gray-200 shrink-0 flex items-center justify-between gap-2">
                        <span id="statusBadge" class="inline-block px-2.5 py-1 bg-emerald-100 text-emerald-700 border border-emerald-300 rounded text-xs font-semibold">Status: Open Data</span>
                        <div id="docTypeInfo" class="shrink-0"></div>
                    </div>

                    <!-- Konten Form -->
                    <div class="flex-1 overflow-y-auto scrollbar-thin px-3 py-2.5">
                        <!-- Field Form -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Doc No:</label>
                                <input type="text" id="docNoInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled readonly>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Doc Date:</label>
                                <input type="date" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" value="">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
                                <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-gray-700 text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">- Pilih Dept -</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">To Dept:</label>
                                <select id="toDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">- Pilih Dept -</option>
                                </select>
                            </div>

                            <div class="lg:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Ref No:</label>
                                <div class="flex gap-1.5">
                                    <input type="text" id="refNumberInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer hover:bg-blue-50" placeholder="Click to search and select from PO/PR documents" readonly onclick="openItemPOPRLookup()" title="Click to open PO/PR lookup">
                                    <button type="button" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openItemPOPRLookup()" title="Search and select items from PO/PR">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-xs font-semibold text-gray-700">Detail Items</h4>
                                <!-- Add Items button removed - modal moved to Ref No search button -->
                            </div>
                            <div class="overflow-x-auto rounded-lg border border-gray-300 bg-white shadow-sm">
                                <table class="w-full text-xs border-collapse">
                                    <thead class="bg-gray-50">
                                        <tr class="border-b border-gray-300">
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">+</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">X</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-30">PO No</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-30">Item Code</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-50">Item Name</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-25">Brand</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Received Qty</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Receive Remain</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit Received</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-37.5">Item Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemTableBody" class="divide-y divide-gray-200">
                                        <!-- Items will be populated dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Bagian Remark -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Remark:</label>
                            <textarea id="remarkTextarea" placeholder="Enter remark for this document..." class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 resize-none" rows="3"></textarea>
                        
                        </div>
                    </div>
                </section>

            </div>

            @include('components.footer')

        </main>
    </div>

    <!-- Modal Item POPR Selection -->
    <div id="itemPOPRModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-7xl max-h-[90vh] flex flex-col">
            <div class="px-4 py-3 border-b border-gray-300 bg-linear-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        Item PO/PR Selection
                    </h3>
                    <button onclick="closeItemPOPRLookup()" class="text-white hover:text-gray-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="itemPOPRSearch" placeholder="Enter text to search..." class="flex-1 min-w-50 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterItemPOPR()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearItemPOPRSearch()">Clear</button>
                    <button id="btnToggleSelectAllItemPOPR" class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="toggleSelectAllItemPOPR()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> <span id="btnToggleSelectAllItemPOPRText">Choice All</span>
                    </button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="itemPOPRTable" class="text-xs" style="width: max-content; min-width: 100%;">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 60px;">Select</th>
                                <th onclick="sortItemPOPRTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Item Code ??</th>
                                <th onclick="sortItemPOPRTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 250px;">Item Name ??</th>
                                <th onclick="sortItemPOPRTable(3)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Brand ??</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Add Spec</th>
                                <th onclick="sortItemPOPRTable(5)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Qty PO ??</th>
                                <th onclick="sortItemPOPRTable(6)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Qty Received ??</th>
                                <th onclick="sortItemPOPRTable(7)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Outstanding ??</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Unit</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Vendor</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Doc Purchase</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Item Remarks</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Currency</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Price</th>
                            </tr>
                        </thead>
                        <tbody id="itemPOPRTableBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="14" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading item data...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-3 py-2 bg-gray-50 mt-2">
                    <div class="flex justify-between items-center mb-2">
                        <span id="itemPOPRSelectedCount" class="text-xs font-medium text-gray-700">Selected: <strong class="text-blue-500">0</strong> items</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5 justify-end">
                        <button class="px-4 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 font-semibold text-xs transition-colors flex items-center gap-1 shadow-sm" onclick="addSelectedItemPOPR()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK
                        </button>
                        <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm" onclick="exportItemPOPRToExcel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                        </button>
                        <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeItemPOPRLookup()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Item -->
    <div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-linear-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg> Item Selection for Received</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="itemSearch" placeholder="Search item code or name..." class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="searchItems()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                        Find
                    </button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeItemModal()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Brand</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                            </tr>
                        </thead>
                        <tbody id="itemModalBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Search for items...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Supplier -->
    <div id="supplierModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-linear-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> Supplier Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="supplierSearch" placeholder="Search supplier..." class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="searchSuppliers()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                        Find
                    </button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeSupplierModal()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Code</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Supplier Name</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Address</th>
                            </tr>
                        </thead>
                        <tbody id="supplierModalBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-400">Loading suppliers...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Lookup Modal (Ref No Lookup) -->
    <div id="itemLookupModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[90vh] flex flex-col">
            <!-- Header -->
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-linear-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <span id="itemLookupTitle">Find dan choice Item Goods for Document : Loading...</span>
                </h3>
            </div>
            
            
            <!-- Search Bar -->
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input 
                        type="text" 
                        id="itemLookupSearch" 
                        placeholder="Enter text to search..." 
                        class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                        onkeypress="if(event.key === 'Enter') searchItemsLookup()">
                    <button 
                        class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1"
                        onclick="searchItemsLookup()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                        Find
                    </button>
                    <button 
                        class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-xs font-medium transition-colors flex items-center gap-1"
                        onclick="clearItemLookupSearch()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Clear
                    </button>
                    <button 
                        class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1"
                        onclick="choiceAllItems()">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Choice All
                    </button>
                </div>
            
                <!-- Table Content -->
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Choice</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700">Item Name</th>
                            </tr>
                        </thead>
                        <tbody id="itemLookupBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-400">Loading items...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            
                
                <!-- Footer with counter and buttons -->
                <div class="flex flex-wrap items-center justify-between gap-2 mt-3 pt-3 border-t border-gray-200">
                    <div class="flex items-center gap-2 px-2 py-1 bg-white border border-gray-300 rounded text-xs">
                        <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span class="text-gray-600">Selected:</span>
                        <span id="itemLookupCounter" class="font-semibold text-blue-600">0</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <button 
                            class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1"
                            onclick="confirmItemSelection()">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            OK
                        </button>
                        <button 
                            class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1"
                            onclick="exportItemsToExcel()">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            To Excel
                        </button>
                        <button 
                            class="px-3 py-1.5 bg-purple-600 text-white rounded hover:bg-purple-700 text-xs font-medium transition-colors flex items-center gap-1"
                            onclick="showAttachments()">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a3 3 0 00-3 3v4a5 5 0 0010 0V7a1 1 0 112 0v4a7 7 0 11-14 0V7a5 5 0 0110 0v4a3 3 0 11-6 0V7a1 1 0 012 0v4a1 1 0 102 0V7a3 3 0 00-3-3z" clip-rule="evenodd"/>
                            </svg>
                            Attachment Show
                        </button>
                        <button 
                            class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1"
                            onclick="closeItemLookupModal()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-linear-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2" id="confirmModalTitle"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Confirm Action</h3>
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

    <!-- Custom Alert Modal (Same as Material Issued) -->
    <div id="customAlert" class="fixed inset-0 bg-black bg-opacity-50 z-9999 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-3 sm:px-4 py-2 bg-linear-to-r from-gray-600 to-gray-700 border-b border-gray-800">
                <h3 id="alertTitle" class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Alert
                </h3>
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

    <!-- Modal Period -->
    <div id="periodModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden animate-fade-in" style="max-height: 90vh; display: flex; flex-direction: column;">
            <!-- Header  -->
            <div class="px-5 py-3 bg-linear-to-r from-gray-600 to-gray-700 border-b border-gray-200">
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
                        <thead class="bg-linear-to-r from-gray-50 to-gray-100 sticky top-0 shadow-sm">
                            <tr class="border-b border-gray-200">
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors border-r border-gray-200" onclick="sortPeriods('JournalPeriod')">
                                    <div class="flex items-center justify-between group">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            Journal Period
                                        </span>
                                        <span class="sort-indicator text-gray-400 group-hover:text-blue-600 transition-colors" data-column="JournalPeriod">?</span>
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
                                        <span class="sort-indicator text-blue-600 font-bold group-hover:text-blue-700 transition-colors" data-column="PeriodCode">?</span>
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
                                        <span class="sort-indicator text-gray-400 group-hover:text-blue-600 transition-colors" data-column="Posted">?</span>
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

    <!-- Modal Transaction Log Status -->
    <div id="transactionLogModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in" style="max-height: 70vh; display: flex; flex-direction: column;">
            <!-- Header -->
            <div class="px-4 py-3 bg-linear-to-r from-gray-600 to-gray-700 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-white">Here the TRX Log Status :</h3>
                    </div>
                    <button onclick="closeTransactionLogModal()" class="w-7 h-7 rounded-lg bg-white bg-opacity-20 hover:bg-opacity-30 transition-all duration-200 flex items-center justify-center group">
                        <svg class="w-4 h-4 text-white group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="logSearchInput" 
                            placeholder="Enter text to search..." 
                            class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onkeypress="if(event.key === 'Enter') searchTransactionLog()">
                    </div>
                    <button onclick="searchTransactionLog()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 active:scale-95 transition-all duration-200">
                        Find
                    </button>
                    <button onclick="clearLogSearch()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 active:scale-95 transition-all duration-200">
                        Clear
                    </button>
                    <button onclick="closeTransactionLogModal()" class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm font-medium hover:bg-red-600 active:scale-95 transition-all duration-200">
                        Close
                    </button>
                </div>
            </div>

            <!-- Table Content -->
            <div class="flex-1 overflow-hidden px-4 pb-4 pt-3">
                <div class="h-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-sm">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Action What</th>
                                <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200">Action Date</th>
                                <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200">Action By</th>
                            </tr>
                        </thead>
                        <tbody id="transactionLogBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Loading transaction log...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Material Received JavaScript -->
    <script src="{{ asset('js/material-received.js') }}?v={{ time() }}"></script>
    
    <!-- Action Dropdown Styles & Script -->
    <style>
        .action-dropdown-container {
            position: relative;
        }
        
        .action-dropdown {
            min-width: 160px;
            animation: dropdownFadeIn 0.15s ease-out;
        }
        
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .action-dropdown a:first-child {
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        
        .action-dropdown a:last-child {
            border-bottom-left-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
        }
    </style>
    
    <script>
        // Custom Alert & Confirm Functions - Using window to avoid redeclaration
        window.alertCallback = window.alertCallback || null;
        
        window.customAlert = function(message, title = 'Alert') {
            return new Promise((resolve) => {
                document.getElementById('alertTitle').innerHTML = `
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    ${title}
                `;
                document.getElementById('alertMessage').innerHTML = message;
                document.getElementById('alertBtnCancel').style.display = 'none';
                document.getElementById('alertBtnOk').textContent = 'OK';
                document.getElementById('customAlert').style.display = 'flex';
                document.body.classList.add('modal-open');
                window.alertCallback = () => {
                    resolve(true);
                };
            });
        };

        window.customConfirm = function(message, title = 'Confirmation') {
            return new Promise((resolve) => {
                document.getElementById('alertTitle').innerHTML = `
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    ${title}
                `;
                document.getElementById('alertMessage').innerHTML = message;
                document.getElementById('alertBtnCancel').style.display = 'inline-block';
                document.getElementById('alertBtnOk').textContent = 'Yes';
                document.getElementById('customAlert').style.display = 'flex';
                document.body.classList.add('modal-open');
                window.alertCallback = (result) => {
                    resolve(result);
                };
            });
        };

        window.closeCustomAlert = function(result) {
            document.getElementById('customAlert').style.display = 'none';
            document.body.classList.remove('modal-open');
            if (window.alertCallback) {
                window.alertCallback(result);
                window.alertCallback = null;
            }
        };
        
        // Toggle Action Dropdown
        window.toggleActionDropdown = function(button, trxUid) {
            const dropdown = button.nextElementSibling;
            const allDropdowns = document.querySelectorAll('.action-dropdown');
            
            // Close all other dropdowns
            allDropdowns.forEach(dd => {
                if (dd !== dropdown) {
                    dd.classList.add('hidden');
                }
            });
            
            // Toggle current dropdown
            dropdown.classList.toggle('hidden');
            
            // Load dynamic actions when dropdown opens
            if (!dropdown.classList.contains('hidden')) {
                // Get document status from row data
                const row = document.getElementById('row-' + trxUid);
                const docStatus = row ? (row.dataset.status || 1) : 1;
                
                // Check and apply dynamic actions
                checkAndApplyDynamicActions(docStatus, trxUid);
            }
        };
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.action-dropdown-container')) {
                const allDropdowns = document.querySelectorAll('.action-dropdown');
                allDropdowns.forEach(dd => dd.classList.add('hidden'));
            }
        });
        
        // Handle action clicks
        window.handleAction = function(action, trxUid, docNo) {
            // Close dropdown
            const allDropdowns = document.querySelectorAll('.action-dropdown');
            allDropdowns.forEach(dd => dd.classList.add('hidden'));
            
            switch(action) {
                case 'appCEO':
                    handleAppCEO(trxUid, docNo);
                    break;
                case 'openDoc':
                    // Open document (not implemented yet)
                    customAlert('Open Doc feature will be implemented soon.', 'Feature Not Available');
                    break;
                case 'cancel':
                    // Just close dropdown - no action needed
                    break;
                case 'appDept':
                    handleAppDept(trxUid, docNo);
                    break;
                case 'approve':
                    handleApprove(trxUid, docNo);
                    break;
                case 'print':
                    handlePrint(trxUid, docNo);
                    break;
                case 'open':
                    // Open document detail
                    if (typeof openDetailWithStatusCheck === 'function') {
                        openDetailWithStatusCheck(docNo, 'Open Data');
                    } else {
                        window.location.href = window.APP_ROUTES.materialReceivedShow.replace('__ID__', docNo);
                    }
                    break;
                default:
                    break;
            }
        };

        // Handle Print Action
        window.handlePrint = async function(trxUid, docNo) {
            const confirmed = await customConfirm(`Print document ${docNo}?`, 'Print Document');
            if (!confirmed) return;

            const url = window.APP_ROUTES.materialReceivedActionPrint.replace('__TRXUID__', trxUid);
            
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    await customAlert(`Server returned an invalid response.<br><br>Status: ${response.status}`, 'Error');
                    return;
                }

                const data = await response.json();
                
                if (data.success) {
                    // Trigger browser print dialog
                    setTimeout(() => {
                        window.print();
                    }, 100);
                    
                    // Reload page to show updated status after printing
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    await customAlert('Error: ' + data.message, 'Error');
                }
            } catch (error) {
                console.error('Fetch error:', error);
                await customAlert('An error occurred while printing the document:<br>' + error.message, 'Error');
            }
        };

        // Handle App Dept Action
        window.handleAppDept = async function(trxUid, docNo) {
            const confirmed = await customConfirm(`Approve document ${docNo} by department?`, 'Department Approval');
            if (!confirmed) return;

            const url = window.APP_ROUTES.materialReceivedActionAppDept.replace('__TRXUID__', trxUid);
            
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    await customAlert('Server returned an invalid response. Please check console for details.', 'Error');
                    return;
                }

                const data = await response.json();
                
                if (data.success) {
                    await customAlert(data.message, 'Success');
                    window.location.reload();
                } else {
                    await customAlert('Error: ' + data.message, 'Error');
                }
            } catch (error) {
                console.error('Error:', error);
                await customAlert('An error occurred while approving the document: ' + error.message, 'Error');
            }
        };

        // Select Row Function
        window.selectRow = function(trxUid, docNo, dataStatus) {
            // Remove previous selection
            document.querySelectorAll('.row-selectable').forEach(row => {
                row.classList.remove('bg-blue-50', 'border-l-4', 'border-blue-500');
            });
            
            // Add selection to current row
            const currentRow = document.getElementById('row-' + trxUid);
            if (currentRow) {
                currentRow.classList.add('bg-blue-50', 'border-l-4', 'border-blue-500');
            }
            
            // Store selected data
            window.selectedRowTrxUid = trxUid;
            window.selectedRowDocNo = docNo;
            window.selectedRowDataStatus = dataStatus;
            
            // Enable/disable buttons based on selection and status
            const btnEdit = document.getElementById('btnEdit');
            const btnEditMobile = document.getElementById('btnEditMobile');
            
            // Cek apakah status sudah Verified
            const isVerified = dataStatus && (dataStatus.includes('Verified') || dataStatus.includes('verified'));
            
            if (btnEdit) {
                if (isVerified) {
                    btnEdit.disabled = true;
                    btnEdit.classList.add('opacity-50', 'cursor-not-allowed');
                    btnEdit.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
                    btnEdit.title = 'Edit tidak tersedia untuk status: ' + dataStatus;
                } else {
                    btnEdit.disabled = false;
                    btnEdit.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnEdit.classList.add('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
                    btnEdit.title = 'Edit selected document';
                }
            }
            
            if (btnEditMobile) {
                if (isVerified) {
                    btnEditMobile.disabled = true;
                    btnEditMobile.classList.add('opacity-50', 'cursor-not-allowed');
                    btnEditMobile.title = 'Edit tidak tersedia untuk status: ' + dataStatus;
                } else {
                    btnEditMobile.disabled = false;
                    btnEditMobile.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnEditMobile.title = 'Edit selected document';
                }
            }
        };

        // Fungsi untuk edit row yang dipilih (sama dengan double click)
        window.editSelectedRow = function() {
            if (!window.selectedRowDocNo) {
                customAlert('Silakan pilih data terlebih dahulu!', 'Warning');
                return;
            }
            
            // Panggil fungsi openDetail yang sama dengan double click
            openDetail(window.selectedRowDocNo);
        };

        // Wrapper untuk double click dengan validasi status
        window.openDetailWithStatusCheck = function(docNo, status) {
            if (status && (status.includes('Verified') || status.includes('verified'))) {
                customAlert('Edit tidak diizinkan untuk data dengan status: ' + status, 'Warning');
                return;
            }
            
            openDetail(docNo);
        };

        /**
         * Check & apply dynamic actions
         */
        window.checkAndApplyDynamicActions = async function(docStatus, trxUid) {
            try {
                const url = window.APP_ROUTES.materialReceivedAvailableActions + 
                           `?doc_status=${docStatus}&trx_uid=${trxUid || ''}`;
                
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    applyActionsToDropdown(data.actions, trxUid);
                }
            } catch (error) {
                console.error('Error checking available actions:', error);
            }
        };

        /**
         * Apply actions hasil dari SP ke dropdown buttons
         */
        window.applyActionsToDropdown = function(actions, trxUid) {
            // Find dropdown for this row
            const row = document.getElementById('row-' + trxUid);
            if (!row) return;
            
            const dropdown = row.querySelector('.action-dropdown');
            if (!dropdown) return;
            
            // Map action names ke dropdown links
            const actionMap = {
                'AppDept': 'appDept',
                'AppCEO': 'appCEO',
                'Print': 'print',
                'APPROVE': 'approve'
            };
            
            actions.forEach(action => {
                const actionKey = actionMap[action.name];
                if (!actionKey) return;
                
                // Find link in dropdown
                const links = dropdown.querySelectorAll('a');
                links.forEach(link => {
                    const onclick = link.getAttribute('onclick');
                    if (onclick && onclick.includes(`handleAction('${actionKey}'`)) {
                        // Apply visibility
                        if (!action.visible) {
                            link.style.display = 'none';
                        } else {
                            link.style.display = 'block';
                        }
                        
                        // Apply enabled/disabled state
                        if (!action.enabled) {
                            link.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                            link.style.pointerEvents = 'none';
                        } else {
                            link.classList.remove('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                            link.style.pointerEvents = 'auto';
                        }
                    }
                });
            });
        };

        // Handle App CEO Action (placeholder for future implementation)
        window.handleAppCEO = async function(trxUid, docNo) {
            await customAlert('App CEO feature will be implemented soon for document: ' + docNo, 'Feature Not Available');
        };

        // Handle Approve Inter-Warehouse Transfer
        window.handleApprove = async function(trxUid, docNo) {
            const confirmed = await customConfirm(
                `<div class="text-left">
                    <p class="mb-3">Approve inter-warehouse transfer for document:</p>
                    <div class="bg-blue-50 border border-blue-200 rounded p-3 text-sm">
                        <strong>Doc No:</strong> ${docNo}
                    </div>
                    <p class="mt-3 text-xs text-gray-600">This action will approve the transfer from source warehouse to destination warehouse.</p>
                </div>`,
                'Approve Document'
            );
            
            if (!confirmed) return;

            const url = window.APP_ROUTES.materialReceivedApprove.replace('__TRXUID__', trxUid);
            
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        remarks: '' // Optional remarks bisa ditambahkan nanti
                    })
                });

                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    await customAlert('Server returned an invalid response. Please check console for details.', 'Error');
                    return;
                }

                const data = await response.json();
                
                if (data.success) {
                    await customAlert(
                        `<div class="text-center">
                            <div class="text-5xl mb-3">?</div>
                            <div class="text-lg font-semibold mb-2">Document Approved Successfully</div>
                            <div class="text-sm text-gray-600">
                                Doc No: <strong>${data.data.doc_no}</strong><br>
                                Approved by: <strong>${data.data.approved_by}</strong>
                            </div>
                        </div>`,
                        'Success'
                    );
                    window.location.reload();
                } else {
                    await customAlert('Error: ' + data.message, 'Error');
                }
            } catch (error) {
                console.error('Error:', error);
                await customAlert('An error occurred while approving the document: ' + error.message, 'Error');
            }
        };
    </script>
    
    <!-- Modal Not Permitted -->
    @include('components.modal-not-permitted')

</body>
</html>

