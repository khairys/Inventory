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
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800">Material Received - IM MEI</h3>
                        <p class="text-xs text-gray-500">Penerimaan Material Masuk - Inventory Management</p>
                    </div>
                    <div class="flex-shrink-0">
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
                            <!-- Search Field - Full Width -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No / Ref</label>
                                <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" 
                                       class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <!-- Date Range - Always Side by Side -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                                    <input type="date" name="date_from" value="{{ $dateFrom }}" 
                                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                                    <input type="date" name="date_to" value="{{ $dateTo }}" 
                                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            <!-- Action Buttons - Desktop: Horizontal, Mobile: Grid -->
                            <!-- Desktop Layout (lg and up) -->
                            <div class="hidden lg:flex flex-wrap gap-1.5 items-center">
                                <!-- Find Button -->
                                <button type="submit" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                    </svg>
                                    Find
                                </button>
                                
                                <div class="border-l border-gray-300 h-6"></div>
                                
                                <!-- Period Button -->
                                <button type="button" id="btnPeriod" class="px-2 py-1 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center gap-1">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                    </svg>
                                    Period
                                </button>
                                
                                <div class="border-l border-gray-300 h-6"></div>
                                
                                <!-- New Button -->
                                <button type="button" id="btnNew" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                    </svg>
                                    New
                                </button>
                                
                                <!-- Edit Button -->
                                <button type="button" id="btnEdit" class="px-2 py-1 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center gap-1">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                    </svg>
                                    Edit
                                </button>
                                
                                <div class="border-l border-gray-300 h-6"></div>
                                
                                <!-- Save Button -->
                                <button type="button" id="btnSave" class="px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                    </svg>
                                    Save
                                </button>
                                
                                <!-- Cancel Button -->
                                <button type="button" id="btnCancel" class="px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs font-medium transition-colors flex items-center gap-1">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                    </svg>
                                    Cancel
                                </button>
                                
                                <div class="border-l border-gray-300 h-6"></div>
                                
                                <!-- To Excel Button -->
                                <a href="{{ route('material.received.export', ['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                                   class="px-2 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M5.884 6.68a.5.5 0 1 0-.768.64L7.349 10l-2.233 2.68a.5.5 0 0 0 .768.64L8 10.781l2.116 2.54a.5.5 0 0 0 .768-.641L8.651 10l2.233-2.68a.5.5 0 0 0-.768-.64L8 9.219l-2.116-2.54z"/>
                                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                                    </svg>
                                    To Excel
                                </a>
                            </div>
                            
                            <!-- Mobile Layout (below lg) -->
                            <div class="lg:hidden space-y-1.5">
                                <!-- Row 1: Find & Period -->
                                <div class="grid grid-cols-2 gap-1.5">
                                    <button type="submit" class="px-2 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center justify-center gap-1">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                        </svg>
                                        Find
                                    </button>
                                    
                                    <button type="button" id="btnPeriodMobile" class="px-2 py-1.5 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center justify-center gap-1">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                        </svg>
                                        Period
                                    </button>
                                </div>
                                
                                <!-- Row 2: New & Edit -->
                                <div class="grid grid-cols-2 gap-1.5">
                                    <button type="button" id="btnNewMobile" class="px-2 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center justify-center gap-1 shadow-sm">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                        </svg>
                                        New
                                    </button>
                                    
                                    <button type="button" id="btnEditMobile" class="px-2 py-1.5 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center justify-center gap-1">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                        </svg>
                                        Edit
                                    </button>
                                </div>
                                
                                <!-- Row 3: Save & Cancel -->
                                <div class="grid grid-cols-2 gap-1.5">
                                    <button type="button" id="btnSaveMobile" class="px-2 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors flex items-center justify-center gap-1 shadow-sm">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                        </svg>
                                        Save
                                    </button>
                                    
                                    <button type="button" id="btnCancelMobile" class="px-2 py-1.5 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs font-medium transition-colors flex items-center justify-center gap-1">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                        </svg>
                                        Cancel
                                    </button>
                                </div>
                                
                                <!-- Row 4: To Excel - Full Width -->
                                <a href="{{ route('material.received.export', ['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                                   class="w-full px-2 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors shadow-sm flex items-center justify-center gap-1">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M5.884 6.68a.5.5 0 1 0-.768.64L7.349 10l-2.233 2.68a.5.5 0 0 0 .768.64L8 10.781l2.116 2.54a.5.5 0 0 0 .768-.641L8.651 10l2.233-2.68a.5.5 0 0 0-.768-.64L8 9.219l-2.116-2.54z"/>
                                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                                    </svg>
                                    To Excel
                                </a>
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
                                            ▶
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
    <div id="periodModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-gray-100 rounded-lg shadow-2xl w-full max-w-4xl" style="max-height: 600px; display: flex; flex-direction: column;">
            <!-- Header -->
            <div class="px-4 py-3 bg-gray-200 border-b border-gray-400">
                <h3 class="text-sm font-semibold text-gray-800">
                    Data List Period Active: <span id="currentPeriodDisplay" class="text-blue-600">{{ $periode ?? date('Ym') }}</span>, Look dan choice another Period
                </h3>
            </div>
            
            <!-- Search Bar -->
            <div class="px-4 py-3 bg-gray-100 border-b border-gray-300">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <input 
                            type="text" 
                            id="periodSearch" 
                            placeholder="Enter text to search..." 
                            class="w-full px-3 py-1.5 border border-gray-400 rounded text-sm focus:outline-none focus:border-blue-500 bg-white"
                            onkeypress="if(event.key === 'Enter') searchPeriods()">
                        <div class="absolute right-2 top-1/2 -translate-y-1/2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    <button class="px-4 py-1.5 bg-blue-600 text-white rounded text-sm font-medium hover:bg-blue-700 transition-colors" onclick="searchPeriods()">Find</button>
                    <button class="px-4 py-1.5 bg-gray-400 text-white rounded text-sm font-medium hover:bg-gray-500 transition-colors" onclick="clearPeriodSearch()">Clear</button>
                    <button class="px-4 py-1.5 bg-white border border-gray-400 rounded text-sm font-medium hover:bg-gray-50 transition-colors flex items-center gap-1" onclick="closePeriodModal()">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Close
                    </button>
                </div>
            </div>
            
            <!-- Table -->
            <div class="flex-1 overflow-hidden px-4 pb-4" style="min-height: 400px;">
                <div class="h-full overflow-y-auto border border-gray-400 bg-white" style="max-height: 420px;">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0 border-b border-gray-400">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium text-gray-700 cursor-pointer hover:bg-gray-200 border-r border-gray-300" onclick="sortPeriods('JournalPeriod')">
                                    <div class="flex items-center justify-between">
                                        <span>Journal Period</span>
                                        <span class="sort-indicator text-xs" data-column="JournalPeriod">↕</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left font-medium text-gray-700 cursor-pointer hover:bg-gray-200 border-r border-gray-300" onclick="sortPeriods('PeriodCode')">
                                    <div class="flex items-center justify-between">
                                        <span>Period Code</span>
                                        <span class="sort-indicator text-xs" data-column="PeriodCode">↓</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left font-medium text-gray-700 cursor-pointer hover:bg-gray-200" onclick="sortPeriods('Posted')">
                                    <div class="flex items-center justify-between">
                                        <span>Posted</span>
                                        <span class="sort-indicator text-xs" data-column="Posted">↕</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="periodTableBody" class="divide-y divide-gray-200">
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-400">Loading periods...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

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
            // Tombol Period (Desktop & Mobile)
            const btnPeriod = document.getElementById('btnPeriod');
            const btnPeriodMobile = document.getElementById('btnPeriodMobile');
            if (btnPeriod) {
                btnPeriod.addEventListener('click', function() {
                    openPeriodModal();
                });
            }
            if (btnPeriodMobile) {
                btnPeriodMobile.addEventListener('click', function() {
                    openPeriodModal();
                });
            }

            // Tombol New (Desktop & Mobile)
            const btnNew = document.getElementById('btnNew');
            const btnNewMobile = document.getElementById('btnNewMobile');
            if (btnNew) {
                btnNew.addEventListener('click', function() {
                    openDetail(); // Open for new document
                });
            }
            if (btnNewMobile) {
                btnNewMobile.addEventListener('click', function() {
                    openDetail(); // Open for new document
                });
            }

            // Tombol Edit (Desktop & Mobile)
            const btnEdit = document.getElementById('btnEdit');
            const btnEditMobile = document.getElementById('btnEditMobile');
            if (btnEdit) {
                btnEdit.addEventListener('click', function() {
                    alert('Feature "Edit Document" - under development');
                    // TODO: Implementasi edit document
                });
            }
            if (btnEditMobile) {
                btnEditMobile.addEventListener('click', function() {
                    alert('Feature "Edit Document" - under development');
                    // TODO: Implementasi edit document
                });
            }

            // Tombol Save (Desktop & Mobile)
            const btnSave = document.getElementById('btnSave');
            const btnSaveMobile = document.getElementById('btnSaveMobile');
            const handleSave = function() {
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
            };
            if (btnSave) {
                btnSave.addEventListener('click', handleSave);
            }
            if (btnSaveMobile) {
                btnSaveMobile.addEventListener('click', handleSave);
            }

            // Tombol Cancel (Desktop & Mobile)
            const btnCancel = document.getElementById('btnCancel');
            const btnCancelMobile = document.getElementById('btnCancelMobile');
            const handleCancel = function() {
                if (confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                    window.location.reload();
                }
            };
            if (btnCancel) {
                btnCancel.addEventListener('click', handleCancel);
            }
            if (btnCancelMobile) {
                btnCancelMobile.addEventListener('click', handleCancel);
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
            tbody.innerHTML = '';
            
            if (!periods || periods.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No periods found</td></tr>';
                return;
            }
            
            periods.forEach((period, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-blue-100 cursor-pointer transition-colors border-b border-gray-200';
                row.onclick = () => selectPeriod(period);
                
                // Check if Posted is 1, '1', true, or 'Yes'
                const isPosted = period.Posted === 1 || period.Posted === '1' || period.Posted === true || period.Posted === 'Yes';
                
                row.innerHTML = `
                    <td class="px-3 py-1.5 text-sm border-r border-gray-200">${period.JournalPeriod || ''}</td>
                    <td class="px-3 py-1.5 text-sm border-r border-gray-200">${period.PeriodCode || ''}</td>
                    <td class="px-3 py-1.5 text-sm text-center">
                        <input type="checkbox" ${isPosted ? 'checked' : ''} disabled class="w-4 h-4 cursor-not-allowed">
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
                        window.location.reload();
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

</body>
</html>
