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
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-stock.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800">Material Stock Monitoring - IM MEI</h3>
                        <p class="text-xs text-gray-500">Monitoring Posisi Stok Material - Inventory Management</p>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-semibold shadow-md">
                            {{ strtoupper(substr($user->UserLogon ?? 'AX', 0, 2)) }}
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
                            <button onclick="exportExcel()" class="w-full px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                            </button>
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
                            
                            <button onclick="exportExcel()" class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                            </button>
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

            <!-- Table Card -->
            <section id="view-list" class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable" style="position: relative;">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between flex-shrink-0">
                    <h4 class="text-sm font-semibold text-gray-800">Stock Monitoring List</h4>
                    <span class="text-xs text-gray-600">Total: <strong class="text-blue-600" id="entryCount">0</strong></span>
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
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 40px;">List</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 120px;">Item Code</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 250px;">Item Name</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 60px;">Unit</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 100px;">Category</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">Item Price</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">Last PO</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;" id="headerEndUntil">End Until: {{ date('d-M-y', strtotime($dateFrom)) }}</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;" id="headerEndFor">End For: {{ date('d-M-y', strtotime($dateTo)) }}</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 120px;">Subtotal</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">PPN (11%)</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 120px;">Total</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody" class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="12" class="px-2 py-12 text-center text-gray-400">
                                    <div class="text-sm">Loading data...</div>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gradient-to-r from-blue-900 to-blue-700 sticky bottom-0 z-10">
                            <tr>
                                <td colspan="9" class="px-2 py-2 text-center text-white font-bold text-xs">Grand Total:</td>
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
    <div class="stock-card-modal" id="stockCardModal">
        <div class="stock-card-content">
            <div class="stock-card-header">
                <h3 id="stockCardTitle">Here's the Card Stock of item</h3>
            </div>
            
            <div class="stock-card-body">
                <div class="stock-card-search">
                    <input 
                        type="text" 
                        id="stockCardSearch" 
                        placeholder="Enter text to search..."
                    >
                    <button onclick="searchStockCard()" class="btn-card btn-ok" style="width: 80px;">Find</button>
                    <button onclick="clearStockCardSearch()" class="btn-card" style="background: #64748b; color: white; width: 80px;">Clear</button>
                </div>
                
                <div class="stock-card-body-wrapper">
                    <table class="stock-card-table">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">List</th>
                                <th style="min-width: 120px;">Doc No</th>
                                <th style="min-width: 110px;">Doc Date</th>
                                <th style="width: 100px; text-align: right;">Qty IN</th>
                                <th style="width: 100px; text-align: right;">Qty OUT</th>
                                <th style="width: 100px; text-align: right;">Balance</th>
                                <th style="min-width: 130px;">Cut Off In</th>
                                <th style="min-width: 130px;">Cut Off Out</th>
                            </tr>
                        </thead>
                        <tbody id="stockCardTableBody">
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 30px; color: #888;">
                                    Loading...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="stock-card-footer">
                <div class="stock-card-totals">
                    <span id="stockCardCount">0 entries</span>
                    <span>Total IN: <strong id="totalQtyIn">0.00</strong></span>
                    <span>Total OUT: <strong id="totalQtyOut">0.00</strong></span>
                </div>
                <div class="stock-card-buttons">
                    <button onclick="confirmStockCard()" class="btn-card btn-ok"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK</button>
                    <button onclick="exportStockCard()" class="btn-card btn-excel"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel</button>
                    <button onclick="closeStockCardModal()" class="btn-card btn-close"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Price History Modal -->
    <div class="price-history-modal" id="priceHistoryModal">
        <div class="price-history-content">
            <div class="price-history-header">
                <h3 id="priceHistoryTitle">Here's the item price history</h3>
            </div>
            
            <div class="price-history-body">
                <div class="price-history-search">
                    <select id="priceHistorySearchField" class="form-select">
                        <option value="">Select field to search...</option>
                        <option value="DocNo">Doc No</option>
                        <option value="Vendor">Vendor</option>
                        <option value="ItemName">Item Name</option>
                    </select>
                    <input 
                        type="text" 
                        id="priceHistorySearch" 
                        placeholder="Enter text to search..."
                    >
                    <button onclick="searchPriceHistory()" class="btn-card btn-ok" style="width: 80px;">Find</button>
                    <button onclick="clearPriceHistorySearch()" class="btn-card" style="background: #64748b; color: white; width: 80px;">Clear</button>
                    <button onclick="closePriceHistoryModal()" class="btn-card btn-close" style="width: 80px;"><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                
                <div class="price-history-body-wrapper">
                    <table class="price-history-table">
                        <thead>
                            <tr>
                                <th style="min-width: 120px;">Doc No</th>
                                <th style="min-width: 110px;">TRX_Date</th>
                                <th style="min-width: 100px;">Item Code</th>
                                <th style="min-width: 200px;">Item Name</th>
                                <th style="width: 120px; text-align: right;">Item Price</th>
                                <th style="width: 80px; text-align: right;">Qty PO</th>
                                <th style="width: 60px;">Uom</th>
                                <th style="width: 120px; text-align: right;">Sub Total Final</th>
                                <th style="min-width: 180px;">Vendor</th>
                            </tr>
                        </thead>
                        <tbody id="priceHistoryTableBody">
                            <tr>
                                <td colspan="9" style="text-align: center; padding: 30px; color: #888;">
                                    Loading...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="price-history-footer">
                <div class="price-history-totals">
                    <span id="priceHistoryCount">0 entries</span>
                    <span>Total Qty: <strong id="totalQtyPO">0.00</strong></span>
                    <span>Total Amount: <strong id="totalSubTotalFinal">0.00</strong></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentData = [];
        
        // Muat data saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing...');
            
            // Cek apakah elemen ada
            const deptSelect = document.getElementById('department');
            const dateFrom = document.getElementById('dateFrom');
            const dateTo = document.getElementById('dateTo');
            
            console.log('Department select found:', deptSelect);
            console.log('Department options count:', deptSelect ? deptSelect.options.length : 0);
            
            // Muat data awal
            loadStockData();
            
            // Auto-reload saat filter berubah
            dateFrom.addEventListener('change', validateAndLoadData);
            dateTo.addEventListener('change', validateAndLoadData);
            deptSelect.addEventListener('change', loadStockData);
            
            console.log('Auto-reload event listeners registered');
        });
        
        // Validasi rentang tanggal dan muat data
        function validateAndLoadData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            if (dateFrom && dateTo) {
                const fromDate = new Date(dateFrom);
                const toDate = new Date(dateTo);
                
                if (fromDate > toDate) {
                    alert('Error: "From Date" tidak boleh lebih besar dari "To Date"');
                    // Reset dateTo ke dateFrom
                    document.getElementById('dateTo').value = dateFrom;
                    return;
                }
            }
            
            loadStockData();
        }
        
        // Muat data stok
        function loadStockData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            console.log('Loading data with filters:', { dateFrom, dateTo, department });
            
            // Show loading overlay
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('errorMessage').classList.remove('show');
            
            // Make AJAX request
            fetch(`{{ route('material.stock.data') }}?date_from=${dateFrom}&date_to=${dateTo}&department=${department}`)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    if (data.success) {
                        currentData = data.data;
                        renderTable(data.data);
                        updateTotals(data.totals);
                        updateHeaders(data.dateFrom, data.dateTo);
                        document.getElementById('entryCount').textContent = `Showing ${data.totals.count} entries`;
                        
                        // Show filter info if exists
                        const filterInfo = document.getElementById('filterInfoMessage');
                        const filterInfoText = document.getElementById('filterInfoText');
                        if (data.filterInfo && data.filterInfo.message) {
                            filterInfoText.textContent = data.filterInfo.message;
                            filterInfo.style.display = 'block';
                        } else {
                            filterInfo.style.display = 'none';
                        }
                    } else {
                        console.error('Server returned success:false', data.message);
                        showError(data.message || 'Failed to load data');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    showError('Failed to load data: ' + error.message);
                })
                .finally(() => {
                    // Sembunyikan loading overlay
                    document.getElementById('loadingOverlay').classList.add('hidden');
                });
        }
        
        // Render tabel
        function renderTable(stocks) {
            const tbody = document.getElementById('tableBody');
            
            if (stocks.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                            No stock data available
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            stocks.forEach(stock => {
                const hasStock = (stock.EndStock > 0);
                const bgColor = hasStock ? '#e8f5e9' : 'transparent';
                const checked = hasStock ? 'checked' : '';
                
                html += `
                    <tr style="background: ${bgColor};" data-item="${stock.ItemCode}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="stock-checkbox" ${checked}>
                        </td>
                        <td class="clickable-column" style="text-align: center;" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                            ${stock.ItemCode || ''}
                            <span class="info-icon">i</span>
                        </td>
                        <td class="clickable-column" style="text-align: center;" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                            ${stock.ItemName || ''}
                            <span class="info-icon">i</span>
                        </td>
                        <td style="text-align: center;">${stock.Unit || 'PCS'}</td>
                        <td style="text-align: center;">${stock.Category || '-'}</td>
                        <td class="clickable-column" style="text-align: center;" onclick="showPriceHistory('${stock.ItemCode}', '${stock.ItemName}')">
                            ${formatNumber(stock.BasePrice)}
                            <span class="info-icon">i</span>
                        </td>
                        <td style="text-align: center;"></td>
                        <td style="text-align: center; background-color: #e3f2fd;"></td>
                        <td style="text-align: center; background-color: #e8f5e9;"></td>
                        <td style="text-align: center;">${formatNumber(stock.Subtotal)}</td>
                        <td style="text-align: center;">${formatNumber(stock.PPN)}</td>
                        <td style="text-align: center; font-weight: 600;">${formatNumber(stock.Total)}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        // Update total
        function updateTotals(totals) {
            document.getElementById('footerSubtotal').textContent = formatNumber(totals.subtotal);
            document.getElementById('footerPPN').textContent = formatNumber(totals.ppn);
            document.getElementById('footerTotal').textContent = formatNumber(totals.total);
        }
        
        // Update header
        function updateHeaders(dateFrom, dateTo) {
            const formattedDateFrom = formatDate(dateFrom);
            const formattedDateTo = formatDate(dateTo);
            document.getElementById('headerEndUntil').textContent = `End Until: ${formattedDateFrom}`;
            document.getElementById('headerEndFor').textContent = `End For: ${formattedDateTo}`;
        }
        
        // Format angka
        function formatNumber(num) {
            return parseFloat(num || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        // Format tanggal ke dd-MMM-yy
        function formatDate(dateString) {
            const date = new Date(dateString);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const day = String(date.getDate()).padStart(2, '0');
            const month = months[date.getMonth()];
            const year = String(date.getFullYear()).slice(-2);
            return `${day}-${month}-${year}`;
        }
        
        // Tampilkan pesan error
        function showError(message) {
            document.getElementById('errorText').textContent = message;
            document.getElementById('errorMessage').classList.add('show');
            document.getElementById('tableBody').innerHTML = `
                <tr>
                    <td colspan="12" style="text-align: center; padding: 30px; color: #ff6b6b;">
                        Error loading data. Please try again.
                    </td>
                </tr>
            `;
        }
        
        // Terapkan filter
        function applyFilter() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            if (!dateFrom || !dateTo) {
                alert('Please select both From and To dates');
                return;
            }
            
            loadStockData();
        }
        
        // Search functionality
        function doSearch() {
            // Get value from visible input (mobile or desktop)
            const mobileInput = document.getElementById('searchInputMobile');
            const desktopInput = document.getElementById('searchInputDesktop');
            const keyword = (mobileInput.offsetParent !== null ? mobileInput.value : desktopInput.value).toLowerCase();
            
            const rows = document.querySelectorAll('#tableBody tr');
            
            let visibleCount = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isVisible = text.includes(keyword);
                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });
            
            document.getElementById('entryCount').textContent = `Showing ${visibleCount} entries`;
        }

        function clearSearch() {
            // Clear both inputs
            document.getElementById('searchInputMobile').value = '';
            document.getElementById('searchInputDesktop').value = '';
            const rows = document.querySelectorAll('#tableBody tr');
            rows.forEach(row => row.style.display = '');
            document.getElementById('entryCount').textContent = `Showing ${currentData.length} entries`;
        }

        function exportExcel() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            // Get search value from visible input (mobile or desktop)
            const mobileInput = document.getElementById('searchInputMobile');
            const desktopInput = document.getElementById('searchInputDesktop');
            const searchInput = (mobileInput.offsetParent !== null ? mobileInput.value : desktopInput.value);
            
            // Build URL with parameters
            const params = new URLSearchParams({
                date_from: dateFrom,
                date_to: dateTo,
                department: department,
                search: searchInput
            });
            
            // Redirect ke endpoint export
            window.location.href = `/material/stock/export?${params.toString()}`;
        }
        
        // Toggle visibilitas kolom harga
        document.getElementById('priceCheckbox')?.addEventListener('change', function() {
            const priceColumns = document.querySelectorAll('table th:nth-child(6), table td:nth-child(6)');
            priceColumns.forEach(col => {
                col.style.display = this.checked ? '' : 'none';
            });
        });

        // Stock Card Functions
        let stockCardData = [];
        let currentStockCardItem = '';

        function showStockCard(itemCode, itemName) {
            currentStockCardItem = itemCode;
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            // Update modal title
            document.getElementById('stockCardTitle').textContent = 
                `Here's the Card Stock of item : ${itemCode} ${itemName} --> From Date : ${formatDateShort(dateFrom)} Until : ${formatDateShort(dateTo)}`;
            
            // Show modal
            document.getElementById('stockCardModal').classList.add('show');
            
            // Load stock card data
            loadStockCardData(itemCode, dateFrom, dateTo);
        }

        function loadStockCardData(itemCode, dateFrom, dateTo) {
            const tbody = document.getElementById('stockCardTableBody');
            tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 30px;">Loading...</td></tr>';
            
            fetch(`{{ route('material.stock.stock-card') }}?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}&location=SKI`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        stockCardData = data.data;
                        renderStockCardTable(data.data);
                    } else {
                        tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 30px; color: #ef4444;">${data.message || 'Failed to load stock card'}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Stock card error:', error);
                    tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 30px; color: #ef4444;">Error: ${error.message}</td></tr>`;
                });
        }

        function renderStockCardTable(data) {
            const tbody = document.getElementById('stockCardTableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 30px; color: #888;">No transaction found</td></tr>';
                updateStockCardTotals([]);
                return;
            }
            
            let html = '';
            data.forEach((item, index) => {
                html += `
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="stock-card-checkbox" data-index="${index}">
                        </td>
                        <td style="text-align: center;">${item.DocNo || '-'}</td>
                        <td style="text-align: center;">${item.DocDate ? formatDateOnly(item.DocDate) : '-'}</td>
                        <td style="text-align: center;">${formatNumber(item.QtyIn)}</td>
                        <td style="text-align: center;">${formatNumber(item.QtyOut)}</td>
                        <td style="text-align: center; font-weight: 600;">${formatNumber(item.Balance)}</td>
                        <td style="text-align: center;">${item.CutOffIn || '-'}</td>
                        <td style="text-align: center;">${item.CutOffOut || '-'}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            updateStockCardTotals(data);
        }

        function updateStockCardTotals(data) {
            const totalIn = data.reduce((sum, item) => sum + (parseFloat(item.QtyIn) || 0), 0);
            const totalOut = data.reduce((sum, item) => sum + (parseFloat(item.QtyOut) || 0), 0);
            
            document.getElementById('stockCardCount').textContent = `${data.length} entries`;
            document.getElementById('totalQtyIn').textContent = formatNumber(totalIn);
            document.getElementById('totalQtyOut').textContent = formatNumber(totalOut);
        }

        function searchStockCard() {
            const searchText = document.getElementById('stockCardSearch').value.toLowerCase();
            
            if (!searchText) {
                renderStockCardTable(stockCardData);
                return;
            }
            
            const filtered = stockCardData.filter(item => 
                (item.DocNo && item.DocNo.toLowerCase().includes(searchText)) ||
                (item.Remarks && item.Remarks.toLowerCase().includes(searchText))
            );
            
            renderStockCardTable(filtered);
        }

        function clearStockCardSearch() {
            document.getElementById('stockCardSearch').value = '';
            renderStockCardTable(stockCardData);
        }

        function confirmStockCard() {
            const checkedItems = document.querySelectorAll('.stock-card-checkbox:checked');
            console.log(`Selected ${checkedItems.length} items from stock card`);
            closeStockCardModal();
        }

        function exportStockCard() {
            console.log('Export stock card for item:', currentStockCardItem);
            // Implement Excel export logic here
            alert('Export functionality will be implemented');
        }

        function closeStockCardModal() {
            document.getElementById('stockCardModal').classList.remove('show');
            document.getElementById('stockCardSearch').value = '';
            stockCardData = [];
        }

        function formatDateShort(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const month = months[date.getMonth()];
            const year = String(date.getFullYear()).slice(-2);
            return `${day}-${month}-${year}`;
        }

        function formatDateOnly(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');
            return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
        }

        // Close modal when clicking outside
        document.getElementById('stockCardModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeStockCardModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (document.getElementById('stockCardModal').classList.contains('show')) {
                    closeStockCardModal();
                }
                if (document.getElementById('priceHistoryModal').classList.contains('show')) {
                    closePriceHistoryModal();
                }
            }
        });

        // Price History Functions
        let priceHistoryData = [];
        let currentPriceHistoryItem = '';

        function showPriceHistory(itemCode, itemName) {
            currentPriceHistoryItem = itemCode;
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            // Update modal title
            document.getElementById('priceHistoryTitle').textContent = 
                `Here's the item price history: ${itemCode} ${itemName} --> List :`;
            
            // Show modal
            document.getElementById('priceHistoryModal').classList.add('show');
            
            // Load price history data
            loadPriceHistoryData(itemCode, dateFrom, dateTo);
        }

        function loadPriceHistoryData(itemCode, dateFrom, dateTo) {
            const tbody = document.getElementById('priceHistoryTableBody');
            tbody.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 30px;">Loading...</td></tr>';
            
            fetch(`{{ route('material.stock.price-history') }}?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        priceHistoryData = data.data;
                        renderPriceHistoryTable(data.data);
                    } else {
                        tbody.innerHTML = `<tr><td colspan="9" style="text-align: center; padding: 30px; color: #ef4444;">${data.message || 'Failed to load price history'}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Price history error:', error);
                    tbody.innerHTML = `<tr><td colspan="9" style="text-align: center; padding: 30px; color: #ef4444;">Error: ${error.message}</td></tr>`;
                });
        }

        function renderPriceHistoryTable(data) {
            const tbody = document.getElementById('priceHistoryTableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 30px; color: #888;">No purchase order found</td></tr>';
                updatePriceHistoryTotals([]);
                return;
            }
            
            let html = '';
            data.forEach((item, index) => {
                html += `
                    <tr>
                        <td style="text-align: center;">${item.DocNo || '-'}</td>
                        <td style="text-align: center;">${item.TRX_Date ? formatDateOnly(item.TRX_Date) : '-'}</td>
                        <td style="text-align: center;">${item.ItemCode || '-'}</td>
                        <td style="text-align: center;">${item.ItemName || '-'}</td>
                        <td style="text-align: center; font-weight: 600; color: #2563eb;">${formatNumber(item.ItemPrice)}</td>
                        <td style="text-align: center;">${formatNumber(item.QtyPO)}</td>
                        <td style="text-align: center;">${item.Uom || 'PCS'}</td>
                        <td style="text-align: center; font-weight: 600;">${formatNumber(item.SubTotalFinal)}</td>
                        <td style="text-align: center;">${item.Vendor || '-'}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            updatePriceHistoryTotals(data);
        }

        function updatePriceHistoryTotals(data) {
            const totalQty = data.reduce((sum, item) => sum + (parseFloat(item.QtyPO) || 0), 0);
            const totalAmount = data.reduce((sum, item) => sum + (parseFloat(item.SubTotalFinal) || 0), 0);
            
            document.getElementById('priceHistoryCount').textContent = `${data.length} entries`;
            document.getElementById('totalQtyPO').textContent = formatNumber(totalQty);
            document.getElementById('totalSubTotalFinal').textContent = formatNumber(totalAmount);
        }

        function searchPriceHistory() {
            const searchField = document.getElementById('priceHistorySearchField').value;
            const searchText = document.getElementById('priceHistorySearch').value.toLowerCase();
            
            if (!searchField || !searchText) {
                alert('Please select a field and enter search text');
                return;
            }
            
            const filtered = priceHistoryData.filter(item => {
                const fieldValue = item[searchField];
                return fieldValue && fieldValue.toString().toLowerCase().includes(searchText);
            });
            
            renderPriceHistoryTable(filtered);
        }

        function clearPriceHistorySearch() {
            document.getElementById('priceHistorySearchField').value = '';
            document.getElementById('priceHistorySearch').value = '';
            renderPriceHistoryTable(priceHistoryData);
        }

        function closePriceHistoryModal() {
            document.getElementById('priceHistoryModal').classList.remove('show');
            document.getElementById('priceHistorySearchField').value = '';
            document.getElementById('priceHistorySearch').value = '';
            priceHistoryData = [];
        }

        // Close price history modal when clicking outside
        document.getElementById('priceHistoryModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePriceHistoryModal();
            }
        });
    </script>

</body>
</html>
