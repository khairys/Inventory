<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $moduleTitle ?? 'Material Issued' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Preconnect untuk performance --}}
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    



    
    {{-- CSS Lokal --}}
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-issued.css') }}?v={{ time() }}">
    
    {{-- Konfigurasi route untuk JavaScript --}}
    <script>
        window.APP_ROUTES = {
            materialIssuedIndex: '{{ route("material.issued.index") }}',
            materialIssuedExport: '{{ route("material.issued.export") }}',
            materialIssuedExportDetail: '{{ route("material.issued.export-detail", ["docNo" => "__ID__"]) }}'.replace('/__ID__', ''),
            materialIssuedDepartments: '{{ route("material.issued.departments") }}',
            materialIssuedShipTo: '{{ route("material.issued.shipto") }}',
            materialIssuedVehicles: '{{ route("material.issued.vehicles") }}',
            materialIssuedDrivers: '{{ route("material.issued.drivers") }}',
            materialIssuedStockRM: '{{ route("material.issued.stock-rm") }}',
            materialIssuedDetailItems: '{{ route("material.issued.detail-items", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
            materialIssuedShow: '{{ route("material.issued.show", ["docNo" => "__ID__"]) }}'.replace('/__ID__', ''),
            materialIssuedGenerateDocNo: '{{ route("material.issued.generate-docno") }}',
            materialIssuedTransactionLog: '{{ route("material.issued.transaction-log", ["trxUid" => "__ID__"]) }}',
            materialIssuedActionPrint: '{{ route("material.issued.action.print", ["trxUid" => "__TRXUID__"]) }}',
            materialIssuedActionAppDept: '{{ route("material.issued.action.app-dept", ["trxUid" => "__TRXUID__"]) }}'
        };
        
        // User session data
        window.APP_USER = {
            deptId: '{{ $user["DeptId"] ?? "" }}',
            deptName: '{{ $user["Department"] ?? "" }}',
            userName: '{{ $user["NamaUser"] ?? "" }}'
        };
    </script>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md shrink-0">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 page-title">
                            {{ $moduleTitle ?? 'Material Issued' }}
                        </h2>
                        <p class="text-sm text-gray-500">Recording and Monitoring of Material Issuance</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="text-sm font-semibold text-gray-800">{{ $user['NamaUser'] ?? 'User' }}</span>
                            
                        </div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-semibold shadow-md">
                            {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">

            <!-- Filter & Search -->
            <section id="filter-search-section" class="bg-white rounded-xl border border-gray-200 shadow-md shrink-0" style="overflow: visible;">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Filter & Search</h4>
                    <span class="text-xs text-gray-600">Year: <strong class="text-blue-600" id="yearDisplay">2026</strong></span>
                </div>
                <div class="p-2.5 sm:p-3" style="overflow: visible;">
                    <div class="flex flex-col gap-2">
                        <!-- Mobile -->
                        <div class="md:hidden flex flex-col gap-2">
                            <div class="w-full">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No</label>
                                <input type="text" id="searchInputMobile" placeholder="Enter Doc No..." value="{{ $search ?? '' }}" 
                                       class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="flex gap-2">
                                <div class="flex-1">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                                    <input type="text" id="dateFromMobile" value="{{ $dateFrom }}" 
                                           class="date-filter-input w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                                    <input type="text" id="dateToMobile" value="{{ $dateTo }}" 
                                           class="date-filter-input w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Desktop -->
                        <div class="hidden md:flex gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No</label>
                                <input type="text" id="searchInput" placeholder="Enter Doc No..." value="{{ $search ?? '' }}" 
                                       class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                                <input type="text" id="dateFromDesktop" value="{{ $dateFrom }}" 
                                       class="date-filter-input w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                                <input type="text" id="dateToDesktop" value="{{ $dateTo }}" 
                                       class="date-filter-input w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        
                        <!-- Mobile Buttons -->
                        <div class="md:hidden flex flex-col gap-1.5">
                            <!-- Find & Refresh -->
                            <div class="flex gap-1.5">
                                <button class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="doSearch()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                                </button>
                                <button class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="location.reload()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Refresh
                                </button>
                            </div>
                            
                            <!-- New (Full Width) with Dropdown -->
                            @if(can_perform_action(84, 'ADD'))
                            <div class="relative w-full" id="newButtonWrapper" style="z-index: 40;">
                                <button class="w-full px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="window.toggleDocTypeDropdown(event)">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> New
                                </button>
                                <div id="docTypeDropdown" class="doc-type-dropdown hidden absolute left-0 right-0 mt-2 bg-white border border-gray-200 shadow-lg" style="max-height: 380px; overflow-y: auto; z-index: 50;">
                                    <!-- Dropdown content will be populated by JavaScript -->
                                </div>
                            </div>
                            @else
                            <button class="w-full px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> New (No Permission)
                            </button>
                            @endif
                            
                            <!-- Edit & Download Buttons -->
                            <div class="flex gap-1.5">
                                @if(can_perform_action(84, 'EDIT'))
                                <button id="btn-edit-mobile" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1 disabled:opacity-50 disabled:cursor-not-allowed" onclick="editSelectedRow()" disabled>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                                </button>
                                @else
                                <button class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Edit
                                </button>
                                @endif
                                
                                @if(can_perform_action(84, 'Print'))
                                <a href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                                   class="flex-1 px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Download
                                </a>
                                @else
                                <button class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Download
                                </button>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Desktop Buttons -->
                        <div class="hidden md:flex flex-wrap gap-1.5 items-center">
                            <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="doSearch()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                            </button>
                            
                            <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="location.reload()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Refresh
                            </button>
                            
                            <!-- New Button with Dropdown -->
                            @if(can_perform_action(84, 'ADD'))
                            <div class="relative" id="newButtonWrapperDesktop" style="z-index: 50;">
                                <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="window.toggleDocTypeDropdown(event)">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> New
                                </button>
                                <div id="docTypeDropdownDesktop" class="doc-type-dropdown hidden absolute left-0 mt-2 bg-white border border-gray-200 shadow-lg" style="min-width: 380px; max-height: 450px; overflow-y: auto; z-index: 9999;">
                                    <!-- Dropdown content will be populated by JavaScript -->
                                </div>
                            </div>
                            @else
                            <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> New
                            </button>
                            @endif
                            
                            @if(can_perform_action(84, 'EDIT'))
                            <button id="btn-edit" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center gap-1 disabled:opacity-50 disabled:cursor-not-allowed" onclick="editSelectedRow()" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                            </button>
                            @else
                            <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Edit
                            </button>
                            @endif
                            
                            @if(can_perform_action(84, 'Print'))
                            <a href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                               class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Download
                            </a>
                            @else
                            <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Download
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <!-- Bagian Tabel Utama -->
            <section id="view-list" class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between shrink-0">
                    <h4 class="text-sm font-semibold text-gray-800">Material Issued List</h4>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">{{ count($documents) }} Records</span>
                    </div>
                </div>

                @if(isset($error))
                    <div class="mx-3 my-2 px-3 py-2 bg-red-50 border border-red-200 rounded">
                        <p class="text-xs text-red-700"><strong>Error:</strong> {{ $error }}</p>
                    </div>
                @endif

                <!-- Wadah Tabel -->
                <div class="table-wrapper-scroll">
                    <table class="w-full text-xs" style="min-width: 1400px;">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 50px;">Actions</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 30px;"></th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Document Series</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Reff No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Dept From</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Dept To</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Vehicle No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Driver</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Ship To</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Plant Location</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Remark</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($documents as $doc)
                            <tr class="hover:bg-gray-50 transition-colors cursor-pointer row-selectable" 
                                id="row-{{ $doc->TRX_UID }}" 
                                data-docno="{{ $doc->DocNo }}" 
                                data-trxuid="{{ $doc->TRX_UID }}"
                                data-status="{{ $doc->DataStatus }}"
                                data-docseries="{{ $doc->DocSeriesName }}"
                                onclick="selectRow('{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">
                                <td class="px-2 py-1.5 text-center relative">
                                    <div class="action-dropdown-container inline-block">
                                        <button class="action-btn w-6 h-6 flex items-center justify-center text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors mx-auto" onclick="event.stopPropagation(); toggleActionDropdown(this, '{{ $doc->TRX_UID }}')" title="Actions">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </button>
                                        <div class="action-dropdown hidden absolute left-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50" onclick="event.stopPropagation()">
                                            <div class="py-1">
                                                <a href="#" class="block px-4 py-2 text-xs text-red-600 hover:bg-red-50 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('cancel', '{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}')">
                                                    <span class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        Cancel
                                                    </span>
                                                </a>
                                                @if($doc->DocSeriesName !== 'Penyerahan Barang Ke Gudang Lain (MEI)')
                                                <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('appDept', '{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}', {{ (int)($doc->LastDocStatus ?? 0) }})">
                                                    <span class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        AppDept
                                                    </span>
                                                </a>
                                                @endif
                                                <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('print', '{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}', {{ (int)($doc->LastDocStatus ?? 0) }})">
                                                    <span class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                        Print
                                                    </span>
                                                </a>
                                                <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('open', '{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}')">
                                                    <span class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                        Open
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-2 py-1.5 text-center">
                                    <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="event.stopPropagation(); toggleDetail(event, '{{ $doc->TRX_UID }}')" title="Show/Hide Details">
                                        <span class="icon-expand">▶</span>
                                    </button>
                                </td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ date('d M Y', strtotime($doc->TRX_Date)) }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->DocSeriesName }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left font-medium text-blue-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->DocNo }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->ReffNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-700 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->DeptFrom ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-700 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->DeptTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->VehicleNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->DriverName ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->ShipTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->Location ?? 'SKI' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-left text-gray-600 cursor-pointer" ondblclick="openDetailWithStatusCheck('{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">{{ $doc->Remarks ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center">
                                    @if($doc->DataStatus == 'Open Data')
                                        <span class="status-badge inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-green-100 text-green-800 border-green-200 cursor-pointer"
                                              onclick="event.stopPropagation(); showTransactionLog('{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}')" title="Log Status">{{ $doc->DataStatus }}</span>
                                    @elseif($doc->DataStatus == 'Dept Verified')
                                        <span class="status-badge inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-blue-100 text-blue-800 border-blue-200 cursor-pointer"
                                              onclick="event.stopPropagation(); showTransactionLog('{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}')" title="Log Status">{{ $doc->DataStatus }}</span>
                                    @else
                                        <span class="status-badge inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-gray-100 text-gray-800 border-gray-200 cursor-pointer"
                                              onclick="event.stopPropagation(); showTransactionLog('{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}')" title="Log Status">{{ $doc->DataStatus }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="detail-row" id="detail-{{ $doc->TRX_UID }}" style="display: none;">
                                <td colspan="14" class="px-0 py-0 bg-gray-50 border-t border-gray-200">
                                    <div class="detail-container px-3 py-3">
                                        <div class="loading-detail flex flex-col items-center justify-center py-6">
                                            <svg class="animate-spin h-8 w-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <p class="mt-2 text-xs text-gray-500 font-medium">Loading details...</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="14" class="px-4 py-12 text-center text-gray-400">
                                    <div class="text-sm">No data available</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="border-t border-gray-200 px-4 py-3 bg-gray-50 shrink-0">
                    <span class="text-sm text-gray-600">Showing {{ count($documents ?? []) }} entries</span>
                </div>
            </section>

            <!-- TAMPILAN DETAIL -->
            <section id="view-detail" class="bg-white rounded-xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
                <!-- Toolbar -->
                <div class="border-b border-gray-200 px-2 sm:px-4 py-2 bg-gray-50 shrink-0">
                    <!-- MOBILE (<768px): Layout vertikal dengan grid -->
                    <div class="md:hidden grid grid-cols-2 gap-2">
                        <!-- Row 1: Back & Download -->
                        <button class="px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleBack()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                        </button>
                        @if(can_perform_action(84, 'Print'))
                        <a id="btnExcelDetailMobile" href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                           class="px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>Download</span>
                        </a>
                        @else
                        <button class="px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> <span>Download</span>
                        </button>
                        @endif
                        
                        <!-- Save & Cancel Buttons -->
                        <button class="px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleSave()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save</span>
                        </button>
                        <button class="px-3 py-2 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleCancel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                        </button>
                    </div>
                    
                    <!-- TABLET & DESKTOP (≥768px): Layout horizontal -->
                    <div class="hidden md:flex flex-wrap gap-1.5">
                        <button class="px-3 py-1.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleBack()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                        </button>
                        
                        @if(can_perform_action(84, 'Print'))
                        <a id="btnExcelDetail" href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}\" 
                           class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>Download</span>
                        </a>
                        @else
                        <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> <span>Download</span>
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
                            <input type="text" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="2025-12-18" disabled>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
                            <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" onchange="markFormChanged()" disabled>
                                <option value="">- Select Dept -</option>
                                <option value="OFFICE" selected>OFFICE</option>
                                <option value="WAREHOUSE">WAREHOUSE</option>
                                <option value="PRODUCTION">PRODUCTION</option>
                                <option value="MAINTENANCE">MAINTENANCE</option>
                                <option value="IT">IT</option>
                                <option value="HR">HR</option>
                                <option value="FINANCE">FINANCE</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">To Dept:</label>
                            <select id="toDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" onchange="markFormChanged()">
                                <option value="">- Select Dept -</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Ship To:</label>
                            <div class="flex gap-1.5 relative">
                                <input type="text" id="shipToInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-white text-gray-700 text-xs cursor-pointer hover:bg-blue-50 focus:outline-none focus:ring-1 focus:ring-blue-500 transition-colors" value="" readonly onclick="openCustomerLookup()" placeholder="Select destination...">
                                <button id="btnShipTo" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openCustomerLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Vehicle:</label>
                            <div class="flex gap-1.5 relative">
                                <input type="text" id="vehicleInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-white text-gray-700 text-xs cursor-pointer hover:bg-blue-50 focus:outline-none focus:ring-1 focus:ring-blue-500 transition-colors" value="" readonly onclick="openVehicleLookup()" placeholder="Select vehicle...">
                                <button id="btnVehicle" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openVehicleLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Driver:</label>
                            <div class="flex gap-1.5 relative">
                                <input type="text" id="driverInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-white text-gray-700 text-xs cursor-pointer hover:bg-blue-50 focus:outline-none focus:ring-1 focus:ring-blue-500 transition-colors" value="" readonly onclick="openDriverLookup()" placeholder="Select driver...">
                                <button id="btnDriver" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openDriverLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-xs font-semibold text-gray-700">Detail Items</h4>
                            <button id="btnAddStockRM" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs font-medium flex items-center gap-1" onclick="openStockRMLookup()" title="Add Item from Stock RM">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Add Stock</span>
                            </button>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-300 bg-white shadow-sm">
                            <table class="w-full text-xs border-collapse">
                                <thead class="bg-gray-50">
                                    <tr class="border-b border-gray-300 bg-gray-100">
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-16">
                                            <div class="flex items-center justify-center gap-1">
                                                <span>Add</span>
                                            </div>
                                        </th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-16">
                                            <div class="flex items-center justify-center gap-1">
                                                <span>Del</span>
                                            </div>
                                        </th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-30">Job Order</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-30">Item Code</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-50">Item Name</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-25">Brand</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Qty Out</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-37.5">Line Remark</th>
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

    <!-- Modal Kendaraan -->
    <div id="vehicleModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none; z-index: 9000;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Vehicle Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="vehicleSearch" placeholder="Search vehicle..." class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterVehicles()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearVehicleSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeVehicleLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="vehicleTable" class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th onclick="sortVehicleTable(0)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Vehicle No ▲▼</th>
                                <th onclick="sortVehicleTable(1)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Vehicle Description ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody" class="divide-y divide-gray-100">
                            <!-- Vehicle data will be loaded from backend API -->
                            <tr>
                                <td colspan="2" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading vehicles...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Driver -->
    <div id="driverModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none; z-index: 9100;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Driver Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="driverSearch" placeholder="Search driver..." class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterDrivers()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearDriverSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeDriverLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="driverTable" class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th onclick="sortDriverTable(0)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Driver ID ▲▼</th>
                                <th onclick="sortDriverTable(1)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Driver Name ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="driverTableBody" class="divide-y divide-gray-100">
                            <!-- Driver data will be loaded from backend API -->
                            <tr>
                                <td colspan="2" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading drivers...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Stock RM Lookup -->
    <div id="stockRMModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none; z-index: 9200;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-[95vw] max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg> 
                    Stock RM Selection
                </h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="stockRMSearch" placeholder="Enter text to search..." class="flex-1 min-w-50 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterStockRM()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearStockRMSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="selectAllStockRM()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Choice All
                    </button>
                </div>
                <!-- Wrapper with horizontal scroll -->
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg" style="overflow-x: auto; overflow-y: auto;">
                    <table id="stockRMTable" class="text-xs" style="width: max-content; min-width: 100%;">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 60px;">Choice</th>
                                <th onclick="sortStockRMTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Item Code ▲▼</th>
                                <th onclick="sortStockRMTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 250px;">Item Name ▲▼</th>
                                <th onclick="sortStockRMTable(3)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Brand ▲▼</th>
                                <th onclick="sortStockRMTable(4)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Stock Pack ▲▼</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Unit Pack</th>
                                <th onclick="sortStockRMTable(6)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Stock Content ▲▼</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Unit Content</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Uom Pack</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Uom Content</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Item Group</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Item Type</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 300px;">Line UID</th>
                            </tr>
                        </thead>
                        <tbody id="stockRMTableBody" class="divide-y divide-gray-100">
                            <!-- Stock RM data will be loaded from backend API -->
                            <tr>
                                <td colspan="13" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading stock data...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Footer with stock summary and buttons -->
                <div class="border-t border-gray-200 px-3 py-2 bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-2 mb-2">
                        <div class="flex gap-4 text-xs">
                            <span class="font-medium text-gray-700">Total Stock Pack: <strong id="totalStockPack" class="text-blue-600">0.00</strong></span>
                            <span class="font-medium text-gray-700">Total Stock Content: <strong id="totalStockContent" class="text-blue-600">0.00</strong></span>
                        </div>
                        <span id="stockRMSelectedCount" class="text-xs font-medium text-gray-700">Selected: <strong class="text-blue-500">0</strong> items</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5 justify-end">
                        <button class="px-4 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 font-semibold text-xs transition-colors flex items-center gap-1 shadow-sm" onclick="addSelectedStockRM()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK
                        </button>
                        <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm" onclick="exportStockRMToExcel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Download
                        </button>
                        <button class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center gap-1" onclick="showAttachmentInfo()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> Attachment
                        </button>
                        <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeStockRMLookup()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Item -->
    <div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none; z-index: 9300;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg> Raw Material Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="itemSearch" placeholder="Search items..." class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1" onclick="filterItems()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearItemSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="choiceAllItems()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> All</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="itemSelectionTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Select</th>
                                <th onclick="sortItemTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden md:table-cell">Doc PO ▲▼</th>
                                <th onclick="sortItemTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden lg:table-cell">Line UID ▲▼</th>
                                <th onclick="sortItemTable(3)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Item Code ▲▼</th>
                                <th onclick="sortItemTable(4)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Item Name ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="itemSelectionTableBody" class="divide-y divide-gray-100">
                            <!-- Item data will be loaded from backend API -->
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Loading items from database...</span>
                                        <span class="text-xs">Please wait</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-3 py-2 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-2">
                    <span id="selectedCount" class="text-xs font-medium text-gray-700">Selected: <strong class="text-blue-500">0</strong> items</span>
                    <div class="flex flex-wrap gap-1.5">
                        <button class="px-4 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 font-semibold text-xs transition-colors flex items-center gap-1 shadow-sm" onclick="addSelectedItems()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK</button>
                        <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm" onclick="exportItemsExcel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Download
                        </button>
                        <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeItemLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Customer -->
    <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none; z-index: 9400;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg> Customer Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="customerSearch" placeholder="Search customer..." class="flex-1 min-w-45 px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterCustomers()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeCustomerLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="customerTable" class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0 z-1">
                            <tr>
                                <th onclick="sortTable(0)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Customer Name ▲▼</th>
                                <th onclick="sortTable(1)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden md:table-cell">Pre Name ▲▼</th>
                                <th onclick="sortTable(2)" class="px-4 py-3 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden lg:table-cell">Shipment Address ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="customerTableBody" class="divide-y divide-gray-100">
                            <!-- Customer data will be loaded from backend API -->
                            <tr>
                                <td colspan="3" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Loading customers from database...</span>
                                        <span class="text-xs">Please wait</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Alert -->
    <div id="customAlert" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none; z-index: 10000;">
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

    <!-- Modal History Manager (must load before material-issued.js) -->
    <script src="{{ asset('js/modal-history-manager.js') }}?v={{ time() }}"></script>
    
    <!-- Material Issued JavaScript -->
    <script src="{{ asset('js/material-issued.js') }}?v={{ time() }}"></script>
    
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
        };
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.action-dropdown-container')) {
                const allDropdowns = document.querySelectorAll('.action-dropdown');
                allDropdowns.forEach(dd => dd.classList.add('hidden'));
            }
        });
        
        // Handle action clicks
        window.handleAction = function(action, trxUid, docNo, lastDocStatus = 0) {
            // Close dropdown
            const allDropdowns = document.querySelectorAll('.action-dropdown');
            allDropdowns.forEach(dd => dd.classList.add('hidden'));
            
            switch(action) {
                case 'cancel':
                    // Just close dropdown - no action needed
                    break;
                case 'appDept':
                    if (Number(lastDocStatus) < 2) {
                        customAlert('Document must be printed before department approval is allowed.', 'Department Approval');
                        return;
                    }
                    handleAppDept(trxUid, docNo);
                    break;
                case 'print':
                    handlePrint(trxUid, docNo);
                    break;
                case 'open':
                    // Open document detail — pass actual numeric status for proper lock check
                    if (typeof openDetailWithStatusCheck === 'function') {
                        openDetailWithStatusCheck(docNo, Number(lastDocStatus));
                    } else {
                        window.location.href = window.APP_ROUTES.materialIssuedShow.replace('__ID__', docNo);
                    }
                    break;
                default:
                    break;
            }
        };

        // Handle Print Action
        async function handlePrint(trxUid, docNo) {
            const confirmed = await customConfirm(`Print document ${docNo}?`, 'Print Document');
            if (!confirmed) return;

            const url = window.APP_ROUTES.materialIssuedActionPrint.replace('__TRXUID__', trxUid);
            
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
        }

        // Handle App Dept Action
        async function handleAppDept(trxUid, docNo) {
            const confirmed = await customConfirm(`Approve document ${docNo} by department?`, 'Department Approval');
            if (!confirmed) return;

            const url = window.APP_ROUTES.materialIssuedActionAppDept.replace('__TRXUID__', trxUid);
            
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
        }
    </script>
    
    <!-- Transaction Log Modal -->
    <div id="transactionLogModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none; z-index: 9500;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in" style="max-height: 70vh; display: flex; flex-direction: column;">
            <!-- Header -->
            <div class="px-4 py-3 bg-gradient-to-r from-gray-600 to-gray-700 border-b border-gray-200">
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
                            <!-- Data will be populated here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Not Permitted -->
    @include('components.modal-not-permitted')
</body>
</html>
