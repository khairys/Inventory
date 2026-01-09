<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Issued - WMS Pro</title>
    
    <!-- CSS untuk mencegah tampilan tanpa style -->
    <style>
        /* Full Height Viewport - No Page Scroll */
        html, body {
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
            font-family: system-ui, -apple-system, sans-serif;
        }
        
        /* Cegah tampilan tanpa style */
        .sidebar { min-width: 260px; }
        [class*="bg-gradient"] { background: #f5f7fa; }
        
        /* Fixed Sidebar di Desktop - No Scroll */
        @media (min-width: 1024px) {
            #desktopSidebar {
                position: sticky;
                top: 1rem;
                height: calc(100vh - 2rem);
                min-height: calc(100vh - 2rem);
                max-height: calc(100vh - 2rem);
                overflow-y: auto;
                overflow-x: hidden;
            }
            
            /* Main content sama tinggi dengan sidebar */
            main {
                height: calc(100vh - 2rem);
                max-height: calc(100vh - 2rem);
                overflow: hidden;
            }
        }
        
        /* Mobile: Allow scroll */
        @media (max-width: 1023px) {
            html, body {
                overflow: auto;
            }
        }
    </style>
    
    <!-- Pra-koneksi ke CDN untuk loading lebih cepat -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- CSS Global untuk komponen bersama -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    
    <style>
        .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f1f1; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #555; }
        
        /* Tombol Tabel Item */
        .btn-icon-table {
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.2s;
        }
        .btn-icon-table:hover {
            background: #f3f4f6;
            transform: scale(1.05);
        }
        .btn-icon-table.delete-btn:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }
        
        /* Expand button styles - Match Material Received */
        .icon-expand {
            display: inline-block;
            transition: transform 0.2s;
        }
        button.expanded .icon-expand {
            transform: rotate(90deg);
        }
        
        /* Section Content Fixed Height & Scrollable */
        @media (min-width: 1024px) {
            /* Main section dengan flex-1 harus punya overflow */
            .content-section-scrollable {
                display: flex;
                flex-direction: column;
                overflow: hidden;
                min-height: 0; /* Important untuk flex-1 */
            }
            
            /* Table wrapper yang scrollable */
            .table-wrapper-scroll {
                flex: 1;
                overflow-y: auto;
                overflow-x: auto;
                min-height: 0;
            }
        }
        
        /* Responsive Navbar Spacing */
        @media (min-width: 1024px) {
            #desktopSidebar {
                min-height: calc(100vh - 2rem);
                max-height: calc(100vh - 2rem);
            }
        }
        
        /* Responsive Tables */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .data-table {
            min-width: 1000px;
        }
        
        @media (max-width: 640px) {
            .data-table {
                font-size: 11px;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 6px !important;
            }
            
            .btn-icon-table {
                padding: 4px 6px;
                font-size: 14px;
            }
        }
        
        /* Responsive Buttons & Filters */
        @media (max-width: 768px) {
            .flex-wrap > button,
            .flex-wrap > div {
                flex: 1 1 auto;
                min-width: 120px;
            }
        }
        
        /* Input Tabel */
        .table-input {
            padding: 6px 8px;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            width: 100%;
            font-size: 13px;
        }
        .table-input:focus {
            outline: 2px solid #3b82f6;
            border-color: #3b82f6;
        }
        
        /* Custom Scrollbar untuk Table */
        .table-wrapper-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        .table-wrapper-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        .table-wrapper-scroll::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        
        .table-wrapper-scroll::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        
        /* Item Catatan */
        .note-item {
            padding: 12px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-left: 3px solid #10b981;
            border-radius: 8px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: start;
            gap: 12px;
        }
        
        .note-item:hover {
            background: #f3f4f6;
            border-left-color: #059669;
        }
        
        /* Overlay Modal untuk body */
        body.modal-open {
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">
    <!-- Wrapper dengan padding top untuk navbar mobile -->
    <div class="lg:p-4 p-0 h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 overflow-hidden">
        
        @include('components.sidebar')

        <!-- Main content dengan padding top di mobile untuk navbar -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-4 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto lg:overflow-hidden">
            
            <!-- Bagian Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1.5">
                    <div>
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800">Material Issued</h3>
                        <p class="text-xs text-gray-500">Pengeluaran Bahan Baku (RMOUT)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-semibold shadow-md">
                            {{ strtoupper(substr($user->UserLogon ?? 'AX', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col gap-2 flex-1 overflow-hidden" style="min-height: 0;">

            <!-- Bagian Filter & Pencarian -->
            <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-shrink-0">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Filter & Search</h4>
                    <span class="text-xs text-gray-600">Year: <strong class="text-blue-600" id="yearDisplay">2026</strong></span>
                </div>
                <div class="p-2.5 sm:p-3">
                    <div class="flex flex-col gap-2">
                        <!-- Baris 1: Search & Date Range -->
                        <div class="flex flex-col lg:flex-row gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No</label>
                                <input type="text" id="searchInput" placeholder="Enter Doc No..." value="{{ $search ?? '' }}" 
                                       class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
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
                        
                        <!-- Baris 2: Buttons -->
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="doSearch()">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                </svg>
                                Find
                            </button>
                            
                            <button class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors flex items-center gap-1" onclick="location.reload()">
<<<<<<< HEAD
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Refresh
=======
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                    <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                                </svg>
                                Refresh
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                            </button>
                            
                            <div class="border-l border-gray-300 h-6"></div>
                            
<<<<<<< HEAD
                            <button class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="openDetail()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> New
                            </button>
                            
                            <button class="px-2 py-1 bg-white border border-gray-300 rounded text-xs font-medium text-gray-400 cursor-not-allowed flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                            </button>
                            
                            <button class="px-2 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Save
                            </button>
                            
                            <button class="px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs font-medium transition-colors flex items-center gap-1" disabled>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Cancel
=======
                            <button class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="openDetail()">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                </svg>
                                New
                            </button>
                            
                            <button class="px-2 py-1 bg-white border border-gray-300 rounded text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors flex items-center gap-1" disabled>
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                </svg>
                                Edit
                            </button>
                            
                            <div class="border-l border-gray-300 h-6"></div>
                            
                            <button class="px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" disabled>
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                </svg>
                                Save
                            </button>
                            
                            <button class="px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs font-medium transition-colors flex items-center gap-1" disabled>
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                </svg>
                                Cancel
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                            </button>
                            
                            <div class="border-l border-gray-300 h-6"></div>
                            
                            <a href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                               class="px-2 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5.884 6.68a.5.5 0 1 0-.768.64L7.349 10l-2.233 2.68a.5.5 0 0 0 .768.64L8 10.781l2.116 2.54a.5.5 0 0 0 .768-.641L8.651 10l2.233-2.68a.5.5 0 0 0-.768-.64L8 9.219l-2.116-2.54z"/>
                                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                                </svg>
                                To Excel
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Bagian Tabel Utama -->
            <section id="view-list" class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between flex-shrink-0">
                    <h4 class="text-sm font-semibold text-gray-800">Material Issued List</h4>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-600">Total: <strong class="text-blue-600">{{ count($documents) }}</strong></span>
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
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 35px;">*</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 30px;"></th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Document Series</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Reff No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Vehicle No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Driver</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Ship To</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Plant Location</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Remark</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($documents as $doc)
                            <tr class="hover:bg-gray-50 transition-colors" data-docno="{{ $doc->DocNo }}" data-trxuid="{{ $doc->TRX_UID }}">
<<<<<<< HEAD
                                <td class="px-2 py-1.5 text-center"><input type="checkbox" onclick="event.stopPropagation()" class="rounded border-gray-300"></td>
                                <td class="px-2 py-1.5 text-center">
                                    <button class="text-blue-500 hover:text-blue-700 font-bold transition-colors" onclick="toggleDetail(event, '{{ $doc->TRX_UID }}')" title="Show/Hide Details">
                                        <span class="icon-expand">▶</span>
                                    </button>
                                </td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600" onclick="openDetail('{{ $doc->DocNo }}')">{{ date('d/m/Y', strtotime($doc->TRX_Date)) }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DocSeriesName }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center font-medium text-blue-500 cursor-pointer" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DocNo }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden md:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->ReffNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-700 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DeptFrom ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-700 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DeptTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->VehicleNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DriverName ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->ShipTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->Location ?? 'SKI' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->Remarks ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center" onclick="openDetail('{{ $doc->DocNo }}')">>
=======
                                <td class="px-2 py-1.5"><input type="checkbox" onclick="event.stopPropagation()" class="rounded border-gray-300"></td>
                                <td class="px-2 py-1.5">
                                    <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors" onclick="toggleDetail(event, '{{ $doc->TRX_UID }}')" title="Show/Hide Details">
                                        <span class="icon-expand">▶</span>
                                    </button>
                                </td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600" onclick="openDetail('{{ $doc->DocNo }}')">{{ date('d/m/Y', strtotime($doc->TRX_Date)) }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DocSeriesName }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap cursor-pointer" onclick="openDetail('{{ $doc->DocNo }}')">
                                    <span class="font-semibold text-blue-600">{{ $doc->DocNo }}</span>
                                </td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden md:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->ReffNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-700 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DeptFrom ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-700 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DeptTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->VehicleNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DriverName ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->ShipTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->Location ?? 'SKI' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->Remarks ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap" onclick="openDetail('{{ $doc->DocNo }}')">
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                                    @if($doc->DataStatus == 'Open Data')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-green-100 text-green-800 border-green-200">{{ $doc->DataStatus }}</span>
                                    @elseif($doc->DataStatus == 'Draft')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-yellow-100 text-yellow-800 border-yellow-200">{{ $doc->DataStatus }}</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-gray-100 text-gray-800 border-gray-200">{{ $doc->DataStatus }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="detail-row" id="detail-{{ $doc->TRX_UID }}" style="display: none;">
                                <td colspan="14" class="px-0 py-0">
                                    <div class="detail-container bg-gray-50 px-2 py-2 border-t border-gray-200">
                                        <div class="loading-detail flex flex-col items-center justify-center py-4">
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
                                <td colspan="14" class="px-4 py-12 text-center text-gray-400">
                                    <div class="text-sm">No data available</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Bagian Footer -->
                <div class="border-t border-gray-200 px-4 py-3 bg-gray-50 flex-shrink-0">
                    <span class="text-sm text-gray-600">Showing {{ count($documents ?? []) }} entries</span>
                </div>
            </section>

            <!-- TAMPILAN DETAIL -->
            <section id="view-detail" class="bg-white rounded-xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
                <!-- Toolbar -->
                <div class="border-b border-gray-200 px-3 sm:px-4 py-2 bg-gray-50 flex-shrink-0">
                    <div class="flex flex-wrap gap-1.5">
                        <button class="px-3 py-1.5 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="handleBack()">
<<<<<<< HEAD
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                        </button>
                        <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1" onclick="handleSave()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save</span>
                        </button>
                        <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors flex items-center gap-1" onclick="handleCancel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                        </button>
                        <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="exportExcel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>To Excel</span>
=======
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                            </svg>
                            <span>Back</span>
                        </button>
                        <button class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="handleSave()">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                            </svg>
                            <span>Save</span>
                        </button>
                        <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors flex items-center gap-1" onclick="handleCancel()">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                            <span>Cancel</span>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                        </button>
                        
                        <div class="border-l border-gray-300 h-6"></div>
                        
                        <a href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                           class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M5.884 6.68a.5.5 0 1 0-.768.64L7.349 10l-2.233 2.68a.5.5 0 0 0 .768.64L8 10.781l2.116 2.54a.5.5 0 0 0 .768-.641L8.651 10l2.233-2.68a.5.5 0 0 0-.768-.64L8 9.219l-2.116-2.54z"/>
                                <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                            </svg>
                            <span>To Excel</span>
                        </a>
                    </div>
                </div>

                <!-- Badge Status -->
                <div class="px-3 py-1.5 bg-gray-50 border-b border-gray-200 flex-shrink-0">
                    <span id="statusBadge" class="inline-block px-2.5 py-1 bg-emerald-100 text-emerald-700 border border-emerald-300 rounded text-xs font-semibold">Status: Open Data</span>
                </div>

                <!-- Konten Form -->
                <div class="flex-1 overflow-y-auto scrollbar-thin px-3 py-2.5">
                    <!-- Field Form -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Doc No:</label>
                            <input type="text" id="docNoInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-gray-700 text-xs" value="SJ.XII.25-0024" disabled>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Doc Date:</label>
                            <input type="date" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" value="2025-12-18" disabled>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
                            <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-gray-700 text-xs" onchange="markFormChanged()" disabled>
                                <option value="">- Pilih Dept -</option>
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
                                <option value="">- Pilih Dept -</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Ship To:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="shipToInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-gray-700 text-xs" value="" disabled>
<<<<<<< HEAD
                                <button id="btnShipTo" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openCustomerLookup()"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg></button>
=======
                                <button id="btnShipTo" class="px-2.5 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-xs shadow-sm" onclick="openCustomerLookup()">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                    </svg>
                                </button>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Vehicle:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="vehicleInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-gray-700 text-xs" value="" disabled>
<<<<<<< HEAD
                                <button id="btnVehicle" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openVehicleLookup()"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg></button>
=======
                                <button id="btnVehicle" class="px-2.5 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-xs shadow-sm" onclick="openVehicleLookup()">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                    </svg>
                                </button>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Driver:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="driverInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-gray-700 text-xs" value="" disabled>
<<<<<<< HEAD
                                <button id="btnDriver" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openDriverLookup()"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg></button>
=======
                                <button id="btnDriver" class="px-2.5 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-xs shadow-sm" onclick="openDriverLookup()">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                    </svg>
                                </button>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-700 mb-1.5">Detail Items</h4>
                        <div class="overflow-x-auto rounded-lg border border-gray-300">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-100 sticky top-0">
                                    <tr>
<<<<<<< HEAD
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">+</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">X</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">L</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">Job Order</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap hidden sm:table-cell">Brand</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">Qty Out</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                                        <th class="px-2 py-1.5 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Line Remark</th>
=======
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">+</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">X</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">L</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Job Order</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap hidden sm:table-cell">Brand</th>
                                        <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Qty Out</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                                        <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Line Remark</th>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                                    </tr>
                                </thead>
                                <tbody id="itemTableBody">
                                    <!-- Items will be populated dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Bagian Catatan -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Remark:</label>
                            <textarea id="remarkTextarea" placeholder="Add notes here..." class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 resize-none" rows="4" onkeydown="handleRemarkEnter(event)"></textarea>
                            <div class="flex gap-1.5 mt-1.5">
<<<<<<< HEAD
                                <button type="button" class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="addRemarkNote()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> <span>Add Note</span>
                                </button>
                                <button type="button" class="px-3 py-1.5 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 text-xs font-medium transition-colors flex items-center gap-1" onclick="clearRemarkTextarea()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Clear</span>
=======
                                <button type="button" class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="addRemarkNote()">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                    </svg>
                                    <span>Add Note</span>
                                </button>
                                <button type="button" class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center gap-1" onclick="clearRemarkTextarea()">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                    </svg>
                                    <span>Clear</span>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Notes History:</label>
                            <div id="notesItems" class="border border-gray-200 rounded p-2 bg-gray-50 min-h-[120px] max-h-[180px] overflow-y-auto scrollbar-thin">
                                <p class="text-gray-400 italic text-xs">No notes yet. Press Enter to add from Remark.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            </div>
            
            @include('components.footer')
        </main>
    </div>

    <!-- Modal Pencarian Kendaraan -->
    <div id="vehicleModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Vehicle Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="vehicleSearch" placeholder="Search vehicle..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterVehicles()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                        Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearVehicleSearch()">Clear</button>
<<<<<<< HEAD
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeVehicleLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
=======
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors" onclick="closeVehicleLookup()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                        </svg>
                        Close
                    </button>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="vehicleTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th onclick="sortVehicleTable(0)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Vehicle No ▲▼</th>
                                <th onclick="sortVehicleTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Vehicle Description ▲▼</th>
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

    <!-- Modal Pencarian Driver -->
    <div id="driverModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Driver Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="driverSearch" placeholder="Search driver..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterDrivers()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                        Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearDriverSearch()">Clear</button>
<<<<<<< HEAD
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeDriverLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
=======
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors" onclick="closeDriverLookup()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                        </svg>
                        Close
                    </button>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="driverTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th onclick="sortDriverTable(0)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Driver ID ▲▼</th>
                                <th onclick="sortDriverTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Driver Name ▲▼</th>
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

    <!-- Modal Pemilihan Item -->
    <div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg> Raw Material Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="itemSearch" placeholder="Search items..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1" onclick="filterItems()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                        Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearItemSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="choiceAllItems()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> All</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="itemSelectionTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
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
                        <button class="px-4 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 font-semibold text-xs transition-colors flex items-center gap-1" onclick="addSelectedItems()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK</button>
                        <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="exportItemsExcel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Excel
                        </button>
                        <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeItemLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pencarian Customer -->
    <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg> Customer Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="customerSearch" placeholder="Search customer..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterCustomers()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                        Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearSearch()">Clear</button>
<<<<<<< HEAD
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeCustomerLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
=======
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors" onclick="closeCustomerLookup()">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                        </svg>
                        Close
                    </button>
>>>>>>> 9c22f41d7ae997c72b338dc74db951f20a9e57b2
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="customerTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th onclick="sortTable(0)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Customer Name ▲▼</th>
                                <th onclick="sortTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden md:table-cell">Pre Name ▲▼</th>
                                <th onclick="sortTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden lg:table-cell">Shipment Address ▲▼</th>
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

    <!-- Modal Alert/Konfirmasi Kustom -->
    <div id="customAlert" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center p-4" style="display: none;">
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

    <script>
        // Sistem Alert & Konfirmasi Kustom
        let alertCallback = null;

        function customAlert(message, title = '⚠️ Alert') {
            return new Promise((resolve) => {
                document.getElementById('alertTitle').innerHTML = title;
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

        function customConfirm(message, title = '❓ Confirmation') {
            return new Promise((resolve) => {
                document.getElementById('alertTitle').innerHTML = title;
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

        // Filter berdasarkan tanggal
        function filterByDate() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            if (dateFrom) params.append('date_from', dateFrom);
            if (dateTo) params.append('date_to', dateTo);
            if (search) params.append('search', search);
            
            window.location.href = '{{ route("material.issued.index") }}?' + params.toString();
        }

        // Lakukan pencarian
        function doSearch() {
            filterByDate();
        }

        // Muat data departemen untuk dropdown
        async function loadDepartments() {
            console.log('🔄 loadDepartments() started');
            try {
                console.log('📡 Fetching from /material/issued/departments...');
                const response = await fetch('/material/issued/departments');
                console.log('📡 Response status:', response.status, response.statusText);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('📦 Response data:', result);
                
                if (result.success && result.departments) {
                    const toDeptSelect = document.getElementById('toDeptSelect');
                    const fromDeptSelect = document.getElementById('fromDeptSelect');
                    
                    console.log('🔍 Elements found:', {
                        toDeptSelect: !!toDeptSelect,
                        fromDeptSelect: !!fromDeptSelect
                    });
                    
                    if (!toDeptSelect || !fromDeptSelect) {
                        console.error('❌ Department select elements not found');
                        return;
                    }
                    
                    // Hapus opsi yang ada kecuali yang pertama
                    toDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
                    fromDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
                    console.log('🧹 Cleared existing options');
                    
                    // Tambahkan semua departemen
                    let count = 0;
                    result.departments.forEach(dept => {
                        // Backend mengembalikan: { Id, Department, Initial } dari V_HR_mOrganization
                        const optionTo = document.createElement('option');
                        optionTo.value = dept.Id;
                        optionTo.textContent = `${dept.Department}${dept.Initial ? ' (' + dept.Initial + ')' : ''}`;
                        toDeptSelect.appendChild(optionTo);
                        
                        const optionFrom = document.createElement('option');
                        optionFrom.value = dept.Id;
                        optionFrom.textContent = `${dept.Department}${dept.Initial ? ' (' + dept.Initial + ')' : ''}`;
                        fromDeptSelect.appendChild(optionFrom);
                        count++;
                    });
                    
                    console.log(`✅ Departments loaded successfully: ${count} items`);
                    console.log('📊 toDeptSelect options count:', toDeptSelect.options.length);
                    console.log('📊 fromDeptSelect options count:', fromDeptSelect.options.length);
                } else {
                    console.error('❌ Invalid response format:', result);
                }
            } catch (error) {
                console.error('❌ Error loading departments:', error);
                await customAlert('Failed to load departments. Please refresh the page.', '⚠️ Error');
            }
        }

        // Load departments on page load - REMOVED, now called in openDetail()
        // Reason: Detail view is hidden (display:none) on page load,
        // so dropdown elements don't exist in DOM yet
        // window.addEventListener('DOMContentLoaded', function() {
        //     loadDepartments();
        // });  

        // Lacak perubahan form
        let formChanged = false;
        let originalFormData = {};

        function captureFormData() {
            originalFormData = {
                shipTo: document.getElementById('shipToInput').value,
                vehicle: document.getElementById('vehicleInput').value,
                driver: document.getElementById('driverInput').value,
                remark: document.getElementById('remarkTextarea').value,
                itemCount: document.getElementById('itemTableBody').getElementsByTagName('tr').length
            };
            formChanged = false;
        }

        function checkFormChanged() {
            const currentData = {
                shipTo: document.getElementById('shipToInput').value,
                vehicle: document.getElementById('vehicleInput').value,
                driver: document.getElementById('driverInput').value,
                remark: document.getElementById('remarkTextarea').value,
                itemCount: document.getElementById('itemTableBody').getElementsByTagName('tr').length
            };
            
            return JSON.stringify(originalFormData) !== JSON.stringify(currentData);
        }

        function markFormChanged() {
            formChanged = true;
        }

        // Handler tombol Kembali
        async function handleBack() {
            if (checkFormChanged() || formChanged) {
                const confirmed = await customConfirm(
                    'You have <strong>unsaved changes</strong>.<br>Are you sure you want to go back?',
                    '⚠️ Unsaved Changes'
                );
                if (confirmed) {
                    closeDetail();
                }
            } else {
                closeDetail();
            }
        }

        // Handler tombol Simpan
        async function handleSave() {
            const confirmed = await customConfirm(
                'Do you want to <strong>save all changes</strong>?',
                '💾 Save Confirmation'
            );
            if (confirmed) {
                // Simulasi proses simpan
                await customAlert(
                    'Data saved <strong>successfully</strong>! ✅',
                    '✅ Success'
                );
                formChanged = false;
                captureFormData();
            }
        }

        // Handler tombol Batal
        async function handleCancel() {
            const confirmed = await customConfirm(
                '<strong>Cancel all changes</strong> and reset form?<br><span style="font-size: 0.9rem; opacity: 0.8;">This action cannot be undone.</span>',
                '❌ Cancel Changes'
            );
            if (confirmed) {
                // Reset form ke data asli
                document.getElementById('shipToInput').value = originalFormData.shipTo;
                document.getElementById('vehicleInput').value = originalFormData.vehicle;
                document.getElementById('driverInput').value = originalFormData.driver;
                document.getElementById('remarkTextarea').value = originalFormData.remark;
                formChanged = false;
                await customAlert(
                    'All changes have been <strong>cancelled</strong> and form has been reset.',
                    'ℹ️ Form Reset'
                );
            }
        }

        // Navigasi List <-> Detail
        let currentMode = 'view'; // Lacak mode saat ini: 'new' atau 'view'
        let currentDocNo = null;

        async function openDetail(docNo) {
            document.getElementById('view-list').style.display = 'none';
            document.getElementById('view-detail').style.display = 'flex';
            
            // Muat departemen SETELAH detail view terlihat
            console.log('Loading departments...');
            await loadDepartments();
            console.log('Departments loaded, proceeding...');
            
            // Jika tidak ada docNo, mode NEW
            if (!docNo) {
                currentMode = 'new';
                currentDocNo = null;
                clearFormData();
                setNewMode();
            } else {
                // Mode VIEW - muat data yang ada
                currentMode = 'view';
                currentDocNo = docNo;
                setViewMode();
                
                // Muat data dari server
                await loadDocumentData(docNo);
            }
            
            // Simpan status form awal
            setTimeout(() => captureFormData(), 100);
        }

        async function loadDocumentData(docNo) {
            try {
                const response = await fetch(`/material/issued/${docNo}`);
                const result = await response.json();
                
                if (result.success) {
                    const doc = result.document;
                    const items = result.items || [];
                    
                    // Isi field header
                    document.getElementById('docNoInput').value = doc.DocNo || '';
                    document.getElementById('docDateInput').value = doc.TRX_Date ? doc.TRX_Date.split('T')[0] : '';
                    
                    // Set Dept Asal
                    const fromDeptSelect = document.getElementById('fromDeptSelect');
                    const fromDeptValue = doc.DeptFrom || '';
                    
                    // Coba cari yang cocok persis
                    let foundFrom = false;
                    for (let i = 0; i < fromDeptSelect.options.length; i++) {
                        if (fromDeptSelect.options[i].value === fromDeptValue) {
                            fromDeptSelect.selectedIndex = i;
                            foundFrom = true;
                            break;
                        }
                    }
                    
                    if (!foundFrom && fromDeptValue) {
                        // Tambahkan sebagai opsi baru jika tidak ditemukan
                        const newOption = new Option(fromDeptValue, fromDeptValue, true, true);
                        fromDeptSelect.add(newOption);
                    }
                    
                    // Set Dept Tujuan - aktifkan untuk edit
                    const toDeptSelect = document.getElementById('toDeptSelect');
                    const toDeptValue = doc.DeptTo || '';
                    
                    // Coba cari yang cocok persis
                    let foundTo = false;
                    for (let i = 0; i < toDeptSelect.options.length; i++) {
                        if (toDeptSelect.options[i].value === toDeptValue) {
                            toDeptSelect.selectedIndex = i;
                            foundTo = true;
                            break;
                        }
                    }
                    
                    if (!foundTo && toDeptValue) {
                        // Tambahkan sebagai opsi baru jika tidak ditemukan
                        const newOption = new Option(toDeptValue, toDeptValue, true, true);
                        toDeptSelect.add(newOption);
                    }
                    
                    toDeptSelect.disabled = false; // Izinkan edit Dept Tujuan
                    
                    // Set field lainnya - semua bisa diedit
                    document.getElementById('shipToInput').value = doc.ShipTo || '';
                    document.getElementById('shipToInput').disabled = false;
                    document.getElementById('vehicleInput').value = doc.VehicleNo || '';
                    document.getElementById('vehicleInput').disabled = false;
                    // Tangani driver - cek berbagai nama field yang mungkin
                    const driverValue = doc.DriverName || doc.Driver || doc.DriverExpedition || '';
                    document.getElementById('driverInput').value = driverValue;
                    document.getElementById('driverInput').disabled = false;
                    
                    // Aktifkan tombol lookup
                    document.getElementById('btnShipTo').disabled = false;
                    document.getElementById('btnVehicle').disabled = false;
                    document.getElementById('btnDriver').disabled = false;
                    
                    // Set badge status
                    const statusBadge = document.getElementById('statusBadge');
                    if (doc.DataStatus === 'Open Data') {
                        statusBadge.className = 'inline-block px-3 py-1.5 bg-green-100 text-green-700 border border-green-300 rounded-lg text-sm font-semibold whitespace-nowrap';
                        statusBadge.textContent = 'Status: ' + doc.DataStatus;
                    } else if (doc.DataStatus === 'Draft') {
                        statusBadge.className = 'inline-block px-3 py-1.5 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded-lg text-sm font-semibold whitespace-nowrap';
                        statusBadge.textContent = 'Status: ' + doc.DataStatus;
                    } else {
                        statusBadge.className = 'inline-block px-3 py-1.5 bg-gray-100 text-gray-700 border border-gray-300 rounded-lg text-sm font-semibold whitespace-nowrap';
                        statusBadge.textContent = 'Status: ' + (doc.DataStatus || 'Unknown');
                    }
                    
                    // Bersihkan dan isi tabel item
                    const tbody = document.getElementById('itemTableBody');
                    tbody.innerHTML = '';
                    
                    if (items.length > 0) {
                        items.forEach(item => {
                            const newRow = tbody.insertRow();
                            newRow.innerHTML = `
                                <td class="text-center"><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
                                <td class="text-center"><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></td>
                                <td class="text-center"><input type="checkbox" style="cursor: pointer;"></td>
                                <td class="text-center"><input type="text" class="table-input text-center" value="" placeholder="Job Order"></td>
                                <td class="text-center">${item.ItemCode || ''}</td>
                                <td class="text-center">${item.ItemName || ''}</td>
                                <td class="text-center">${item.Brand || '--'}</td>
                                <td class="text-center"><input type="number" class="table-input text-center" value="${item.QtyOut || 0}" step="0.01" style="text-align: center; width: 80px;"></td>
                                <td class="text-center">${item.UnitContent || 'Pcs'}</td>
                                <td class="text-center"><input type="text" class="table-input text-center" value="${item.LineRemark || ''}" placeholder="-" style="width: 200px;"></td>
                            `;
                        });
                    } else {
                        // Tambah baris kosong jika tidak ada item
                        const newRow = tbody.insertRow();
                        newRow.innerHTML = `
                            <td class="text-center"><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
                            <td class="text-center"><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></td>
                            <td class="text-center"><input type="checkbox" style="cursor: pointer;"></td>
                            <td class="text-center"><input type="text" class="table-input text-center" value="" placeholder="Job Order"></td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="text-center">--</td>
                            <td class="text-center"><input type="number" class="table-input text-center" value="0.00" step="0.01" style="text-align: center; width: 80px;"></td>
                            <td class="text-center">Pcs</td>
                            <td class="text-center"><input type="text" class="table-input text-center" placeholder="-" style="width: 200px;"></td>
                        `;
                    }
                    
                    // Muat catatan jika ada
                    const notesItems = document.getElementById('notesItems');
                    notesItems.innerHTML = '';
                    if (doc.Remarks) {
                        const noteDiv = document.createElement('div');
                        noteDiv.className = 'note-item';
                        noteDiv.innerHTML = `
                            <div class="flex flex-col gap-1 flex-1">
                                <p class="text-gray-800 text-sm leading-relaxed">${doc.Remarks}</p>
                            </div>
                            <button onclick="removeNote(this)" class="px-2 py-1 bg-red-100 text-red-600 border border-red-300 rounded hover:bg-red-200 transition-colors text-xs font-medium flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                        `;
                        notesItems.appendChild(noteDiv);
                    } else {
                        notesItems.innerHTML = '<p class="text-gray-400 italic text-sm">No notes yet. Press Enter to add from Remark.</p>';
                    }
                    
                } else {
                    await customAlert('Failed to load document: ' + result.message, '⚠️ Error');
                    closeDetail();
                }
            } catch (error) {
                console.error('Error loading document:', error);
                await customAlert('Failed to load document data.', '⚠️ Error');
                closeDetail();
            }
        }

        function closeDetail() {
            document.getElementById('view-detail').style.display = 'none';
            document.getElementById('view-list').style.display = 'flex';
            formChanged = false;
        }

        // Mode Baru: Buka kunci input agar bisa dipilih
        function setNewMode() {
            // Aktifkan field untuk dokumen baru
            document.getElementById('docNoInput').disabled = false;
            document.getElementById('docDateInput').disabled = false;
        
            // Set tanggal hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('docDateInput').value = today;
        
            // ====================================================
            // BAGIAN PENTING: Mengaktifkan Dropdown Dept
            // ====================================================
            document.getElementById('fromDeptSelect').disabled = false;
            document.getElementById('toDeptSelect').disabled = false;
        
            // Aktifkan input Ship To, Vehicle, Driver
            document.getElementById('shipToInput').disabled = false;
            document.getElementById('vehicleInput').disabled = false;
            document.getElementById('driverInput').disabled = false;
        
            // Update status badge
            document.getElementById('statusBadge').className = 'badge warning-pill';
            document.getElementById('statusBadge').textContent = 'Status: New Document';
        
            // Aktifkan tombol lookup
            document.getElementById('btnShipTo').disabled = false;
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Mode View: Kunci input agar tidak bisa diedit
        function setViewMode() {
            // Non-aktifkan field untuk view dokumen yang ada
            document.getElementById('docNoInput').disabled = true;
            document.getElementById('docDateInput').disabled = true;

            // ====================================================
            // BAGIAN PENTING: Mematikan Dropdown Dept (Read Only)
            // ====================================================
            document.getElementById('fromDeptSelect').disabled = true;
            document.getElementById('toDeptSelect').disabled = true;
        
            // Tombol tetap aktif untuk lookup tapi field readonly
            document.getElementById('btnShipTo').disabled = false; 
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Reset Form: Kembalikan pilihan ke placeholder awal
        function clearFormData() {
            document.getElementById('docNoInput').value = '';
            document.getElementById('docDateInput').value = '';
            document.getElementById('shipToInput').value = '';
            document.getElementById('vehicleInput').value = '';
            document.getElementById('driverInput').value = '';
            document.getElementById('remarkTextarea').value = '';
        
            // Reset select ke opsi pertama (Placeholder "- Pilih Dept -")
            document.getElementById('fromDeptSelect').selectedIndex = 0;
            document.getElementById('toDeptSelect').selectedIndex = 0;
        
            const tbody = document.getElementById('itemTableBody');
            tbody.innerHTML = '';
        
            const notesItems = document.getElementById('notesItems');
            notesItems.innerHTML = '<p style="color: rgba(0,0,0,0.5); font-style: italic; font-size: 0.9rem;">No notes yet. Press Enter to add from Remark.</p>';
        }

        // Tangani tombol Enter pada textarea Remark
        function handleRemarkEnter(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                addRemarkNote();
            }
        }

        // Tambah catatan dari textarea remark
        function addRemarkNote() {
            const textarea = document.getElementById('remarkTextarea');
            const noteText = textarea.value.trim();
            
            if (noteText) {
                addNoteToList(noteText);
                textarea.value = '';
                markFormChanged();
            }
        }

        // Clear remark textarea
        function clearRemarkTextarea() {
            const textarea = document.getElementById('remarkTextarea');
            textarea.value = '';
        }

        // Add note to the notes list
        function addNoteToList(noteText) {
            const notesItems = document.getElementById('notesItems');
            
            // Remove placeholder message if exists
            const placeholder = notesItems.querySelector('p.text-gray-400');
            if (placeholder) {
                notesItems.innerHTML = '';
            }
            
            // Create note item
            const noteDiv = document.createElement('div');
            noteDiv.className = 'note-item';
            noteDiv.innerHTML = `
                <div class="flex flex-col gap-1 flex-1">
                    <small class="text-gray-500 text-xs">${new Date().toLocaleString()}</small>
                    <p class="text-gray-800 text-sm leading-relaxed">${noteText}</p>
                </div>
                <button onclick="removeNote(this)" class="px-2 py-1 bg-red-100 text-red-600 border border-red-300 rounded hover:bg-red-200 transition-colors text-xs font-medium flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            `;
            
            notesItems.appendChild(noteDiv);
        }

        // Remove note from list
        async function removeNote(button) {
            const confirmed = await customConfirm(
                'Are you sure you want to <strong>delete this note</strong>?',
                '🗑️ Delete Note'
            );
            if (confirmed) {
                button.closest('.note-item').remove();
                markFormChanged();
                
                // Add placeholder if no notes left
                const notesItems = document.getElementById('notesItems');
                if (notesItems.children.length === 0) {
                    notesItems.innerHTML = '<p class="text-gray-400 italic text-sm">No notes yet. Press Enter to add from Remark.</p>';
                }
            }
        }

        // Customer Lookup Modal
        async function openCustomerLookup() {
            document.getElementById('customerModal').style.display = 'flex';
            document.getElementById('customerSearch').focus();
            document.body.classList.add('modal-open');
            
            // Load initial data
            await loadShipToData();
        }

        async function loadShipToData(search = '') {
            try {
                const url = '/material/issued/shipto' + (search ? '?search=' + encodeURIComponent(search) : '');
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('customerTableBody');
                    tbody.innerHTML = '';
                    
                    if (result.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; padding: 20px;">No data found</td></tr>';
                        return;
                    }
                    
                    result.data.forEach(customer => {
                        const row = tbody.insertRow();
                        row.onclick = function() { selectCustomer(customer.Name, customer.AddShipTo || ''); };
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <td>${customer.Name || ''}</td>
                            <td>${customer.BP_Code || ''}</td>
                            <td>${customer.AddShipTo || ''}</td>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error loading ship to data:', error);
            }
        }

        function closeCustomerLookup() {
            document.getElementById('customerModal').style.display = 'none';
            clearSearch();
            document.body.classList.remove('modal-open');
        }

        function selectCustomer(name, address) {
            document.getElementById('shipToInput').value = name;
            closeCustomerLookup();
            markFormChanged();
        }

        function clearSearch() {
            document.getElementById('customerSearch').value = '';
            filterCustomers();
        }

        // Search/Filter Function
        async function filterCustomers() {
            const searchValue = document.getElementById('customerSearch').value;
            await loadShipToData(searchValue);
        }

        // Sorting Function
        let sortDirection = [true, true, true]; // true = ascending, false = descending

        function sortTable(columnIndex) {
            const table = document.getElementById('customerTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            // Sort rows
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            // Toggle direction for next click
            sortDirection[columnIndex] = !sortDirection[columnIndex];
            
            // Clear and re-append sorted rows
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const customerModal = document.getElementById('customerModal');
            const vehicleModal = document.getElementById('vehicleModal');
            const driverModal = document.getElementById('driverModal');
            const itemModal = document.getElementById('itemModal');
            
            if (event.target === customerModal) {
                closeCustomerLookup();
            } else if (event.target === vehicleModal) {
                closeVehicleLookup();
            } else if (event.target === driverModal) {
                closeDriverLookup();
            } else if (event.target === itemModal) {
                closeItemLookup();
            }
        }

        // ========== VEHICLE LOOKUP ==========
        async function openVehicleLookup() {
            document.getElementById('vehicleModal').style.display = 'flex';
            document.getElementById('vehicleSearch').focus();
            document.body.classList.add('modal-open');
            
            // Load initial data
            await loadVehicleData();
        }

        async function loadVehicleData(search = '') {
            try {
                const url = '/material/issued/vehicles' + (search ? '?search=' + encodeURIComponent(search) : '');
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('vehicleTableBody');
                    tbody.innerHTML = '';
                    
                    if (result.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 20px;">No data found</td></tr>';
                        return;
                    }
                    
                    result.data.forEach(vehicle => {
                        const row = tbody.insertRow();
                        row.onclick = function() { selectVehicle(vehicle.VehicleNo, vehicle.VehicleNo); };
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <td>${vehicle.VehicleNo || ''}</td>
                            <td>${vehicle.VehicleNo || ''}</td>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error loading vehicle data:', error);
            }
        }

        function closeVehicleLookup() {
            document.getElementById('vehicleModal').style.display = 'none';
            clearVehicleSearch();
            document.body.classList.remove('modal-open');
        }

        function selectVehicle(vehicleNo, description) {
            document.getElementById('vehicleInput').value = vehicleNo;
            closeVehicleLookup();
            markFormChanged();
        }

        function clearVehicleSearch() {
            document.getElementById('vehicleSearch').value = '';
            filterVehicles();
        }

        async function filterVehicles() {
            const searchValue = document.getElementById('vehicleSearch').value;
            await loadVehicleData(searchValue);
        }

        let sortVehicleDirection = [true, true];
        function sortVehicleTable(columnIndex) {
            const table = document.getElementById('vehicleTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortVehicleDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortVehicleDirection[columnIndex] = !sortVehicleDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // ========== DRIVER LOOKUP ==========
        async function openDriverLookup() {
            document.getElementById('driverModal').style.display = 'flex';
            document.getElementById('driverSearch').focus();
            document.body.classList.add('modal-open');
            
            // Load initial data
            await loadDriverData();
        }

        async function loadDriverData(search = '') {
            try {
                const url = '/material/issued/drivers' + (search ? '?search=' + encodeURIComponent(search) : '');
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('driverTableBody');
                    tbody.innerHTML = '';
                    
                    if (result.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 20px;">No data found</td></tr>';
                        return;
                    }
                    
                    result.data.forEach(driver => {
                        const row = tbody.insertRow();
                        row.onclick = function() { selectDriver(driver.EmployeeNo, driver.FullName); };
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <td>${driver.EmployeeNo || ''}</td>
                            <td>${driver.FullName || ''}</td>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error loading driver data:', error);
            }
        }

        function closeDriverLookup() {
            document.getElementById('driverModal').style.display = 'none';
            clearDriverSearch();
            document.body.classList.remove('modal-open');
        }

        function selectDriver(id, driverName) {
            document.getElementById('driverInput').value = driverName;
            closeDriverLookup();
            markFormChanged();
        }

        function clearDriverSearch() {
            document.getElementById('driverSearch').value = '';
            filterDrivers();
        }

        async function filterDrivers() {
            const searchValue = document.getElementById('driverSearch').value;
            await loadDriverData(searchValue);
        }

        let sortDriverDirection = [true, true];
        function sortDriverTable(columnIndex) {
            const table = document.getElementById('driverTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortDriverDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortDriverDirection[columnIndex] = !sortDriverDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // ========== ITEM LOOKUP ==========
        function openItemLookup() {
            document.getElementById('itemModal').style.display = 'flex';
            document.getElementById('itemSearch').focus();
            updateSelectedCount();
            document.body.classList.add('modal-open');
        }

        function closeItemLookup() {
            document.getElementById('itemModal').style.display = 'none';
            clearItemSearch();
            // Uncheck all checkboxes
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            document.body.classList.remove('modal-open');
        }

        function clearItemSearch() {
            document.getElementById('itemSearch').value = '';
            filterItems();
        }

        function filterItems() {
            const searchValue = document.getElementById('itemSearch').value.toLowerCase();
            const table = document.getElementById('itemSelectionTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 1; j < cells.length; j++) { // Skip checkbox column
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        function choiceAllItems() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const visibleCheckboxes = Array.from(checkboxes).filter(cb => {
                return cb.closest('tr').style.display !== 'none';
            });
            
            const allChecked = visibleCheckboxes.every(cb => cb.checked);
            visibleCheckboxes.forEach(cb => cb.checked = !allChecked);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('.item-checkbox:checked');
            document.getElementById('selectedCount').textContent = `Selected: ${checkboxes.length} items`;
        }

        // Update count when checkbox changes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('item-checkbox')) {
                updateSelectedCount();
            }
        });

        let sortItemDirection = [true, true, true, true, true];
        function sortItemTable(columnIndex) {
            const table = document.getElementById('itemSelectionTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortItemDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortItemDirection[columnIndex] = !sortItemDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // Add new row to item table
        function addNewRow(button) {
            openItemLookup();
        }

        // Delete row from item table
        async function deleteRow(button) {
            const confirmed = await customConfirm(
                'Are you sure you want to <strong>delete this row</strong>?',
                '🗑️ Delete Row'
            );
            if (confirmed) {
                button.closest('tr').remove();
                markFormChanged();
            }
        }

        async function addSelectedItems() {
            const checkboxes = document.querySelectorAll('.item-checkbox:checked');
            if (checkboxes.length === 0) {
                await customAlert('Please select at least <strong>one item</strong>!', '⚠️ No Item Selected');
                return;
            }

            const tbody = document.getElementById('itemTableBody');

            checkboxes.forEach((checkbox) => {
                const itemCode = checkbox.dataset.itemcode;
                const itemName = checkbox.dataset.itemname;
                const docPo = checkbox.dataset.docpo || '';

                const newRow = tbody.insertRow();
                newRow.innerHTML = `
                    <td class="text-center"><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
                    <td class="text-center"><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></td>
                    <td class="text-center"><input type="checkbox" style="cursor: pointer;"></td>
                    <td class="text-center"><input type="text" class="table-input text-center" value="" placeholder="Job Order"></td>
                    <td class="text-center">${itemCode}</td>
                    <td class="text-center">${itemName}</td>
                    <td class="text-center">--</td>
                    <td class="text-center"><input type="number" class="table-input text-center" value="1.00" step="0.01" style="text-align: center; width: 80px;"></td>
                    <td class="text-center">Pcs</td>
                    <td class="text-center"><input type="text" class="table-input text-center" placeholder="-" style="width: 120px;"></td>
                `;
            });

            closeItemLookup();
            markFormChanged();
            await customAlert(
                `<strong>${checkboxes.length} item(s)</strong> added successfully! ✅`,
                '✅ Items Added'
            );
        }

        async function removeItem(button) {
            const confirmed = await customConfirm(
                'Remove this item?',
                '🗑️ Remove Item'
            );
            if (confirmed) {
                const row = button.closest('tr');
                row.remove();
                markFormChanged();
            }
        }

        function exportItemsExcel() {
            alert('Exporting items to Excel...\n(Simulasi Export Data)');
        }

        // Toggle Detail Row Function
        async function toggleDetail(event, trxUid) {
            event.stopPropagation();
            
            console.log('🔽 toggleDetail called for TRX_UID:', trxUid);
            
            const detailRow = document.getElementById('detail-' + trxUid);
            const expandBtn = event.currentTarget;
            const icon = expandBtn.querySelector('.icon-expand');
            
            console.log('📍 Elements found:', {
                detailRow: !!detailRow,
                expandBtn: !!expandBtn,
                icon: !!icon
            });
            
            if (detailRow.style.display === 'none') {
                // Show detail
                console.log('👁️ Showing detail row...');
                detailRow.style.display = 'table-row';
                expandBtn.classList.add('expanded');
                
                // Load detail items if not already loaded
                const container = detailRow.querySelector('.detail-container');
                console.log('📦 Container found:', !!container);
                
                if (!container) {
                    console.error('❌ .detail-container not found!');
                    return;
                }
                
                const loadingDiv = container.querySelector('.loading-detail');
                console.log('⏳ Loading div found:', !!loadingDiv);
                
                if (loadingDiv) {
                    console.log('📡 Fetching detail items from API...');
                    try {
                        const url = `/material/issued/detail-items/${trxUid}`;
                        console.log('🌐 URL:', url);
                        
                        const response = await fetch(url);
                        console.log('📡 Response status:', response.status, response.statusText);
                        
                        const result = await response.json();
                        console.log('📦 Response data:', result);
                        
                        if (result.success && result.items.length > 0) {
                            console.log(`✅ Got ${result.items.length} items, building table...`);
                            let tableHtml = `
                                <div class="overflow-x-auto rounded-lg border border-gray-300">
                                <table class="w-full text-xs" id="detailTable-${trxUid}">
                                    <thead class="bg-gray-100 sticky top-0">
                                        <tr>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">TRX Date</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Brand</th>
                                            <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Qty Out</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Line Remark</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Period</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Dept From</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;
                            
                            result.items.forEach((item, index) => {
                                const rowClass = index % 2 === 0 ? 'bg-white hover:bg-gray-50' : 'bg-gray-50 hover:bg-gray-100';
                                tableHtml += `
                                    <tr class="${rowClass} border-b border-gray-200 transition-colors">
                                        <td class="px-2 py-1.5">
                                            <input type="date" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs" 
                                                   value="${item.TRX_Date ? item.TRX_Date.split('T')[0] : ''}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'TRX_Date', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5"><span class="font-medium text-gray-700">${item.ItemCode || ''}</span></td>
                                        <td class="px-2 py-1.5 text-gray-700">${item.ItemName || ''}</td>
                                        <td class="px-2 py-1.5">
                                            <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs" 
                                                   value="${item.Brand || ''}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'Brand', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5">
                                            <input type="number" step="0.01" class="w-24 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs text-right font-semibold" 
                                                   value="${parseFloat(item.QtyOut || 0).toFixed(2)}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'QtyOut', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5">
                                            <input type="text" class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs" 
                                                   value="${item.UnitContent || 'Pcs'}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'UnitContent', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5">
                                            <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs" 
                                                   value="${item.LineRemark || ''}" 
                                                   placeholder="Add remark..."
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'LineRemark', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5 text-center">
                                            <input type="number" class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs text-center" 
                                                   value="${item.LastDocStatus || ''}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'LastDocStatus', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5 text-center">
                                            <input type="text" class="w-24 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs text-center" 
                                                   value="${item.Period || ''}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'Period', this.value)">
                                        </td>
                                        <td class="px-2 py-1.5 text-center">
                                            <input type="number" class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-xs text-center" 
                                                   value="${item.DeptIdFrom || ''}" 
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'DeptIdFrom', this.value)">
                                        </td>
                                    </tr>`;
                            });
                            
                            tableHtml += `
                                    </tbody>
                                </table>
                                </div>`;
                            
                            console.log('🎨 Updating container with table HTML...');
                            container.innerHTML = tableHtml;
                            console.log('✅ Detail table rendered successfully!');
                        } else {
                            console.log('⚠️ No items found or empty result');
                            container.innerHTML = `
                                <div class="flex flex-col items-center justify-center py-8">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="mt-3 text-gray-500 font-medium">No detail items found</p>
                                </div>`;
                        }
                    } catch (error) {
                        console.error('❌ Error loading detail items:', error);
                        console.error('Error details:', error.message);
                        console.error('Stack:', error.stack);
                        container.innerHTML = `
                            <div class="flex flex-col items-center justify-center py-8">
                                <svg class="w-16 h-16 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="mt-3 text-red-600 font-medium">Failed to load details. Please try again.</p>
                            </div>`;
                    }
                } else {
                    console.log('ℹ️ Detail already loaded (no loading-detail div)');
                }
            } else {
                // Hide detail
                console.log('🔼 Hiding detail row...');
                detailRow.style.display = 'none';
                expandBtn.classList.remove('expanded');
            }
        }

        // Track detail changes
        const detailChanges = {};
        
        function markDetailChanged(trxUid, index, field, value) {
            if (!detailChanges[trxUid]) {
                detailChanges[trxUid] = {};
            }
            if (!detailChanges[trxUid][index]) {
                detailChanges[trxUid][index] = {};
            }
            detailChanges[trxUid][index][field] = value;
            console.log('Detail changed:', trxUid, index, field, value);
        }

        // Sort detail table
        const detailSortDirections = {};
        
        function sortDetailTable(trxUid, columnIndex) {
            const table = document.getElementById('detailTable-' + trxUid);
            if (!table) return;
            
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            // Initialize sort direction for this table if not exists
            if (!detailSortDirections[trxUid]) {
                detailSortDirections[trxUid] = {};
            }
            if (detailSortDirections[trxUid][columnIndex] === undefined) {
                detailSortDirections[trxUid][columnIndex] = true;
            }
            
            // Sort rows
            rows.sort((a, b) => {
                let aValue, bValue;
                const aCells = a.getElementsByTagName('td');
                const bCells = b.getElementsByTagName('td');
                
                // For editable columns (8, 9, 10), get value from input
                if (columnIndex >= 8 && columnIndex <= 10) {
                    const aInput = aCells[columnIndex].querySelector('input');
                    const bInput = bCells[columnIndex].querySelector('input');
                    aValue = aInput ? aInput.value.trim().toLowerCase() : '';
                    bValue = bInput ? bInput.value.trim().toLowerCase() : '';
                } else {
                    aValue = aCells[columnIndex].textContent.trim().toLowerCase();
                    bValue = bCells[columnIndex].textContent.trim().toLowerCase();
                }
                
                // Try to compare as numbers if possible
                const aNum = parseFloat(aValue);
                const bNum = parseFloat(bValue);
                
                if (!isNaN(aNum) && !isNaN(bNum)) {
                    return detailSortDirections[trxUid][columnIndex] ? aNum - bNum : bNum - aNum;
                } else {
                    if (detailSortDirections[trxUid][columnIndex]) {
                        return aValue > bValue ? 1 : -1;
                    } else {
                        return aValue < bValue ? 1 : -1;
                    }
                }
            });
            
            // Toggle direction for next click
            detailSortDirections[trxUid][columnIndex] = !detailSortDirections[trxUid][columnIndex];
            
            // Clear and re-append sorted rows
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }
    </script>
</body>
</html>