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
    
    <style>
        /* Row Selection Styles */
        .row-selectable {
            transition: background-color 0.2s ease;
        }

        .row-selectable.selected-row {
            background-color: #dbeafe !important;
        }

        .row-selectable.selected-row:hover {
            background-color: #bfdbfe !important;
        }

        /* Document Type Dropdown Styles */
        .doc-type-dropdown {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1), 0 0 1px rgba(0, 0, 0, 0.1);
            animation: dropdownSlideDown 0.15s ease-out;
            border-radius: 8px;
            overflow: hidden;
        }

        .doc-type-dropdown::-webkit-scrollbar {
            width: 6px;
        }

        .doc-type-dropdown::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .doc-type-dropdown::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .doc-type-dropdown::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        @keyframes dropdownSlideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .doc-type-item {
            padding: 10px 14px;
            cursor: pointer;
            transition: all 0.15s ease;
            border-left: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
        }

        .doc-type-item:hover {
            background-color: #eff6ff;
            border-left-color: #3b82f6;
        }

        .doc-type-item:active {
            background-color: #dbeafe;
            transform: scale(0.98);
        }

        .doc-type-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
        }

        .doc-type-content {
            flex: 1;
            min-width: 0;
        }

        .doc-type-title {
            font-size: 12.5px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 3px;
            line-height: 1.2;
            display: block;
        }

        .doc-type-code {
            font-size: 10.5px;
            color: #6b7280;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .doc-type-divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 0;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <!-- Wrapper -->
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <!-- Main content -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800 page-title">
                            Material Received - IM MEI
                        </h3>
                        <p class="text-xs text-gray-500">Penerimaan Material Masuk - Inventory Management</p>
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

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">
                
                <!-- Bagian Filter & Pencarian -->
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

                <!-- List View Wrapper -->
                <div id="view-list" class="flex flex-col gap-2 flex-1" style="min-height: 0;">
                <!-- Bagian Tabel Data -->
                <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable">
                    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between flex-shrink-0">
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
                                    onclick="selectRow('{{ $item->TRX_UID }}', '{{ $item->DocNo }}', '{{ $item->DataStatus }}')"
                                    ondblclick="openDetailWithStatusCheck('{{ $item->DocNo }}', '{{ $item->DataStatus }}')">
                                    <td class="px-2 py-1.5 text-center">
                                        <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="event.stopPropagation(); toggleDetails('{{ $item->TRX_UID }}')">
                                            <span class="icon-expand">▶</span>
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
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusConfig['class'] }}">
                                            {{ $statusConfig['text'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="detail-row" id="detail-{{ $item->TRX_UID }}" style="display: none;">
                                    <td colspan="14" class="px-0 py-0">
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
                    <div class="border-b border-gray-200 p-2.5 sm:p-3 bg-gray-50 flex-shrink-0">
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
                    <div class="px-3 py-1.5 bg-gray-50 border-b border-gray-200 flex-shrink-0 flex items-center justify-between gap-2">
                        <span id="statusBadge" class="inline-block px-2.5 py-1 bg-emerald-100 text-emerald-700 border border-emerald-300 rounded text-xs font-semibold">Status: Open Data</span>
                        <div id="docTypeInfo" class="flex-shrink-0"></div>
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
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">L</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">PO No</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">Item Code</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[200px]">Item Name</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[100px]">Brand</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Received Qty</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit Received</th>
                                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-[150px]">Item Remark</th>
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
            <div class="px-4 py-3 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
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
                    <input type="text" id="itemPOPRSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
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
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 60px;">Select</th>
                                <th onclick="sortItemPOPRTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Item Code ▲▼</th>
                                <th onclick="sortItemPOPRTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 250px;">Item Name ▲▼</th>
                                <th onclick="sortItemPOPRTable(3)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Brand ▲▼</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Add Spec</th>
                                <th onclick="sortItemPOPRTable(5)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Qty PO ▲▼</th>
                                <th onclick="sortItemPOPRTable(6)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Qty Received ▲▼</th>
                                <th onclick="sortItemPOPRTable(7)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Outstanding ▲▼</th>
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
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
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
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg> Item Selection for Received</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="itemSearch" placeholder="Search item code or name..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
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
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> Supplier Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="supplierSearch" placeholder="Search supplier..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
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
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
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
                        class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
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
                        class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors flex items-center gap-1"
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
                            class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors flex items-center gap-1"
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
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-[60] flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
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
    <div id="customAlert" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-3 sm:px-4 py-2 bg-gradient-to-r from-gray-600 to-gray-700 border-b border-gray-800">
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

    <script>
        // Document types akan diload dari server
        let receivedDocumentTypes = [];
        // ✅ Use selectedDocType consistently throughout the code (removed currentDocType to avoid confusion)
        let currentDocSeries = null; // Current document series number
        let currentPeriodeCode = {{ $periode ?? 'null' }}; // Current periode code from server
        let currentDocStatus = null; // Current document status
        let currentTRX_UID = null; // Current transaction UID (for edit mode)
        let alertCallback = null; // For custom alert callback
        let hasFormChanged = false; // Track if form has been modified
        let originalFormData = {}; // Store original form data for comparison
        
        // Custom Alert Functions (Same as Material Issued)
        function customAlert(message, title = 'Alert') {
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
                alertCallback = () => {
                    resolve(true);
                };
            });
        }

        function customConfirm(message, title = 'Confirmation') {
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
                alertCallback = (result) => {
                    resolve(result);
                };
            });
        }

        function closeCustomAlert(result) {
            document.getElementById('customAlert').style.display = 'none';
            document.body.classList.remove('modal-open');
            if (alertCallback) {
                alertCallback(result);
                alertCallback = null;
            }
        }
        
        // Load document series dari server saat page load
        async function loadDocumentSeries() {
            try {
                const response = await fetch('/material/received/document-series');
                const data = await response.json();
                
                if (data.success) {
                    receivedDocumentTypes = data.series;
                    console.log('Loaded document series:', receivedDocumentTypes);
                } else {
                    console.error('Failed to load document series:', data.message);
                    // Fallback ke empty array jika gagal
                    receivedDocumentTypes = [];
                }
            } catch (error) {
                console.error('Error loading document series:', error);
                receivedDocumentTypes = [];
            }
        }

        // Toggle document type dropdown for received
        function toggleReceivedDocTypeDropdown(event) {
            // Prevent event propagation to avoid immediate close
            if (event) {
                event.stopPropagation();
            }
            
            const dropdownMobile = document.getElementById('docTypeDropdown');
            const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
            
            // Determine which dropdown to show based on screen size
            const isMobile = window.innerWidth < 768;
            const dropdown = isMobile ? dropdownMobile : dropdownDesktop;
            
            if (!dropdown) {
                console.error('Dropdown element not found');
                return;
            }
            
            if (dropdown.classList.contains('hidden')) {
                // Check if series loaded
                if (receivedDocumentTypes.length === 0) {
                    dropdown.innerHTML = `
                        <div style="padding: 20px; text-align: center;">
                            <div style="color: #6b7280; font-size: 12px; margin-bottom: 8px;">Loading document types...</div>
                            <div class="animate-spin inline-block w-6 h-6 border-2 border-blue-600 border-t-transparent rounded-full"></div>
                        </div>
                    `;
                    dropdown.classList.remove('hidden');
                    
                    // Reload series if not loaded
                    loadDocumentSeries().then(() => {
                        if (receivedDocumentTypes.length > 0) {
                            toggleReceivedDocTypeDropdown(event);
                        } else {
                            dropdown.innerHTML = `
                                <div style="padding: 20px; text-align: center;">
                                    <div style="color: #ef4444; font-size: 12px;">No document types available</div>
                                    <div style="color: #9ca3af; font-size: 11px; margin-top: 4px;">Please contact administrator</div>
                                </div>
                            `;
                        }
                    });
                    return;
                }
                
                // Populate dropdown content with header
                const dropdownHTML = `
                    <div style="padding: 10px 14px; background: linear-gradient(to right, #059669, #10b981); border-bottom: 1px solid #e5e7eb;">
                        <div style="color: white; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">Select Document Type</div>
                        <div style="color: #d1fae5; font-size: 10px; margin-top: 2px;">Choose the type of material received document</div>
                    </div>
                    ${receivedDocumentTypes.map((docType, index) => `
                        ${index > 0 ? '<div class="doc-type-divider"></div>' : ''}
                        <div class="doc-type-item" onclick="window.selectReceivedDocumentType('${docType.id}')">
                            <div class="doc-type-icon">
                                <span style="font-size: 20px;">${docType.icon}</span>
                            </div>
                            <div class="doc-type-content">
                                <div class="doc-type-title">${docType.name}</div>
                                <div class="doc-type-code">Series: ${docType.series} | Code: ${docType.code}</div>
                            </div>
                        </div>
                    `).join('')}
                `;
                
                dropdown.innerHTML = dropdownHTML;
                dropdown.classList.remove('hidden');
                
                // Close dropdown when clicking outside
                setTimeout(() => {
                    document.addEventListener('click', closeReceivedDropdownOnClickOutside);
                }, 100);
            } else {
                dropdown.classList.add('hidden');
                document.removeEventListener('click', closeReceivedDropdownOnClickOutside);
            }
        }

        function closeReceivedDropdownOnClickOutside(event) {
            const dropdownMobile = document.getElementById('docTypeDropdown');
            const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
            const wrapperMobile = document.getElementById('newButtonWrapper');
            const wrapperDesktop = document.getElementById('newButtonWrapperDesktop');
            
            if (!wrapperMobile?.contains(event.target) && !wrapperDesktop?.contains(event.target)) {
                dropdownMobile?.classList.add('hidden');
                dropdownDesktop?.classList.add('hidden');
                document.removeEventListener('click', closeReceivedDropdownOnClickOutside);
            }
        }

        // Select document type and open form
        async function selectReceivedDocumentType(docTypeId) {
            // Close dropdown
            const dropdownMobile = document.getElementById('docTypeDropdown');
            const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
            dropdownMobile?.classList.add('hidden');
            dropdownDesktop?.classList.add('hidden');
            document.removeEventListener('click', closeReceivedDropdownOnClickOutside);
            
            // Find selected document type
            const selectedDocType = receivedDocumentTypes.find(dt => dt.id === docTypeId);
            
            if (!selectedDocType) {
                alert('Document type not found!');
                return;
            }
            
            console.log('Selected received document type:', selectedDocType);
            
            // Store selected doc type for later use
            window.selectedReceivedDocType = selectedDocType;
            
            // Open detail form with selected document type
            openDetail(null, selectedDocType);
        }

        // ✅ NEW: Open item edit modal (double click handler)
        function openItemEditModal(index) {
            const item = currentItems[index];
            if (!item) {
                console.error('Item not found at index:', index);
                return;
            }
            
            // TODO: Implement item edit modal
            // For now, just show alert with item details
            customAlert(
                `Item Edit (Coming Soon)\\n\\nItem Code: ${item.ItemCode}\\nItem Name: ${item.ItemName}\\nQty: ${item.QtyTotal}`,
                'Edit Item'
            );
        }

        // Make functions globally available (setelah semua fungsi didefinisikan)
        window.toggleReceivedDocTypeDropdown = toggleReceivedDocTypeDropdown;
        // selectReceivedDocumentType akan diassign setelah openDetail didefinisikan
        
        const loadedDetails = new Set();
        let confirmModalCallback = null;

        // Show confirmation modal
        function showConfirmModal(title, message, onConfirm) {
            confirmModalCallback = onConfirm;
            document.getElementById('confirmModalTitle').textContent = title;
            document.getElementById('confirmModalMessage').textContent = message;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        // Close confirmation modal
        function closeConfirmModal() {
            document.getElementById('confirmModal').style.display = 'none';
            confirmModalCallback = null;
        }

        // Confirm modal action
        function confirmModalAction() {
            const callback = confirmModalCallback;
            closeConfirmModal();
            if (callback && typeof callback === 'function') {
                callback();
            }
        }

        // Show loading overlay
        function showLoadingOverlay(message = 'Processing...') {
            const overlay = document.createElement('div');
            overlay.id = 'loading-overlay';
            overlay.className = 'fixed inset-0 bg-black bg-opacity-75 z-[100] flex items-center justify-center';
            overlay.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="animate-spin h-16 w-16 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">${message}</h3>
                    <p class="text-sm text-gray-500">Please wait...</p>
                </div>
            `;
            document.body.appendChild(overlay);
            return overlay;
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };
            
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all transform`;
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 4000);
        }

        async function toggleDetails(trxUid) {
            const detailRow = document.getElementById(`detail-${trxUid}`);
            const masterRow = document.querySelector(`tr[data-trx-uid="${trxUid}"]`);
            const expandBtn = masterRow.querySelector('button');
            
            if (detailRow.style.display === 'none' || detailRow.style.display === '') {
                detailRow.style.display = 'table-row';
                expandBtn.classList.add('expanded');
                
                // Load detail jika belum pernah di-load
                if (!loadedDetails.has(trxUid)) {
                    await loadItemDetails(trxUid);
                    loadedDetails.add(trxUid);
                }
            } else {
                detailRow.style.display = 'none';
                expandBtn.classList.remove('expanded');
            }
        }

        async function loadItemDetails(trxUid) {
            const container = document.querySelector(`#detail-${trxUid} .detail-container`);
            
            try {
                const response = await fetch(`/material/received/details/${trxUid}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) throw new Error('Failed to load details');
                
                const data = await response.json();
                
                if (data.details && data.details.length > 0) {
                    let html = '<div class="overflow-x-auto rounded-lg border border-gray-300">';
                    html += '<table class="w-full text-xs border-collapse" id="detail-table-'+trxUid+'">';
                    html += '<thead class="bg-gray-50">';
                    html += '<tr class="border-b border-gray-300">';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">+</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">X</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">L</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">PO No</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">Item Code</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[200px]">Item Name</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[100px]">Brand</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Received Qty</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit Received</th>';
                    html += '<th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-[150px]">Item Remark</th>';
                    html += '</tr></thead><tbody class="divide-y divide-gray-200">';
                    
                    data.details.forEach((item, index) => {
                        html += `<tr class="hover:bg-blue-50 transition-colors group cursor-pointer" data-line-uid="${item.LINE_UID || ''}">`;
                        
                        // + button column (disabled for saved items)
                        html += `<td class="px-3 py-2.5 text-center border-r border-gray-200">
                            <button type="button" class="p-1.5 rounded-md text-gray-300 cursor-not-allowed" disabled title="Item already saved">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </td>`;
                        
                        // X button column (disabled for saved items)
                        html += `<td class="px-3 py-2.5 text-center border-r border-gray-200">
                            <button type="button" class="p-1.5 rounded-md text-gray-300 cursor-not-allowed" disabled title="Cannot delete saved item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </td>`;
                        
                        // L button column
                        html += `<td class="px-3 py-2.5 text-center border-r border-gray-200">
                            <button type="button" class="text-gray-600 hover:text-gray-800 font-mono text-xs font-semibold" title="View Log">L</button>
                        </td>`;
                        
                        // PO No
                        html += `<td class="px-3 py-2.5 border-r border-gray-200">
                            <span class="text-xs text-gray-700">${item.RefNo || ''}</span>
                        </td>`;
                        
                        // Item Code
                        html += `<td class="px-3 py-2.5 border-r border-gray-200">
                            <span class="text-xs text-blue-600 font-medium">${item.ItemCode || ''}</span>
                        </td>`;
                        
                        // Item Name
                        html += `<td class="px-3 py-2.5 border-r border-gray-200">
                            <span class="text-xs text-gray-700">${item.ItemName || ''}</span>
                        </td>`;
                        
                        // Brand
                        html += `<td class="px-3 py-2.5 text-center border-r border-gray-200">
                            <span class="text-xs text-gray-600">${item.Brand || ''}</span>
                        </td>`;
                        
                        // Received Qty - read only untuk item tersimpan
                        html += `<td class="px-3 py-2.5 text-center border-r border-gray-200">
                            <span class="text-xs text-gray-700 font-semibold">${parseFloat(item.QtyTotal || 0).toFixed(6)}</span>
                        </td>`;
                        
                        // Unit Received
                        html += `<td class="px-3 py-2.5 text-center border-r border-gray-200">
                            <span class="text-xs text-gray-700">${item.UnitContent || ''}</span>
                        </td>`;
                        
                        // Item Remark - read only untuk item tersimpan
                        html += `<td class="px-3 py-2.5">
                            <span class="text-xs text-gray-700">${item.LineRemark || ''}</span>
                        </td>`;
                        
                        html += '</tr>';
                    });
                    
                    html += '</tbody></table></div>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<div class="flex flex-col items-center justify-center py-8"><svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg><p class="mt-3 text-gray-500 font-medium">No detail items found</p></div>';
                }
            } catch (error) {
                console.error('Error loading details:', error);
                container.innerHTML = '<div class="flex flex-col items-center justify-center py-8"><svg class="w-16 h-16 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><p class="mt-3 text-red-600 font-medium">Failed to load details. Please try again.</p></div>';
            }
        }

        // Function to save detail changes
        async function saveDetailChanges(trxUid) {
            const table = document.getElementById('detail-table-' + trxUid);
            if (!table) return;
            
            const rows = table.querySelectorAll('tbody tr');
            const changes = [];
            
            rows.forEach(row => {
                const lineUid = row.dataset.lineUid;
                const inputs = row.querySelectorAll('input, select');
                const rowData = { 
                    LINE_UID: lineUid,
                    TRX_UID: trxUid 
                };
                
                inputs.forEach(input => {
                    const field = input.dataset.field;
                    if (field) {
                        rowData[field] = input.value;
                    }
                });
                
                changes.push(rowData);
            });
            
            if (changes.length === 0) {
                showNotification('No changes to save', 'warning');
                return;
            }
            
            // Show confirmation modal
            showConfirmModal(
                'Save Changes',
                `Are you sure you want to save ${changes.length} item(s) changes?`,
                async () => {
                    await performSaveDetails(trxUid, changes);
                }
            );
        }

        // Perform actual save
        async function performSaveDetails(trxUid, changes) {
            const overlay = showLoadingOverlay('Saving changes...');
            
            try {
                console.log('Saving detail changes:', changes);
                
                const response = await fetch('/material/received/update-details', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        trx_uid: trxUid,
                        changes: changes 
                    })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                console.log('Save response:', data);
                
                overlay.remove();
                
                if (data.success) {
                    showNotification(`✓ Success! ${data.updated_count || changes.length} item(s) saved.`, 'success');
                    // Reload the details to show updated data
                    setTimeout(() => {
                        loadItemDetails(trxUid);
                    }, 500);
                } else {
                    showNotification('Failed to save: ' + (data.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                overlay.remove();
                console.error('Error saving changes:', error);
                showNotification('Error saving changes: ' + error.message, 'error');
            }
        }


        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol Period (support both mobile and desktop)
            const btnPeriodButtons = document.querySelectorAll('.btn-period');
            btnPeriodButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    openPeriodModal();
                });
            });

            // Note: New button now uses dropdown - no direct event listener needed

            // Variable untuk menyimpan row yang dipilih
            let selectedRowTrxUid = null;
            let selectedRowDocNo = null;

            // Fungsi untuk select row di grid (single click)
            window.selectRow = function(trxUid, docNo, status) {
                // Hapus selection dari semua row
                document.querySelectorAll('.row-selectable').forEach(row => {
                    row.classList.remove('bg-blue-100', 'selected-row');
                });
                
                // Tambahkan selection ke row yang diklik
                const selectedRow = document.getElementById('row-' + trxUid);
                if (selectedRow) {
                    selectedRow.classList.add('bg-blue-100', 'selected-row');
                }
                
                // Simpan data row yang dipilih
                selectedRowTrxUid = trxUid;
                selectedRowDocNo = docNo;
                
                const isVerified = status && (status.includes('Verified') || status.includes('verified'));
                
                // Tombol Edit (desktop)
                const btnEdit = document.getElementById('btnEdit');
                if (btnEdit) {
                    if (isVerified) {
                        btnEdit.disabled = true;
                        btnEdit.classList.add('opacity-50', 'cursor-not-allowed');
                        btnEdit.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
                        btnEdit.title = 'Edit tidak tersedia untuk status: ' + status;
                    } else {
                        btnEdit.disabled = false;
                        btnEdit.classList.remove('opacity-50', 'cursor-not-allowed');
                        btnEdit.classList.add('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
                        btnEdit.title = 'Edit selected document';
                    }
                }
                
                // Tombol Edit (mobile)
                const btnEditMobile = document.getElementById('btnEditMobile');
                if (btnEditMobile) {
                    if (isVerified) {
                        btnEditMobile.disabled = true;
                        btnEditMobile.classList.add('opacity-50', 'cursor-not-allowed');
                        btnEditMobile.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
                        btnEditMobile.title = 'Edit tidak tersedia untuk status: ' + status;
                    } else {
                        btnEditMobile.disabled = false;
                        btnEditMobile.classList.remove('opacity-50', 'cursor-not-allowed');
                        btnEditMobile.classList.add('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
                        btnEditMobile.title = 'Edit selected document';
                    }
                }
            };

            // Wrapper untuk double click dengan validasi status
            window.openDetailWithStatusCheck = function(docNo, status) {
                // Cek apakah status adalah Dept Verified
                if (status && (status.includes('Verified') || status.includes('verified'))) {
                    customAlert('Edit tidak diizinkan untuk data dengan status: ' + status, 'Warning');
                    return;
                }
                
                openDetail(docNo);
            };

            // Fungsi untuk edit row yang dipilih (sama dengan double click)
            window.editSelectedRow = function() {
                if (!selectedRowDocNo) {
                    customAlert('Silakan pilih data terlebih dahulu!', 'Warning');
                    return;
                }
                
                // Panggil fungsi openDetail yang sama dengan double click
                openDetail(selectedRowDocNo);
            };

            // Tombol Save
            const btnSave = document.getElementById('btnSave');
            if (btnSave) {
                btnSave.addEventListener('click', function() {
                    // Get all expanded detail rows
                    const expandedRows = document.querySelectorAll('.detail-row[style*="display: table-row"]');
                    
                    if (expandedRows.length === 0) {
                        showNotification('Please expand and edit item details first', 'warning');
                        return;
                    }
                    
                    // Get TRX_UID from first expanded row
                    const trxUid = expandedRows[0].id.replace('detail-', '');
                    
                    // Trigger save for the expanded detail
                    saveDetailChanges(trxUid);
                });
            }

            // Tombol Cancel
            const btnCancel = document.getElementById('btnCancel');
            if (btnCancel) {
                btnCancel.addEventListener('click', function() {
                    if (confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                        window.location.reload();
                    }
                });
            }
            
            // Load document series saat page load
            loadDocumentSeries();
        });

        // Edit Form Functions
        
        let currentDocument = null;
        let currentItems = [];
        let isEditMode = false;
        let selectedDocType = null;

        // Open detail view
        async function openDetail(docNo = null, docType = null) {
            isEditMode = docNo !== null;
            selectedDocType = docType;
            
            // Hide list view and filter, show detail view
            document.getElementById('filter-section').style.display = 'none';
            document.getElementById('view-list').style.display = 'none';
            document.getElementById('view-detail').style.display = 'flex';
            
            if (isEditMode) {
                // Load existing document
                try {
                    const response = await fetch(`/material/received/show/${docNo}`);
                    const data = await response.json();
                    
                    if (data.success) {
                        currentDocument = data.document;
                        currentItems = data.items || [];
                        
                        // ✅ Set global variables from loaded document
                        currentTRX_UID = currentDocument.TRX_UID || null;
                        currentDocSeries = currentDocument.SeriesNum || 0;
                        currentPeriodeCode = currentDocument.Periode || {{ $periode ?? 0 }};
                        currentDocStatus = currentDocument.LastDocStatus || 1;
                        
                        // ✅ IMPORTANT: Set selectedDocType from document data to avoid "Please select document type" error
                        // This ensures edit mode has proper document type context
                        if (!selectedDocType && currentDocument.SeriesNum) {
                            // Build minimal docType object from existing document
                            selectedDocType = {
                                series: currentDocument.SeriesNum,
                                name: currentDocument.DocSeries || 'Document',
                                code: 'EXISTING',
                                icon: '📄'
                            };
                        }
                        
                        populateForm();
                    } else {
                        await customAlert('Failed to load document: ' + data.message, 'Error');
                        handleBack();
                    }
                } catch (error) {
                    console.error('Error loading document:', error);
                    await customAlert('Error loading document. Please try again.', 'Error');
                    handleBack();
                }
            } else {
                // New document mode
                currentDocument = null;
                currentItems = [];
                
                // ✅ Check if document type is selected for new document
                if (!selectedDocType) {
                    await customAlert('Please select a document type first', 'Warning');
                    handleBack();
                    return;
                }
                
                // Set global variables for new document
                currentTRX_UID = null; // New document doesn't have TRX_UID yet
                currentDocSeries = selectedDocType?.series || 0;
                // Keep currentPeriodeCode from server (already initialized from PHP)
                // If not set, it will use value from {{ $periode }}
                if (!currentPeriodeCode) {
                    currentPeriodeCode = {{ $periode ?? 0 }};
                }
                currentDocStatus = 1; // Default: Draft/Open
                
                // Generate DocNo based on selected document type
                if (selectedDocType) {
                    console.log('Generating DocNo for type:', selectedDocType);
                    await generateNewDocNo(selectedDocType.code);
                } else {
                    await generateNewDocNo();
                }
                
                populateForm();
            }
            
            // Load departments
            await loadDepartments();
        }

        // Make selectReceivedDocumentType available globally (setelah openDetail didefinisikan)
        window.selectReceivedDocumentType = selectReceivedDocumentType;

        // Capture form data for change tracking
        function captureFormData() {
            originalFormData = {
                docNo: document.getElementById('docNoInput').value,
                docDate: document.getElementById('docDateInput').value,
                refNumber: document.getElementById('refNumberInput').value,
                remark: document.getElementById('remarkTextarea').value,
                items: JSON.stringify(currentItems)
            };
            hasFormChanged = false;
        }

        // Mark form as changed
        function markFormChanged() {
            hasFormChanged = true;
        }

        // Attach change listeners to form inputs
        function attachFormChangeListeners() {
            const inputs = ['docDateInput', 'refNumberInput', 'remarkTextarea'];
            inputs.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('input', markFormChanged);
                }
            });
        }

        // Populate form with data
        function populateForm() {
            if (currentDocument) {
                document.getElementById('docNoInput').value = currentDocument.DocNo || '';
                document.getElementById('docDateInput').value = currentDocument.TRX_Date ? currentDocument.TRX_Date.split('T')[0] : '';
                document.getElementById('remarkTextarea').value = currentDocument.Remarks || '';
                
                // Update status badge
                updateStatusBadge(currentDocument.DataStatus || 'Open Data');
                
                // Populate items table
                populateItemsTable();
                
                // Use saved RefNumber from database
                const savedRefNo = currentDocument.RefNumber || '';
                document.getElementById('refNumberInput').value = savedRefNo;
            } else {
                // New document - set defaults
                document.getElementById('docDateInput').value = new Date().toISOString().split('T')[0];
                document.getElementById('refNumberInput').value = '';
                document.getElementById('remarkTextarea').value = '';
                updateStatusBadge('Open Data');
                
                // Show document type info if selected
                if (selectedDocType) {
                    const docTypeInfo = document.getElementById('docTypeInfo');
                    docTypeInfo.innerHTML = `
                        <span class="inline-flex items-center px-2.5 py-1 bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 border border-emerald-300 rounded text-xs font-medium shadow-sm">
                            <span style="font-size: 14px; margin-right: 4px;">${selectedDocType.icon}</span>
                            <span class="font-semibold">${selectedDocType.name}</span>
                            <span class="mx-1.5 text-emerald-400">•</span>
                            <span class="text-[10px] opacity-75">Series: ${selectedDocType.series}</span>
                        </span>
                    `;
                } else {
                    document.getElementById('docTypeInfo').innerHTML = '';
                }
                
                populateItemsTable();
            }

            // Capture initial form data and attach listeners
            captureFormData();
            attachFormChangeListeners();
        }

        // Populate items table
        function populateItemsTable() {
            const tbody = document.getElementById('itemTableBody');
            tbody.innerHTML = '';
            
            if (currentItems.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" class="px-4 py-8 text-center text-gray-400 text-xs">No items selected. Select items from Item PO/PR to begin.</td></tr>';
                return;
            }
            
            currentItems.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-blue-50 transition-colors group cursor-pointer';
                row.dataset.index = index;
                row.dataset.itemCode = item.ItemCode || '';
                
                // Add double click handler for edit
                row.addEventListener('dblclick', function(e) {
                    // Don't trigger if clicking on input/button
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'BUTTON' || e.target.closest('button')) {
                        return;
                    }
                    openItemEditModal(index);
                });
                
                row.innerHTML = `
                    <td class="px-3 py-2.5 text-center border-r border-gray-200">
                        <button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" onclick="event.stopPropagation(); openItemPOPRLookup()" title="Add Item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </td>
                    <td class="px-3 py-2.5 text-center border-r border-gray-200">
                        <button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" onclick="event.stopPropagation(); deleteRow(this)" title="Delete item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </td>
                    <td class="px-3 py-2.5 text-center border-r border-gray-200">
                        <button type="button" class="text-gray-600 hover:text-gray-800 font-mono text-xs font-semibold" onclick="event.stopPropagation(); viewItemLog(${index})" title="View Log">L</button>
                    </td>
                    <td class="px-3 py-2.5 border-r border-gray-200">
                        <span class="text-xs text-gray-700">${item.DocPurchase || ''}</span>
                    </td>
                    <td class="px-3 py-2.5 border-r border-gray-200">
                        <span class="text-xs text-blue-600 font-medium">${item.ItemCode || ''}</span>
                    </td>
                    <td class="px-3 py-2.5 border-r border-gray-200">
                        <span class="text-xs text-gray-700">${item.ItemName || ''}</span>
                    </td>
                    <td class="px-3 py-2.5 text-center border-r border-gray-200">
                        <span class="text-xs text-gray-600">${item.Brand || ''}</span>
                    </td>
                    <td class="px-3 py-2.5 text-center border-r border-gray-200">
                        <input type="number" class="w-20 px-2 py-1 border border-gray-300 rounded text-right text-xs qty-receive" value="${item.QtyTotal || 0}" step="0.01" min="0" onclick="event.stopPropagation()" onchange="updateItemQty(${index}, this.value)" title="Received Quantity">
                    </td>
                    <td class="px-3 py-2.5 text-center border-r border-gray-200">
                        <span class="text-xs text-gray-700">${item.UnitContent || ''}</span>
                    </td>
                    <td class="px-3 py-2.5">
                        <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded text-xs item-remark" value="${item.LineRemark || ''}" placeholder="Item Remark" onclick="event.stopPropagation()" onchange="updateItemRemark(${index}, this.value)">
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Update status badge
        function updateStatusBadge(status) {
            const badge = document.getElementById('statusBadge');
            let className = 'inline-block px-2.5 py-1 border rounded text-xs font-semibold';
            
            if (status === 'Draft' || status === 'Open Data') {
                className += ' bg-emerald-100 text-emerald-700 border-emerald-300';
            } else if (status.includes('Verified') || status.includes('Approved')) {
                className += ' bg-green-100 text-green-700 border-green-300';
            } else if (status.includes('Closed')) {
                className += ' bg-gray-100 text-gray-700 border-gray-300';
            } else {
                className += ' bg-blue-100 text-blue-700 border-blue-300';
            }
            
            badge.className = className;
            badge.textContent = 'Status: ' + status;
        }

        // Generate new document number
        /**
         * ✅ Generate DocNo untuk Material Received
         * 
         * Hanya 2 series yang auto-generate:
         * - MEI-PO (234): Bukti Penerimaan Barang Pembelian
         * - MEI-NON (240): Konfirmasi Penerimaan Non Barang/Jasa
         * 
         * Series lainnya: Manual input (belum ada konfigurasi)
         */
        async function generateNewDocNo(docTypeCode = null) {
            try {
                const date = document.getElementById('docDateInput').value || new Date().toISOString().split('T')[0];
                const docNoInput = document.getElementById('docNoInput');
                
                // Build URL with optional type parameter
                let url = `/material/received/generate-docno?date=${date}`;
                if (docTypeCode) {
                    url += `&type=${docTypeCode}`;
                }
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    // Check jika perlu manual input
                    if (data.manualInput) {
                        // Series belum tersedia - enable manual input
                        docNoInput.value = '';
                        docNoInput.disabled = false;
                        docNoInput.placeholder = 'Enter DocNo manually (series not configured)';
                        docNoInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                        docNoInput.classList.add('bg-white');
                        docNoInput.style.backgroundColor = '#ffffff';
                        docNoInput.style.cursor = 'text';
                        
                        console.log('⚠️ Series not configured - Manual input required:', {
                            docType: docTypeCode,
                            message: data.message
                        });
                        
                        // Show info message to user
                        await customAlert(
                            data.message || 'Document series not configured yet. Please enter DocNo manually.',
                            'Manual Input Required'
                        );
                    } else {
                        // Auto-generated DocNo
                        docNoInput.value = data.docNo;
                        docNoInput.disabled = true;
                        docNoInput.classList.add('bg-gray-100', 'cursor-not-allowed');
                        docNoInput.classList.remove('bg-white');
                        
                        console.log('✅ DocNo auto-generated:', {
                            docNo: data.docNo,
                            series: data.series,
                            docType: docTypeCode
                        });
                    }
                    
                    // Show document type info if available
                    if (selectedDocType) {
                        console.log('Document Type:', selectedDocType.name);
                        console.log('Series:', selectedDocType.series);
                    }
                } else {
                    // Error from server
                    docNoInput.value = '';
                    docNoInput.disabled = false;
                    docNoInput.placeholder = 'Enter DocNo manually';
                    
                    await customAlert(
                        'Failed to generate document number: ' + (data.message || 'Unknown error'),
                        'Error'
                    );
                }
            } catch (error) {
                console.error('❌ Error generating doc number:', error);
                
                // On error, allow manual input
                const docNoInput = document.getElementById('docNoInput');
                docNoInput.value = '';
                docNoInput.disabled = false;
                docNoInput.placeholder = 'Enter DocNo manually (auto-generate failed)';
                docNoInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                docNoInput.classList.add('bg-white');
            }
        }

        // Load departments for dropdowns
        async function loadDepartments() {
            try {
                const response = await fetch('/material/received/departments');
                const data = await response.json();
                
                if (data.success) {
                    const fromDept = document.getElementById('fromDeptSelect');
                    const toDept = document.getElementById('toDeptSelect');
                    
                    fromDept.innerHTML = '<option value="">- Select Dept -</option>';
                    toDept.innerHTML = '<option value="">- Select Dept -</option>';
                    
                    data.departments.forEach(dept => {
                        const option1 = new Option(dept.Department, dept.Id);
                        const option2 = new Option(dept.Department, dept.Id);
                        fromDept.add(option1);
                        toDept.add(option2);
                    });
                    
                    // Set selected values if editing
                    if (currentDocument) {
                        fromDept.value = currentDocument.DeptIdFrom || '';
                        toDept.value = currentDocument.DeptIdTo || '';
                    }
                }
            } catch (error) {
                console.error('Error loading departments:', error);
            }
        }

        // Handle back button
        async function handleBack() {
            // Only show confirmation if form has been changed
            if (hasFormChanged) {
                const confirmed = await customConfirm('Are you sure you want to go back? Unsaved changes will be lost.', 'Confirm Back');
                if (!confirmed) return;
            }
            
            document.getElementById('view-detail').style.display = 'none';
            document.getElementById('filter-section').style.display = 'block';
            document.getElementById('view-list').style.display = 'flex';
            currentDocument = null;
            currentItems = [];
            hasFormChanged = false;
            originalFormData = {};
            
            // Reset selected row
            selectedRowTrxUid = null;
            selectedRowDocNo = null;
            
            // Hapus highlight dari semua row
            document.querySelectorAll('.row-selectable').forEach(row => {
                row.classList.remove('bg-blue-100', 'selected-row');
            });
            
            // Disable tombol Edit lagi (desktop)
            const btnEdit = document.getElementById('btnEdit');
            if (btnEdit) {
                btnEdit.disabled = true;
                btnEdit.classList.add('opacity-50', 'cursor-not-allowed');
                btnEdit.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
            }
            
            // Disable tombol Edit lagi (mobile)
            const btnEditMobile = document.getElementById('btnEditMobile');
            if (btnEditMobile) {
                btnEditMobile.disabled = true;
                btnEditMobile.classList.add('opacity-50', 'cursor-not-allowed');
                btnEditMobile.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
            }
        }

        // Handle save button
        async function handleSave() {
            const confirmed = await customConfirm('Save changes to this document?', 'Confirm Save');
            if (!confirmed) return;
            
            try {
                // Collect form data
                const formData = {
                    series_num: currentDocSeries || 0,
                    doc_no: document.getElementById('docNoInput').value.trim(),
                    trx_date: document.getElementById('docDateInput').value,
                    dept_id: parseInt(document.getElementById('toDeptSelect').value) || 0,
                    dept_from: parseInt(document.getElementById('fromDeptSelect').value) || 0,
                    reff_no: document.getElementById('refNumberInput')?.value || '',
                    remarks: document.getElementById('remarkTextarea')?.value || '',
                    periode: currentPeriodeCode || 0,
                    doc_status: currentDocStatus || 1,
                    items: []
                };

                // Validate required fields
                if (!formData.doc_no) {
                    await customAlert('Doc No is required', 'Validation Error');
                    return;
                }
                if (!formData.trx_date) {
                    await customAlert('Doc Date is required', 'Validation Error');
                    return;
                }
                if (formData.dept_id === 0) {
                    await customAlert('Please select To Dept', 'Validation Error');
                    return;
                }

                // Collect items from table rows (get current values from DOM)
                const tbody = document.getElementById('itemTableBody');
                const rows = tbody ? tbody.querySelectorAll('tr') : [];
                
                rows.forEach((row, index) => {
                    // Skip the "No items" row if exists or use data-item-code
                    const itemCode = row.dataset.itemCode;
                    if (!itemCode || !itemCode.trim()) return;
                    
                    // Get values from table cells
                    // Column order: + | X | L | PO No | Item Code | Item Name | Brand | Received Qty | Unit Received | Item Remark
                    const docPurchase = row.querySelector('td:nth-child(4) span')?.textContent.trim() || '';  // PO No
                    const itemName = row.querySelector('td:nth-child(6) span')?.textContent.trim() || '';     // Item Name
                    const brand = row.querySelector('td:nth-child(7) span')?.textContent.trim() || '';        // Brand
                    const qtyReceive = parseFloat(row.querySelector('td:nth-child(8) input.qty-receive')?.value || 0); // Received Qty
                    const unitReceived = row.querySelector('td:nth-child(9) span')?.textContent.trim() || ''; // Unit Received
                    const lineRemark = row.querySelector('td:nth-child(10) input.item-remark')?.value || ''; // Item Remark
                    
                    // Find corresponding item from currentItems to get additional data
                    const currentItem = currentItems.find(item => item.ItemCode === itemCode);
                    
                    if (currentItem) {
                        formData.items.push({
                            item_code: itemCode,
                            line_uid_po: currentItem.LineUIDPO || '',
                            qty_pack: 0,                          // Not used in current form
                            uom_pack: '',                         // Not used in current form
                            qty_per_pack: 1,                      // Default to 1
                            qty_total: qtyReceive,                // Use Qty Receive as Qty Total
                            uom_content_id: 1,                    // ✅ FIX: Use ID instead of string (1 = PCS default)
                            currency_id: 1,                       // ✅ FIX: Use ID instead of string (1 = IDR default)
                            price: parseFloat(currentItem.Price) || 0,
                            doc_no_app: currentItem.DocPurchase || '',  // ✅ Get from currentItem instead of DOM
                            item_receive: 0,                      // ✅ FIX: Use 0 instead of empty string
                            use_start: 0,                         // ✅ FIX: Use 0 instead of empty string
                            line_remark: lineRemark
                        });
                    }
                });

                if (formData.items.length === 0) {
                    await customAlert('Please add at least one item', 'Validation Error');
                    return;
                }

                // Determine if this is create or update
                const isUpdate = currentTRX_UID && currentTRX_UID.trim() !== '';
                const url = isUpdate 
                    ? `/material/received/update/${currentTRX_UID}`
                    : '/material/received/store';
                const method = isUpdate ? 'PUT' : 'POST';

                // Send request (no loading alert needed)
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (result.success) {
                    await customAlert(result.message || 'Document saved successfully', 'Success');
                    
                    // Reset change tracking
                    hasFormChanged = false;
                    
                    // Reload page to show updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    let errorMsg = result.message || 'Failed to save document';
                    
                    // Show validation errors if any
                    if (result.errors) {
                        const errors = Object.values(result.errors).flat();
                        errorMsg += '\n\n' + errors.join('\n');
                    }
                    
                    await customAlert(errorMsg, 'Error');
                }
                
            } catch (error) {
                console.error('Error saving document:', error);
                await customAlert('Network error: ' + error.message, 'Error');
            }
        }

        // Handle cancel button
        async function handleCancel() {
            // Only show confirmation if form has been changed
            if (hasFormChanged) {
                const confirmed = await customConfirm('Cancel editing? Unsaved changes will be lost.', 'Confirm Cancel');
                if (!confirmed) return;
            }
            
            await handleBack();
        }

        // Add new item
        function addNewItem() {
            document.getElementById('itemModal').style.display = 'flex';
            searchItems();
        }

        // Remove item
        function removeItem(index) {
            if (confirm('Remove this item?')) {
                currentItems.splice(index, 1);
                populateItemsTable();
                markFormChanged(); // Track change
            }
        }

        // Update item quantity
        function updateItemQty(index, qty) {
            currentItems[index].QtyTotal = parseFloat(qty) || 0;
            markFormChanged(); // Track change
        }

        // Update item remark
        function updateItemRemark(index, remark) {
            currentItems[index].LineRemark = remark;
            markFormChanged(); // Track change
        }

        // Update item job order
        function updateItemJobOrder(index, jobOrder) {
            if (!currentItems[index]) return;
            currentItems[index].JobOrder = jobOrder;
            markFormChanged(); // Track change
        }

        // View item log
        function viewItemLog(index) {
            const item = currentItems[index];
            if (!item) return;
            
            alert(`Item Log for: ${item.ItemName}\n\nThis feature will show item transaction history.\n(Under development)`);
            // TODO: Implement item log modal
        }

        // Search items
        async function searchItems() {
            const searchText = document.getElementById('itemSearch').value;
            const tbody = document.getElementById('itemModalBody');
            
            tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-4 text-center text-gray-400">Loading...</td></tr>';
            
            try {
                const response = await fetch(`/material/received/search-items?search=${encodeURIComponent(searchText)}`);
                const data = await response.json();
                
                if (data.success && data.items.length > 0) {
                    tbody.innerHTML = '';
                    data.items.forEach(item => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-blue-50 cursor-pointer';
                        row.onclick = () => selectItem(item);
                        row.innerHTML = `
                            <td class="px-4 py-2">${item.ItemCode || ''}</td>
                            <td class="px-4 py-2">${item.ItemName || ''}</td>
                            <td class="px-4 py-2">${item.Brand || ''}</td>
                            <td class="px-4 py-2">${item.UnitContent || ''}</td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">No items found</td></tr>';
                }
            } catch (error) {
                console.error('Error searching items:', error);
                tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-red-500">Error loading items</td></tr>';
            }
        }

        // Select item from modal
        function selectItem(item) {
            currentItems.push({
                ItemCode: item.ItemCode,
                ItemName: item.ItemName,
                Brand: item.Brand || '',
                UnitContent: item.UnitContent || '',
                QtyTotal: 0,
                LineRemark: ''
            });
            closeItemModal();
            populateItemsTable();
            markFormChanged(); // Track change
        }

        // Close item modal
        function closeItemModal() {
            document.getElementById('itemModal').style.display = 'none';
        }

        // Open supplier lookup
        function openSupplierLookup() {
            document.getElementById('supplierModal').style.display = 'flex';
            searchSuppliers();
        }

        // Open reference number lookup (for future implementation)
        // Item Lookup Modal Functions (Ref No)
        let selectedItems = [];
        
        async function openRefLookup() {
            // Update modal title with current document type
            let docTypeName = 'Material Received';
            if (selectedDocType && selectedDocType.name) {
                docTypeName = selectedDocType.name;
            } else if (window.selectedReceivedDocType && window.selectedReceivedDocType.name) {
                docTypeName = window.selectedReceivedDocType.name;
            }
            document.getElementById('itemLookupTitle').textContent = `Find dan choice Item Goods for Document : ${docTypeName}`;
            
            // Clear previous selections
            selectedItems = [];
            
            // Show modal
            document.getElementById('itemLookupModal').style.display = 'flex';
            
            // Focus search input
            setTimeout(() => {
                document.getElementById('itemLookupSearch').focus();
            }, 100);
            
            // Load items
            await searchItemsLookup();
        }
        
        async function searchItemsLookup() {
            const searchText = document.getElementById('itemLookupSearch').value.trim();
            const tbody = document.getElementById('itemLookupBody');
            
            tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center"><div class="flex flex-col items-center gap-3"><svg class="w-8 h-8 text-gray-300 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span class="text-gray-400 text-sm">Loading items...</span></div></td></tr>';
            
            try {
                // Use empty string or '%' to get all items if no search keyword
                const searchParam = searchText || '%';
                console.log('Searching items with keyword:', searchParam);
                
                const response = await fetch(`/material/received/search-items?search=${encodeURIComponent(searchParam)}`);
                const data = await response.json();
                
                console.log('API Response:', data);
                
                if (data.success && data.items && data.items.length > 0) {
                    tbody.innerHTML = '';
                    data.items.forEach((item, index) => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-blue-50 transition-colors cursor-pointer';
                        row.innerHTML = `
                            <td class="px-2 py-2 text-center">
                                <input type="checkbox" 
                                    class="w-3.5 h-3.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer"
                                    onchange="toggleItemSelection('${item.ItemCode || ''}', '${(item.ItemName || '').replace(/'/g, "\\'")}', this.checked)"
                                    id="item_${index}">
                            </td>
                            <td class="px-2 py-2 text-gray-700">${item.ItemCode || ''}</td>
                            <td class="px-2 py-2 text-gray-600">${item.ItemName || ''}</td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    updateItemCounter();
                } else {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="3" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <div class="text-center">
                                        <p class="text-gray-500 font-medium mb-1">No items found</p>
                                        <p class="text-gray-400 text-sm">Try searching with different keywords or use '%' to show all items</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error searching items:', error);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-16 h-16 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="text-center">
                                    <p class="text-red-500 font-medium mb-1">Error loading items</p>
                                    <p class="text-gray-400 text-sm">${error.message || 'Please try again'}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            }
        }
        
        function clearItemLookupSearch() {
            document.getElementById('itemLookupSearch').value = '';
            searchItemsLookup();
        }
        
        function toggleItemSelection(itemCode, itemName, isChecked) {
            if (isChecked) {
                // Add to selected items if not already present
                if (!selectedItems.find(item => item.code === itemCode)) {
                    selectedItems.push({ code: itemCode, name: itemName });
                }
            } else {
                // Remove from selected items
                selectedItems = selectedItems.filter(item => item.code !== itemCode);
            }
            updateItemCounter();
        }
        
        function choiceAllItems() {
            const checkboxes = document.querySelectorAll('#itemLookupBody input[type="checkbox"]');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
                cb.dispatchEvent(new Event('change'));
            });
        }
        
        function updateItemCounter() {
            const counter = document.getElementById('itemLookupCounter');
            counter.textContent = selectedItems.length;
        }
        
        function confirmItemSelection() {
            if (selectedItems.length === 0) {
                alert('Please select at least one item');
                return;
            }
            
            // Set reference number to first selected item code
            // Or combine multiple item codes
            const refNo = selectedItems.map(item => item.code).join(', ');
            document.getElementById('refNumberInput').value = refNo;
            
            // Optionally add selected items to the table
            // addItemsToTable(selectedItems);
            
            closeItemLookupModal();
            markFormChanged(); // Track change
        }
        
        function closeItemLookupModal() {
            document.getElementById('itemLookupModal').style.display = 'none';
            selectedItems = [];
        }
        
        function exportItemsToExcel() {
            // TODO: Implement Excel export
            alert('Excel export feature - Coming soon');
        }
        
        function showAttachments() {
            // TODO: Implement attachment viewer
            alert('Attachment viewer - Coming soon');
        }

        // Search suppliers
        async function searchSuppliers() {
            const searchText = document.getElementById('supplierSearch').value;
            const tbody = document.getElementById('supplierModalBody');
            
            tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-4 text-center text-gray-400">Loading...</td></tr>';
            
            try {
                const response = await fetch(`/material/received/suppliers?search=${encodeURIComponent(searchText)}`);
                const data = await response.json();
                
                if (data.success && data.data.length > 0) {
                    tbody.innerHTML = '';
                    data.data.forEach(supplier => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-blue-50 cursor-pointer';
                        row.onclick = () => selectSupplier(supplier);
                        row.innerHTML = `
                            <td class="px-4 py-2">${supplier.BP_Code || ''}</td>
                            <td class="px-4 py-2">${supplier.Name || ''}</td>
                            <td class="px-4 py-2">${supplier.Address || ''}</td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No suppliers found</td></tr>';
                }
            } catch (error) {
                console.error('Error searching suppliers:', error);
                tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-red-500">Error loading suppliers</td></tr>';
            }
        }

        // Select supplier
        function selectSupplier(supplier) {
            document.getElementById('supplierInput').value = supplier.Name || '';
            closeSupplierModal();
        }

        // Close supplier modal
        function closeSupplierModal() {
            document.getElementById('supplierModal').style.display = 'none';
        }

        // Period Modal Functions
        
        let allPeriods = [];
        let selectedPeriod = null;

        // Open period modal
        async function openPeriodModal() {
            document.getElementById('periodModal').style.display = 'flex';
            await loadPeriods();
        }

        // Period sorting variables
        let currentSortColumn = 'PeriodCode';
        let currentSortOrder = 'DESC';

        // Load periods from backend using V_FA_mPeriod view
        async function loadPeriods(sortBy = null, sortOrder = null) {
            if (sortBy) currentSortColumn = sortBy;
            if (sortOrder) currentSortOrder = sortOrder;
            
            const tbody = document.getElementById('periodTableBody');
            tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-4 text-center text-gray-400">Loading...</td></tr>';
            
            try {
                const url = `/material/received/periods?sort_by=${currentSortColumn}&sort_order=${currentSortOrder}`;
                console.log('Loading periods from:', url);
                
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                console.log('Periods data:', data);
                
                if (data.success && data.periods && data.periods.length > 0) {
                    allPeriods = data.periods;
                    displayPeriods(allPeriods);
                } else if (data.success && data.periods && data.periods.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No periods found</td></tr>';
                } else {
                    tbody.innerHTML = `<tr><td colspan="3" class="px-4 py-8 text-center text-red-500">Error: ${data.message || 'Unknown error'}</td></tr>`;
                }
            } catch (error) {
                console.error('Error loading periods:', error);
                tbody.innerHTML = `<tr><td colspan="3" class="px-4 py-8 text-center text-red-500">Error: ${error.message}</td></tr>`;
            }
        }

        // Sort periods by column
        function sortPeriods(column) {
            // Toggle sort order if same column, otherwise default to DESC
            if (currentSortColumn === column) {
                currentSortOrder = currentSortOrder === 'DESC' ? 'ASC' : 'DESC';
            } else {
                currentSortOrder = 'DESC';
            }
            
            // Update sort indicators
            document.querySelectorAll('.sort-indicator').forEach(indicator => {
                const col = indicator.getAttribute('data-column');
                if (col === column) {
                    indicator.textContent = currentSortOrder === 'DESC' ? '↓' : '↑';
                } else {
                    indicator.textContent = '↕';
                }
            });
            
            // Reload periods with new sorting
            loadPeriods(column, currentSortOrder);
        }

        // Display periods in table
        function displayPeriods(periods) {
            const tbody = document.getElementById('periodTableBody');
            const currentPeriod = '{{ $periode ?? date("Ym") }}';
            tbody.innerHTML = '';
            
            if (!periods || periods.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <span class="text-gray-400 text-sm">No periods found</span>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }
            
            periods.forEach((period, index) => {
                const row = document.createElement('tr');
                const isCurrentPeriod = period.PeriodCode == currentPeriod;
                
                row.className = isCurrentPeriod 
                    ? 'selected-period cursor-pointer transition-all' 
                    : 'cursor-pointer transition-all hover:shadow-sm';
                row.onclick = () => selectPeriod(period);
                
                // Check if Posted is 1, '1', true, or 'Yes'
                const isPosted = period.Posted === 1 || period.Posted === '1' || period.Posted === true || period.Posted === 'Yes';
                
                row.innerHTML = `
                    <td class="px-4 py-3 text-sm border-r border-gray-100">
                        <div class="flex items-center gap-2">
                            ${isCurrentPeriod ? '<span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-pulse"></span>' : ''}
                            <span class="${isCurrentPeriod ? 'font-semibold text-blue-700' : 'text-gray-700'}">${period.JournalPeriod || ''}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm border-r border-gray-100">
                        <span class="${isCurrentPeriod ? 'font-semibold text-blue-700' : 'text-gray-700'}">${period.PeriodCode || ''}</span>
                    </td>
                    <td class="px-4 py-3 text-sm text-center">
                        ${isPosted 
                            ? '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Posted</span>' 
                            : '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">-</span>'}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Search periods
        function searchPeriods() {
            const searchText = document.getElementById('periodSearch').value.toLowerCase();
            
            if (!searchText) {
                displayPeriods(allPeriods);
                return;
            }
            
            const filtered = allPeriods.filter(period => {
                return (period.JournalPeriod && period.JournalPeriod.toLowerCase().includes(searchText)) ||
                       (period.PeriodCode && period.PeriodCode.toString().includes(searchText));
            });
            
            displayPeriods(filtered);
        }

        // Clear period search
        function clearPeriodSearch() {
            document.getElementById('periodSearch').value = '';
            displayPeriods(allPeriods);
        }

        // Select period
        function selectPeriod(period) {
            selectedPeriod = period;
            
            // Use custom confirmation modal instead of browser default
            showConfirmModal(
                'Change Period',
                `Change period to ${period.JournalPeriod} (${period.PeriodCode})?`,
                () => {
                    savePeriodChange(period);
                }
            );
        }

        // Save period change to backend
        async function savePeriodChange(period) {
            try {
                console.log('Saving period:', period.PeriodCode, period.JournalPeriod);
                
                const response = await fetch('/material/received/save-period', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        period_code: period.PeriodCode,
                        journal_period: period.JournalPeriod
                    })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                console.log('Save period response:', data);
                
                if (data.success) {
                    // Close modal first
                    closePeriodModal();
                    
                    // Show loading overlay
                    const overlay = document.createElement('div');
                    overlay.id = 'period-loading-overlay';
                    overlay.className = 'fixed inset-0 bg-black bg-opacity-75 z-[100] flex items-center justify-center';
                    overlay.innerHTML = `
                        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md text-center">
                            <div class="flex justify-center mb-4">
                                <svg class="animate-spin h-16 w-16 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Changing Period...</h3>
                            <p class="text-gray-600 mb-1">Loading data for <strong class="text-blue-600">${period.JournalPeriod}</strong></p>
                            <p class="text-sm text-gray-500">Period Code: ${period.PeriodCode}</p>
                        </div>
                    `;
                    document.body.appendChild(overlay);
                    
                    // Wait a bit longer to ensure session is saved, then reload
                    setTimeout(() => {
                        console.log('Reloading page with new period:', period.PeriodCode);
                        // Redirect ke URL tanpa parameter date filter untuk force refresh dengan periode baru
                        window.location.href = '{{ route("material.received.index") }}';
                    }, 800);
                } else {
                    alert('Failed to save period: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error saving period:', error);
                alert('Error saving period: ' + error.message);
            }
        }

        // Close period modal
        function closePeriodModal() {
            document.getElementById('periodModal').style.display = 'none';
        }

        // Search on Enter key
        document.addEventListener('DOMContentLoaded', function() {
            const periodSearchInput = document.getElementById('periodSearch');
            if (periodSearchInput) {
                periodSearchInput.addEventListener('keyup', function(event) {
                    if (event.key === 'Enter') {
                        searchPeriods();
                    }
                });
            }
            
            // ✅ Auto-generate RefNumber when department or date changes
            const deptSelect = document.getElementById('toDeptSelect');
            const dateInput = document.getElementById('docDateInput');
            
            if (deptSelect) {
                deptSelect.addEventListener('change', function() {
                    // Only auto-generate for new documents
                    if (!isEditMode) {
                        generateRefNumber();
                    }
                });
            }
            
            if (dateInput) {
                dateInput.addEventListener('change', function() {
                    // Only auto-generate for new documents
                    if (!isEditMode) {
                        generateRefNumber();
                    }
                });
            }
        });

        // ===== Item POPR Lookup Functions =====
        let itemPOPRData = [];
        let selectedItemPOPR = new Set(); // Stores row indices (0-based) instead of ItemCode to support duplicates

        // Open Item POPR Modal
        async function openItemPOPRLookup() {
            const modal = document.getElementById('itemPOPRModal');
            if (!modal) {
                console.error('Item POPR Modal not found');
                return;
            }
            
            // ✅ Check if document type is selected (use selectedDocType for consistency)
            if (!selectedDocType || !selectedDocType.series) {
                await customAlert('Please select a document type first', 'Warning');
                return;
            }
            
            modal.style.display = 'flex';
            selectedItemPOPR.clear();
            updateItemPOPRSelectedCount();
            updateToggleButtonState();
            
            // Get department from form and current doc type series
            const toDept = document.getElementById('toDeptSelect')?.value || '';
            const docSeries = selectedDocType.series || '';
            await loadItemPOPRData('', toDept, docSeries);
        }

        // Close Item POPR Modal
        function closeItemPOPRLookup() {
            const modal = document.getElementById('itemPOPRModal');
            if (modal) {
                modal.style.display = 'none';
                selectedItemPOPR.clear();
                updateItemPOPRSelectedCount();
                updateToggleButtonState();
            }
        }

        // Load Item POPR Data
        async function loadItemPOPRData(search = '', deptId = '', docSeries = '') {
            try {
                const tbody = document.getElementById('itemPOPRTableBody');
                if (!tbody) return;
                
                tbody.innerHTML = `
                    <tr>
                        <td colspan="14" class="px-4 py-8 text-center text-gray-400">
                            <div class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Loading item data...</span>
                            </div>
                        </td>
                    </tr>
                `;
                
                const url = `/material/received/get-item-popr?search=${encodeURIComponent(search)}&dept_id=${deptId}&doc_series=${encodeURIComponent(docSeries)}`;
                const response = await fetch(url);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                
                if (data.success && data.items) {
                    // Filter and sanitize items - remove invalid entries
                    const validItems = data.items.filter(item => {
                        return item && 
                               item.ItemCode && 
                               typeof item.ItemCode === 'string' && 
                               item.ItemCode.trim() !== '';
                    });
                    
                    // Sanitize ItemCode and assign unique rowId to each item
                    validItems.forEach((item, index) => {
                        if (item.ItemCode) {
                            item.ItemCode = item.ItemCode.trim();
                        }
                        item._rowId = index;
                    });
                    
                    itemPOPRData = validItems;
                    displayItemPOPRData(itemPOPRData);
                } else {
                    itemPOPRData = [];
                    tbody.innerHTML = `<tr><td colspan="14" class="px-4 py-8 text-center text-gray-400">No items found</td></tr>`;
                }
            } catch (error) {
                console.error('Error loading item POPR data:', error);
                const tbody = document.getElementById('itemPOPRTableBody');
                if (tbody) {
                    tbody.innerHTML = `<tr><td colspan="14" class="px-4 py-8 text-center text-red-500">Error loading data: ${error.message}</td></tr>`;
                }
            }
        }

        // Display Item POPR Data
        function displayItemPOPRData(items) {
            const tbody = document.getElementById('itemPOPRTableBody');
            if (!tbody) return;
            
            if (!items || items.length === 0) {
                tbody.innerHTML = `<tr><td colspan="14" class="px-4 py-8 text-center text-gray-400">No items found</td></tr>`;
                return;
            }
            
            // Filter out invalid items before rendering
            const validItems = items.filter(item => {
                return item && item.ItemCode && typeof item.ItemCode === 'string' && item.ItemCode.trim() !== '';
            });
            
            tbody.innerHTML = '';
            validItems.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = index % 2 === 0 ? 'bg-white hover:bg-blue-50' : 'bg-gray-50 hover:bg-blue-50';
                row.className += ' border-b border-gray-200 transition-colors cursor-pointer';
                row.setAttribute('data-row-id', item._rowId);
                
                // Sanitize ItemCode
                const itemCode = (item.ItemCode || '').trim();
                const rowId = item._rowId;
                
                // Auto-check if item already exists in detail table
                const itemExistsInDetail = currentItems.some(detailItem => detailItem.ItemCode === itemCode);
                if (itemExistsInDetail && !selectedItemPOPR.has(rowId)) {
                    selectedItemPOPR.add(rowId);
                }
                
                // Check if this specific row is selected
                const isSelected = selectedItemPOPR.has(rowId);
                
                // Make entire row clickable
                row.onclick = function(e) {
                    // Don't toggle if clicking checkbox itself
                    if (e.target.type !== 'checkbox') {
                        const checkbox = this.querySelector('.item-popr-checkbox');
                        if (checkbox) {
                            checkbox.checked = !checkbox.checked;
                            toggleItemPOPRSelection(rowId);
                        }
                    }
                };
                
                row.innerHTML = `
                    <td class="px-2 py-1.5 text-center border border-gray-300" onclick="event.stopPropagation()">
                        <input type="checkbox" class="item-popr-checkbox cursor-pointer w-4 h-4" data-row-id="${rowId}" data-item-code="${itemCode}" onchange="toggleItemPOPRSelection(${rowId})" ${isSelected ? 'checked' : ''}>
                    </td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${itemCode}</td>
                    <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.ItemName || ''}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.Brand || ''}</td>
                    <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.AddSpecification || ''}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${parseFloat(item.QtyPO || 0).toFixed(2)}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${parseFloat(item.QtyReceived || 0).toFixed(2)}</td>
                    <td class="px-2 py-1.5 text-center font-semibold text-blue-600 border border-gray-300">${parseFloat(item.Outstanding || 0).toFixed(2)}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.UnitPO || ''}</td>
                    <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.Vendor || ''}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.DocPurchase || ''}</td>
                    <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.ItemRemarks || ''}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.Cur || ''}</td>
                    <td class="px-2 py-1.5 text-right text-gray-700 border border-gray-300">${parseFloat(item.Price || 0).toFixed(2)}</td>
                `;
                
                tbody.appendChild(row);
            });
            
            // Update counter after auto-checking items that exist in detail table
            updateItemPOPRSelectedCount();
            updateToggleButtonState();
        }

        // Toggle Item POPR Selection
        function toggleItemPOPRSelection(itemCode) {
            if (selectedItemPOPR.has(itemCode)) {
                selectedItemPOPR.delete(itemCode);
            } else {
                selectedItemPOPR.add(itemCode);
            }
            updateItemPOPRSelectedCount();
            updateToggleButtonState();
        }

        // Update Selected Count
        function updateItemPOPRSelectedCount() {
            const countEl = document.getElementById('itemPOPRSelectedCount');
            if (countEl) {
                countEl.innerHTML = `Selected: <strong class="text-blue-500">${selectedItemPOPR.size}</strong> items`;
            }
        }

        // Filter Item POPR
        function filterItemPOPR() {
            const search = document.getElementById('itemPOPRSearch')?.value || '';
            const toDept = document.getElementById('toDeptSelect')?.value || '';
            const docSeries = selectedDocType?.series || '';
            loadItemPOPRData(search, toDept, docSeries);
        }

        // Clear Search
        function clearItemPOPRSearch() {
            document.getElementById('itemPOPRSearch').value = '';
            filterItemPOPR();
        }

        // Toggle Select All / Unselect All with dynamic button
        function toggleSelectAllItemPOPR() {
            if (!itemPOPRData || itemPOPRData.length === 0) {
                customAlert('No items available', 'Warning');
                return;
            }
            
            // Check if ALL rows are selected (not just unique ItemCode)
            const totalRows = itemPOPRData.length;
            const allSelected = selectedItemPOPR.size >= totalRows;
            
            if (allSelected) {
                unselectAllItemPOPR();
            } else {
                selectAllItemPOPR();
            }
        }
        
        // Select All - ALL ROWS including duplicates
        function selectAllItemPOPR() {
            if (!itemPOPRData || itemPOPRData.length === 0) {
                customAlert('No items to select', 'Warning');
                return;
            }
            
            selectedItemPOPR.clear();
            
            // Add ALL row indices to Set
            itemPOPRData.forEach((item) => {
                selectedItemPOPR.add(item._rowId);
            });
            
            // Update all checkboxes in DOM
            const checkboxes = document.querySelectorAll('.item-popr-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = true;
            });
            
            updateItemPOPRSelectedCount();
            updateToggleButtonState();
        }
        
        // Unselect All
        function unselectAllItemPOPR() {
            selectedItemPOPR.clear();
            
            const checkboxes = document.querySelectorAll('.item-popr-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = false;
            });
            
            updateItemPOPRSelectedCount();
            updateToggleButtonState();
        }
        
        // Update toggle button text and style based on selection state
        function updateToggleButtonState() {
            const btn = document.getElementById('btnToggleSelectAllItemPOPR');
            const btnText = document.getElementById('btnToggleSelectAllItemPOPRText');
            
            if (!btn || !btnText || !itemPOPRData || itemPOPRData.length === 0) return;
            
            const totalRows = itemPOPRData.length;
            const selectedCount = selectedItemPOPR.size;
            
            // If ALL rows selected, show Unselect All
            if (selectedCount >= totalRows && selectedCount > 0) {
                btnText.textContent = 'Unchoice All';
                btn.className = 'px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1';
                btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
            } else {
                // Show Select All if any row is unselected
                btnText.textContent = 'Choice All';
                btn.className = 'px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1';
                btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>';
            }
        }

        // Add Selected Items to Detail Table
        // Delete row function
        function deleteRow(button) {
            const row = button.closest('tr');
            if (row) {
                const itemCode = row.querySelector('td:nth-child(5) span')?.textContent || '';
                
                // Remove from currentItems array
                if (itemCode) {
                    currentItems = currentItems.filter(item => item.ItemCode !== itemCode);
                }
                
                row.remove();
                
                // Check if table is now empty
                const tbody = document.getElementById('itemTableBody');
                if (tbody && tbody.querySelectorAll('tr').length === 0) {
                    tbody.innerHTML = '<tr><td colspan="10" class="px-4 py-8 text-center text-gray-400 text-xs">No items selected. Select items from Item PO/PR to begin.</td></tr>';
                }
            }
        }
        
        // ✅ Auto-generate RefNumber dengan format database: NNNN/DEPT/MONTH/YEAR
        async function generateRefNumber() {
            const deptId = document.getElementById('toDeptSelect')?.value;
            const trxDate = document.getElementById('docDateInput')?.value;
            
            if (!deptId || !trxDate) {
                console.log('⚠️ Cannot generate RefNumber: Department or date missing');
                return;
            }
            
            try {
                const response = await fetch('/material/received/get-next-refnumber', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        dept_id: deptId,
                        trx_date: trxDate
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('refNumberInput').value = data.refNumber;
                    console.log('✅ RefNumber generated:', data.refNumber, data.components);
                } else {
                    console.error('❌ Failed to generate RefNumber:', data.message);
                    await customAlert('Failed to generate Ref Number: ' + data.message, 'Error');
                }
            } catch (error) {
                console.error('❌ Error generating RefNumber:', error);
                await customAlert('Error generating Ref Number', 'Error');
            }
        }
        
        // Add Selected Items to Detail Table with duplicate prevention
        function addSelectedItemPOPR() {
            if (selectedItemPOPR.size === 0) {
                customAlert('Please select at least one item', 'Warning');
                return;
            }
            
            const tbody = document.getElementById('itemTableBody');
            if (!tbody) return;
            
            // Clear empty message if exists
            if (currentItems.length === 0) {
                tbody.innerHTML = '';
            }
            
            let addedCount = 0;
            let duplicateCount = 0;
            
            // Get selected items by rowId
            selectedItemPOPR.forEach(rowId => {
                const item = itemPOPRData.find(i => i._rowId === rowId);
                if (item) {
                    // Check for duplicate ItemCode
                    const isDuplicate = currentItems.some(existingItem => existingItem.ItemCode === item.ItemCode);
                    
                    if (isDuplicate) {
                        duplicateCount++;
                        return; // Skip this item
                    }
                    
                    // Add to currentItems array
                    currentItems.push({
                        ItemCode: item.ItemCode,
                        ItemName: item.ItemName,
                        Brand: item.Brand,
                        Outstanding: item.Outstanding,
                        UnitPO: item.UnitPO,
                        ItemRemarks: item.ItemRemarks || '',
                        LineUIDPO: item.LineUIDPO || '',
                        Price: item.Price || 0,
                        Cur: item.Cur || '',
                        DocPurchase: item.DocPurchase || ''
                    });
                    
                    const tr = document.createElement('tr');
                    tr.className = 'border-b border-gray-200 hover:bg-gray-50';
                    
                    tr.innerHTML = `
                        <td class="px-3 py-2 text-center border-r border-gray-200">
                            <button class="btn-icon-table" onclick="openItemPOPRLookup()" title="Add Item">
                                <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </td>
                        <td class="px-3 py-2 text-center border-r border-gray-200">
                            <button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">
                                <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </td>
                        <td class="px-3 py-2 text-center border-r border-gray-200">
                            <input type="checkbox" class="cursor-pointer w-4 h-4">
                        </td>
                        <td class="px-3 py-2 border-r border-gray-200">
                            <input type="text" class="table-input w-full" value="${item.DocPurchase || ''}" placeholder="Doc Purchase" readonly>
                        </td>
                        <td class="px-3 py-2 text-center border-r border-gray-200">
                            <span class="text-blue-600 font-medium">${item.ItemCode || ''}</span>
                        </td>
                        <td class="px-3 py-2 border-r border-gray-200">
                            <span class="text-gray-700">${item.ItemName || ''}</span>
                        </td>
                        <td class="px-3 py-2 text-center border-r border-gray-200">
                            <span class="text-gray-600">${item.Brand || ''}</span>
                        </td>
                        <td class="px-3 py-2 border-r border-gray-200">
                            <input type="number" class="table-input w-full text-right qty-receive" value="${parseFloat(item.Outstanding || 0).toFixed(2)}" step="0.01" max="${item.Outstanding || 0}">
                        </td>
                        <td class="px-3 py-2 text-center border-r border-gray-200">
                            <span class="text-gray-700">${item.UnitPO || ''}</span>
                        </td>
                        <td class="px-3 py-2">
                            <input type="text" class="table-input w-full item-remark" value="${item.ItemRemarks || ''}" placeholder="Add remark...">
                        </td>
                    `;
                    
                    tbody.appendChild(tr);
                    addedCount++;
                }
            });
            
            closeItemPOPRLookup();
            
            // Show notification only for warnings
            if (addedCount === 0 && duplicateCount > 0) {
                customAlert('All selected items already exist in the table.', 'Warning');
            }
            // Success case: silent - no notification needed
        }

        // Sort Table
        let itemPOPRSortState = {
            column: -1,
            ascending: true
        };

        function sortItemPOPRTable(colIndex) {
            if (!itemPOPRData || itemPOPRData.length === 0) return;
            
            // Toggle sort direction if clicking same column
            if (itemPOPRSortState.column === colIndex) {
                itemPOPRSortState.ascending = !itemPOPRSortState.ascending;
            } else {
                itemPOPRSortState.column = colIndex;
                itemPOPRSortState.ascending = true;
            }
            
            // Map column index to data property
            const columnMap = {
                1: 'ItemCode',
                2: 'ItemName',
                3: 'Brand',
                5: 'QtyPO',
                6: 'QtyReceived',
                7: 'Outstanding'
            };
            
            const sortKey = columnMap[colIndex];
            if (!sortKey) return;
            
            const isNumeric = [5, 6, 7].includes(colIndex);
            
            itemPOPRData.sort((a, b) => {
                let valA = a[sortKey];
                let valB = b[sortKey];
                
                if (isNumeric) {
                    valA = parseFloat(valA) || 0;
                    valB = parseFloat(valB) || 0;
                } else {
                    valA = (valA || '').toString().toLowerCase();
                    valB = (valB || '').toString().toLowerCase();
                }
                
                let comparison = 0;
                if (valA > valB) comparison = 1;
                if (valA < valB) comparison = -1;
                
                return itemPOPRSortState.ascending ? comparison : -comparison;
            });
            
            displayItemPOPRData(itemPOPRData);
        }

        // Export to Excel
        function exportItemPOPRToExcel() {
            if (!itemPOPRData || itemPOPRData.length === 0) {
                customAlert('No data to export', 'Warning');
                return;
            }
            
            try {
                // Prepare CSV data
                const headers = [
                    'Item Code',
                    'Item Name',
                    'Brand',
                    'Add Specification',
                    'Qty PO',
                    'Qty Received',
                    'Outstanding',
                    'Uom PO',
                    'Unit PO',
                    'Vendor',
                    'Doc Purchase',
                    'Item Remarks',
                    'Line UIDPO',
                    'Currency',
                    'Price',
                    'Dept Id'
                ];
                
                // Create CSV content
                let csvContent = headers.join('\t') + '\n';
                
                itemPOPRData.forEach(item => {
                    const row = [
                        item.ItemCode || '',
                        item.ItemName || '',
                        item.Brand || '',
                        item.AddSpecification || '',
                        parseFloat(item.QtyPO || 0).toFixed(2),
                        parseFloat(item.QtyReceived || 0).toFixed(7),
                        parseFloat(item.Outstanding || 0).toFixed(7),
                        item.UomPO || '',
                        item.UnitPO || '',
                        item.Vendor || '',
                        item.DocPurchase || '',
                        item.ItemRemarks || '',
                        item.LineUIDPO || '',
                        item.Cur || '',
                        parseFloat(item.Price || 0).toFixed(4),
                        item.DeptId || ''
                    ];
                    
                    // Escape fields that contain tabs or quotes
                    const escapedRow = row.map(field => {
                        const str = String(field);
                        if (str.includes('\t') || str.includes('"') || str.includes('\n')) {
                            return '"' + str.replace(/"/g, '""') + '"';
                        }
                        return str;
                    });
                    
                    csvContent += escapedRow.join('\t') + '\n';
                });
                
                // Create blob and download
                const blob = new Blob([csvContent], { type: 'text/tab-separated-values;charset=utf-8;' });
                const link = document.createElement('a');
                
                if (link.download !== undefined) {
                    const url = URL.createObjectURL(blob);
                    const fileName = `Item_POPR_${new Date().toISOString().slice(0,10)}_${Date.now()}.xls`;
                    
                    link.setAttribute('href', url);
                    link.setAttribute('download', fileName);
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                } else {
                    customAlert('Export not supported in this browser', 'Error');
                }
            } catch (error) {
                console.error('Export error:', error);
                customAlert('Failed to export: ' + error.message, 'Error');
            }
        }
    </script>
    
    <!-- Modal Not Permitted -->
    @include('components.modal-not-permitted')

</body>
</html>
