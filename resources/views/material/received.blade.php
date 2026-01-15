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
                <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-shrink-0">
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
                                
                                <!-- New (Full Width) -->
                                @if(can_perform_action(7, 'ADD'))
                                <button type="button" id="btnNew" class="w-full px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> New
                                </button>
                                @else
                                <button type="button" class="w-full px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> New (No Permission)
                                </button>
                                @endif
                                
                                <!-- Edit & To Excel -->
                                <div class="flex gap-1.5">
                                    @if(can_perform_action(7, 'EDIT'))
                                    <button type="button" id="btnEdit" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                                    </button>
                                    @else
                                    <button type="button" class="flex-1 px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Edit
                                    </button>
                                    @endif
                                    
                                    @if(can_perform_action(7, 'EXPORT'))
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
                                
                                <!-- Cancel & Save -->
                                <div class="flex gap-1.5">
                                    <button type="button" id="btnCancel" class="flex-1 px-3 py-2 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Cancel
                                    </button>
                                    <button type="button" id="btnSave" class="flex-1 px-3 py-2 bg-emerald-600 text-white rounded-lg border border-emerald-600 hover:bg-emerald-700 hover:border-emerald-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Save
                                    </button>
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
                                
                                @if(can_perform_action(7, 'ADD'))
                                <button type="button" id="btnNew" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    New
                                </button>
                                @else
                                <button type="button" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    New
                                </button>
                                @endif
                                
                                @if(can_perform_action(7, 'EDIT'))
                                <button type="button" id="btnEdit" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 hover:border-gray-400 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit
                                </button>
                                @else
                                <button type="button" class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Edit
                                </button>
                                @endif
                                
                                @if(can_perform_action(7, 'EXPORT'))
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
                                
                                <button type="button" id="btnCancel" class="px-3 py-1.5 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Cancel
                                </button>
                                
                                <button type="button" id="btnSave" class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg border border-emerald-600 hover:bg-emerald-700 hover:border-emerald-700 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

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
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Doc References</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Created By</th>
                                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receivedItems as $item)
                                <tr class="hover:bg-gray-50 border-b border-gray-100 cursor-pointer transition-colors" 
                                    data-trx-uid="{{ $item->TRX_UID }}" 
                                    data-docno="{{ $item->DocNo }}"
                                    ondblclick="openDetail('{{ $item->DocNo }}')">
                                    <td class="px-2 py-1.5 text-center">
                                        <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="event.stopPropagation(); toggleDetails('{{ $item->TRX_UID }}')">
                                            <span class="icon-expand">▶</span>
                                        </button>
                                    </td>
                                    <td class="px-2 py-1.5 text-center text-gray-700">{{ date('d/m/Y', strtotime($item->TRX_Date)) }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden md:table-cell">{{ $item->DocSeriesName ?? 'N/A' }}</td>
                                    <td class="px-2 py-1.5 text-center">
                                        <span class="font-semibold text-blue-600">{{ $item->DocNo }}</span>
                                    </td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->RefNumber }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptFrom ?? 'N/A' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptTo ?? 'OFFICE' }}</td>
                                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->Operator ?? 'N/A' }}</td>
                                    <td class="px-2 py-1.5 text-center">
                                        @php
                                            $statusConfig = match($item->LastDocStatus ?? 0) {
                                                1 => ['class' => 'bg-yellow-100 text-yellow-800 border-yellow-200', 'text' => 'Draft'],
                                                2 => ['class' => 'bg-blue-100 text-blue-800 border-blue-200', 'text' => $item->DataStatus ?? 'Processing'],
                                                3 => ['class' => 'bg-green-100 text-green-800 border-green-200', 'text' => $item->DataStatus ?? 'Verified'],
                                                default => ['class' => 'bg-gray-100 text-gray-800 border-gray-200', 'text' => $item->DataStatus ?? 'Unknown']
                                            };
                                        @endphp
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusConfig['class'] }}">
                                            {{ $statusConfig['text'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="detail-row" id="detail-{{ $item->TRX_UID }}" style="display: none;">
                                    <td colspan="9" class="px-0 py-0">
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

                <!-- Form Edit -->
                <section id="view-detail" class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
                    <!-- Toolbar -->
                    <div class="border-b border-gray-200 p-3 sm:p-4 bg-gray-50 flex-shrink-0">
                        <div class="flex flex-wrap gap-2">
                            <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm font-medium transition-colors flex items-center gap-1" onclick="handleBack()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                            </button>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors flex items-center gap-1" onclick="handleSave()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save</span>
                            </button>
                            <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition-colors flex items-center gap-1" onclick="handleCancel()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                            </button>
                        </div>
                    </div>

                    <!-- Badge Status -->
                    <div class="px-4 py-2 bg-gray-50 border-b border-gray-200 flex-shrink-0">
                        <span id="statusBadge" class="inline-block px-3 py-1.5 bg-green-100 text-green-700 border border-green-300 rounded-lg text-sm font-semibold">Status: Draft</span>
                    </div>

                    <!-- Form Content -->
                    <div class="flex-1 overflow-y-auto p-4 sm:p-6">
                        <!-- Form Fields -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Doc No:</label>
                                <input type="text" id="docNoInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-700" disabled>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Doc Date:</label>
                                <input type="date" id="docDateInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ref Number:</label>
                                <input type="text" id="refNumberInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter reference number">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">From Dept:</label>
                                <select id="fromDeptSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">- Select Dept -</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">To Dept:</label>
                                <select id="toDeptSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">- Select Dept -</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Supplier:</label>
                                <div class="flex gap-2">
                                    <input type="text" id="supplierInput" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" disabled>
                                    <button id="btnSupplier" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" onclick="openSupplierLookup()"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg></button>
                                </div>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="mb-6">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Detail Items</h4>
                            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                                <table class="w-full text-xs sm:text-sm">
                                    <thead class="bg-gray-100 border-b border-gray-200">
                                        <tr>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">+</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">X</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden sm:table-cell">Brand</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Qty Received</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                                            <th class="px-2 sm:px-3 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Line Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemTableBody" class="divide-y divide-gray-100">
                                        <!-- Items will be populated dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Remarks Section -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Remark:</label>
                                <textarea id="remarkTextarea" placeholder="Add notes here..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none" rows="4"></textarea>
                            </div>
                        </div>
                    </div>
                </section>

            </div>

            @include('components.footer')

        </main>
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

    <!-- Modal Period -->
    <div id="periodModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden border border-gray-200 animate-fade-in" style="max-height: 90vh; display: flex; flex-direction: column;">
            <!-- Header  -->
            <div class="px-5 py-3 bg-gradient-to-r from-gray-100 to-gray-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700">Select Period</h3>
                            <p class="text-xs text-gray-500">Current Period: <span id="currentPeriodDisplay" class="font-medium text-gray-700">{{ $periode ?? date('Ym') }}</span></p>
                        </div>
                    </div>
                    <button onclick="closePeriodModal()" class="w-7 h-7 rounded-lg bg-gray-200 hover:bg-gray-300 transition-all duration-200 flex items-center justify-center group">
                        <svg class="w-4 h-4 text-gray-600 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    </style>

    <script>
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
                    html += '<table class="w-full text-xs" id="detail-table-'+trxUid+'">';
                    html += '<thead class="bg-gray-100">';
                    html += '<tr>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">TRX Date</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Item Code</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Item Name</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Brand</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Qty Total</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Unit</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Line Remark</th>';
                    html += '<th class="px-2 py-2 text-center font-semibold text-gray-700">Ref No</th>';
                    html += '</tr></thead><tbody>';
                    
                    data.details.forEach((item, index) => {
                        const rowClass = index % 2 === 0 ? 'bg-white hover:bg-gray-50' : 'bg-gray-50 hover:bg-gray-100';
                        html += `<tr class="${rowClass} border-b border-gray-200 transition-colors" data-line-uid="${item.LINE_UID || ''}">`;
                        
                        // TRX Date - Editable
                        html += `<td class="px-2 py-1.5 text-center">`;
                        html += `<input type="date" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-gray-500 focus:border-gray-500 text-xs text-center" value="${item.TRX_Date ? item.TRX_Date.split('T')[0] : ''}" data-field="TRX_Date">`;
                        html += `</td>`;
                        
                        // Item Code - Read only (display)
                        html += `<td class="px-2 py-1.5 text-center"><span class="font-medium text-gray-700">${item.ItemCode || ''}</span></td>`;
                        
                        // Item Name - Read only
                        html += `<td class="px-2 py-1.5 text-center text-gray-700">${item.ItemName || ''}</td>`;
                        
                        // Brand - Editable
                        html += `<td class="px-2 py-1.5 text-center">`;
                        html += `<input type="text" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-gray-500 focus:border-gray-500 text-xs text-center" value="${item.Brand || ''}" data-field="Brand">`;
                        html += `</td>`;
                        
                        // Qty Total - Editable
                        html += `<td class="px-2 py-1.5 text-center">`;
                        html += `<input type="number" step="0.01" class="w-24 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-gray-500 focus:border-gray-500 text-xs text-center font-semibold" value="${item.QtyTotal || 0}" data-field="QtyTotal">`;
                        html += `</td>`;
                        
                        // Unit - Editable
                        html += `<td class="px-2 py-1.5 text-center">`;
                        html += `<input type="text" class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-gray-500 focus:border-gray-500 text-xs text-center" value="${item.UnitContent || ''}" data-field="UnitContent">`;
                        html += `</td>`;
                        
                        // Line Remark - Editable
                        html += `<td class="px-2 py-1.5 text-center">`;
                        html += `<input type="text" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-gray-500 focus:border-gray-500 text-xs text-center" value="${item.LineRemark || ''}" data-field="LineRemark" placeholder="Add remark...">`;
                        html += `</td>`;
                        
                        // Ref No - Editable
                        html += `<td class="px-2 py-1.5 text-center">`;
                        html += `<input type="text" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-gray-500 focus:border-gray-500 text-xs text-center" value="${item.RefNo || ''}" data-field="RefNo" placeholder="Ref number...">`;
                        html += `</td>`;
                        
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

            // Tombol New
            const btnNew = document.getElementById('btnNew');
            if (btnNew) {
                btnNew.addEventListener('click', function() {
                    openDetail(); // Open for new document
                });
            }

            // Tombol Edit
            const btnEdit = document.getElementById('btnEdit');
            if (btnEdit) {
                btnEdit.addEventListener('click', function() {
                    alert('Feature "Edit Document" - under development');
                    // TODO: Implementasi edit document
                });
            }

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
        });

        // Edit Form Functions
        
        let currentDocument = null;
        let currentItems = [];
        let isEditMode = false;

        // Open detail view
        async function openDetail(docNo = null) {
            isEditMode = docNo !== null;
            
            // Hide list view, show detail view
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
                        populateForm();
                    } else {
                        alert('Failed to load document: ' + data.message);
                        handleBack();
                    }
                } catch (error) {
                    console.error('Error loading document:', error);
                    alert('Error loading document. Please try again.');
                    handleBack();
                }
            } else {
                // New document mode
                currentDocument = null;
                currentItems = [];
                await generateNewDocNo();
                populateForm();
            }
            
            // Load departments
            await loadDepartments();
        }

        // Populate form with data
        function populateForm() {
            if (currentDocument) {
                document.getElementById('docNoInput').value = currentDocument.DocNo || '';
                document.getElementById('docDateInput').value = currentDocument.TRX_Date ? currentDocument.TRX_Date.split('T')[0] : '';
                document.getElementById('refNumberInput').value = currentDocument.RefNumber || '';
                document.getElementById('remarkTextarea').value = currentDocument.Remarks || '';
                
                // Update status badge
                updateStatusBadge(currentDocument.DataStatus || 'Draft');
                
                // Populate items table
                populateItemsTable();
            } else {
                // New document - set defaults
                document.getElementById('docDateInput').value = new Date().toISOString().split('T')[0];
                document.getElementById('refNumberInput').value = '';
                document.getElementById('remarkTextarea').value = '';
                updateStatusBadge('Draft');
                populateItemsTable();
            }
        }

        // Populate items table
        function populateItemsTable() {
            const tbody = document.getElementById('itemTableBody');
            tbody.innerHTML = '';
            
            if (currentItems.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">No items. Click + to add items.</td></tr>';
                return;
            }
            
            currentItems.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-2 sm:px-3 py-2">
                        <button class="text-blue-600 hover:text-blue-800" onclick="addNewItem()">+</button>
                    </td>
                    <td class="px-2 sm:px-3 py-2">
                        <button class="text-red-600 hover:text-red-800" onclick="removeItem(${index})"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                    </td>
                    <td class="px-2 sm:px-3 py-2 text-gray-700">${item.ItemCode || ''}</td>
                    <td class="px-2 sm:px-3 py-2 text-gray-700">${item.ItemName || ''}</td>
                    <td class="px-2 sm:px-3 py-2 text-gray-700 hidden sm:table-cell">${item.Brand || ''}</td>
                    <td class="px-2 sm:px-3 py-2 text-right">
                        <input type="number" class="w-20 px-2 py-1 border rounded text-right" value="${item.QtyTotal || 0}" onchange="updateItemQty(${index}, this.value)">
                    </td>
                    <td class="px-2 sm:px-3 py-2 text-gray-700">${item.UnitContent || ''}</td>
                    <td class="px-2 sm:px-3 py-2 hidden md:table-cell">
                        <input type="text" class="w-full px-2 py-1 border rounded" value="${item.LineRemark || ''}" onchange="updateItemRemark(${index}, this.value)">
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Update status badge
        function updateStatusBadge(status) {
            const badge = document.getElementById('statusBadge');
            let className = 'inline-block px-3 py-1.5 border rounded-lg text-sm font-semibold';
            
            if (status === 'Draft') {
                className += ' bg-yellow-100 text-yellow-700 border-yellow-300';
            } else if (status.includes('Verified')) {
                className += ' bg-green-100 text-green-700 border-green-300';
            } else {
                className += ' bg-blue-100 text-blue-700 border-blue-300';
            }
            
            badge.className = className;
            badge.textContent = 'Status: ' + status;
        }

        // Generate new document number
        async function generateNewDocNo() {
            try {
                const date = document.getElementById('docDateInput').value || new Date().toISOString().split('T')[0];
                const response = await fetch(`/material/received/generate-docno?date=${date}`);
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('docNoInput').value = data.docNo;
                } else {
                    alert('Failed to generate document number');
                }
            } catch (error) {
                console.error('Error generating doc number:', error);
                document.getElementById('docNoInput').value = 'AUTO';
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
        function handleBack() {
            if (confirm('Are you sure you want to go back? Unsaved changes will be lost.')) {
                document.getElementById('view-detail').style.display = 'none';
                document.getElementById('view-list').style.display = 'flex';
                currentDocument = null;
                currentItems = [];
            }
        }

        // Handle save button
        async function handleSave() {
            if (!confirm('Save changes to this document?')) return;
            
            // TODO: Implement save logic
            alert('Save functionality will be implemented here');
        }

        // Handle cancel button
        function handleCancel() {
            if (confirm('Cancel editing? Unsaved changes will be lost.')) {
                handleBack();
            }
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
            }
        }

        // Update item quantity
        function updateItemQty(index, qty) {
            currentItems[index].QtyTotal = parseFloat(qty) || 0;
        }

        // Update item remark
        function updateItemRemark(index, remark) {
            currentItems[index].LineRemark = remark;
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
        });
    </script>
    
    <!-- Modal Not Permitted -->
    @include('components.modal-not-permitted')

</body>
</html>
