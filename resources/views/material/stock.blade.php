<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Monitoring Stock - IM MEI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-stock.css') }}">
    
    <!-- Konfigurasi Routes untuk JavaScript -->
    <script>
        window.APP_ROUTES = {
            materialStockIndex: '{{ route("material.stock.index") }}',
            materialStockData: '{{ route("material.stock.data") }}',
            materialStockStockCard: '{{ route("material.stock.stock-card") }}',
            materialStockPriceHistory: '{{ route("material.stock.price-history") }}',
            materialStockExport: '{{ route("material.stock.export") }}',
            materialStockAvailableActions: '{{ route("material.stock.available-actions") }}',
            materialStockViewDetail: '{{ route("material.stock.view-detail") }}',
            materialStockViewHistory: '{{ route("material.stock.view-history") }}',
            materialStockExportAdvanced: '{{ route("material.stock.export-advanced") }}'
        };
    </script>
    
    <style>
        /* Action Dropdown Styles */
        .action-dropdown {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            min-width: 280px;
            max-width: 350px;
            animation: fadeInDown 0.2s ease-out;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .action-dropdown-header {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px 8px 0 0;
        }
        
        .action-dropdown-header .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        
        .action-dropdown-header .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .action-dropdown-info {
            padding: 10px 16px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            font-size: 12px;
        }
        
        .action-dropdown-info .info-item {
            display: flex;
            justify-content: space-between;
            padding: 4px 8px;
            background: white;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
        }
        
        .action-dropdown-body {
            padding: 8px;
            max-height: 350px;
            overflow-y: auto;
        }
        
        .action-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
            margin-bottom: 6px;
            text-align: left;
        }
        
        .action-btn:hover:not(:disabled) {
            background: #f3f4f6;
            border-color: #d1d5db;
            transform: translateX(4px);
        }
        
        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: #f9fafb;
        }
        
        .action-btn.btn-primary {
            border-color: #3b82f6;
            color: #1e40af;
        }
        
        .action-btn.btn-primary:hover:not(:disabled) {
            background: #eff6ff;
            border-color: #2563eb;
        }
        
        .action-btn.btn-success {
            border-color: #10b981;
            color: #065f46;
        }
        
        .action-btn.btn-success:hover:not(:disabled) {
            background: #d1fae5;
            border-color: #059669;
        }
        
        .action-btn.btn-info {
            border-color: #06b6d4;
            color: #0e7490;
        }
        
        .action-btn.btn-info:hover:not(:disabled) {
            background: #cffafe;
            border-color: #0891b2;
        }
        
        .action-btn svg {
            flex-shrink: 0;
        }
        
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            padding: 16px 20px;
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .modal-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }
        
        .modal-footer {
            padding: 12px 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            background: #f9fafb;
        }
        
        .detail-section {
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
        }
        
        .action-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .action-icon-btn:hover {
            background: #f3f4f6;
            border-color: #3b82f6;
            color: #3b82f6;
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 lg:overflow-y-auto">
            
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

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">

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
                        
                        <!-- TABLET & DESKTOP (â‰¥768px) -->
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
                    <strong>â„¹ï¸ Info Filter:</strong> <span id="filterInfoText"></span>
                </div>
            </section>

            <!-- Table Card -->
            <section id="view-list" class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable" style="position: relative;">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between flex-shrink-0">
                    <h4 class="text-sm font-semibold text-gray-800">Stock Monitoring List</h4>
                    <span class="text-xs text-gray-600 font-medium" id="entryCount">Loading...</span>
                </div>

                @if(isset($error))
                    <div class="mx-3 my-2 px-3 py-2 bg-red-50 border border-red-200 rounded">
                        <p class="text-xs text-red-700"><strong>Error:</strong> {{ $error }}</p>
                    </div>
                @endif

                <!-- Modern Loading Overlay -->
                <div class="loading-overlay hidden" id="loadingOverlay" style="position: absolute; inset: 0; z-index: 1000;">
                    <svg class="animate-spin h-12 w-12 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="mt-4 text-sm text-gray-700 font-medium">Loading stock data...</p>
                </div>
                
                <div class="table-wrapper-scroll">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 120px;">Item Code</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 250px;">Item Name</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 60px;">Unit</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 100px;">Category</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">Item Price</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">Last PO</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;" id="headerEndUntil">End Until: {{ date('d-M-y', strtotime($dateFrom)) }}</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;" id="headerEndFor">End For: {{ date('d-M-y', strtotime($dateTo)) }}</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 120px;">Subtotal</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">PPN </th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 120px;">Total</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="11" class="px-2 py-12 text-center text-gray-400">
                                    <div class="text-sm">Loading data...</div>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gradient-to-r from-blue-900 to-blue-700 sticky bottom-0 z-10">
                            <tr>
                                <td colspan="8" class="px-2 py-2 text-center text-white font-bold text-xs">Grand Total:</td>
                                <td class="px-2 py-2 text-center text-yellow-300 font-bold text-xs" id="footerSubtotal">0.00</td>
                                <td class="px-2 py-2 text-center text-yellow-300 font-bold text-xs" id="footerPPN">0.00</td>
                                <td class="px-2 py-2 text-center text-green-300 font-bold text-sm" id="footerTotal">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            </div>

            @include('components.footer')

        </main>
    </div>

    <!-- Stock Card Modal -->
    <div id="stockCardModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl min-h-[500px] max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> 
                    Stock Card Details
                </h3>
            </div>
            <div class="px-3 sm:px-4 py-2 bg-blue-50 border-b border-blue-200">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 font-medium">Item Code:</span>
                        <span id="stockCardItemCode" class="text-gray-900 font-semibold">-</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 font-medium">Item Name:</span>
                        <span id="stockCardItemName" class="text-gray-900 font-semibold truncate" title="">-</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 font-medium">Period:</span>
                        <span id="stockCardPeriod" class="text-blue-600 font-semibold">-</span>
                    </div>
                </div>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col min-h-0">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="stockCardSearch" placeholder="Enter text to search..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1" onclick="searchStockCard()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearStockCardSearch()">Clear</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">List</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Doc Date</th>
                                <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Qty IN</th>
                                <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Qty OUT</th>
                                <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Balance</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Cut Off In</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Cut Off Out</th>
                            </tr>
                        </thead>
                        <tbody id="stockCardTableBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Loading data...</span>
                                        <span class="text-xs">Please wait</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-3 py-2 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-2 mt-2">
                    <div class="flex flex-wrap gap-2 text-xs font-medium text-gray-700">
                        <span id="stockCardCount">0 entries</span>
                        <span>Total IN: <strong class="text-blue-600" id="totalQtyIn">0.00</strong></span>
                        <span>Total OUT: <strong class="text-red-600" id="totalQtyOut">0.00</strong></span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <button class="px-4 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 font-semibold text-xs transition-colors flex items-center gap-1" onclick="confirmStockCard()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK
                        </button>
                        <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="exportStockCard()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                        </button>
                        <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeStockCardModal()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Price History Modal -->
    <div id="priceHistoryModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl min-h-[500px] max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> 
                    Price History
                </h3>
            </div>
            <div class="px-3 sm:px-4 py-2 bg-green-50 border-b border-green-200">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 font-medium">Item Code:</span>
                        <span id="priceHistoryItemCode" class="text-gray-900 font-semibold">-</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 font-medium">Item Name:</span>
                        <span id="priceHistoryItemName" class="text-gray-900 font-semibold truncate" title="">-</span>
                    </div>
                </div>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col min-h-0">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <select id="priceHistorySearchField" class="px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select field to search...</option>
                        <option value="DocNo">Doc No</option>
                        <option value="Vendor">Vendor</option>
                        <option value="ItemName">Item Name</option>
                    </select>
                    <input type="text" id="priceHistorySearch" placeholder="Enter text to search..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1" onclick="searchPriceHistory()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearPriceHistorySearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closePriceHistoryModal()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                    </button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">TRX_Date</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Item Price</th>
                                <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Qty PO</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Uom</th>
                                <th class="px-2 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Sub Total Final</th>
                                <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Vendor</th>
                            </tr>
                        </thead>
                        <tbody id="priceHistoryTableBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Loading price history...</span>
                                        <span class="text-xs">Please wait</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-3 py-2 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-2 mt-2">
                    <div class="flex flex-wrap gap-2 text-xs font-medium text-gray-700">
                        <span id="priceHistoryCount">0 entries</span>
                        <span>Total Qty: <strong class="text-blue-600" id="totalQtyPO">0.00</strong></span>
                        <span>Total Item Price: <strong class="text-indigo-600" id="totalItemPrice">0.00</strong></span>
                        <span>Total Amount: <strong class="text-green-600" id="totalSubTotalFinal">0.00</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Material Stock JavaScript -->
    <script src="{{ asset('js/material-stock.js') }}?v={{ time() }}"></script>
    
    <!-- Modal Not Permitted -->
    @include('components.modal-not-permitted')

</body>
</html>