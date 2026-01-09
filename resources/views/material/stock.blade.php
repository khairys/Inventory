<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Monitoring Stock - WMS Pro</title>
    
    <!-- CSS untuk mencegah tampilan tanpa style -->
    <style>
        /* Cegah tampilan tanpa style */
        body { margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { min-width: 260px; }
        [class*="bg-gradient"] { background: #f5f7fa; }
    </style>
    
    <!-- Pra-koneksi ke CDN untuk loading lebih cepat -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-issued.css') }}">
    
    <style>
        /* Overlay Loading Modern dengan Tailwind */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: 15px;
            pointer-events: auto;
        }
        
        .loading-overlay.hidden {
            display: none;
            pointer-events: none;
        }
        
        .error-message {
            padding: 20px;
            color: #ff6b6b;
            background: rgba(255,107,107,0.1);
            border-radius: 8px;
            margin: 20px;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        /* Style Kotak Pencarian */
        .search-box {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .search-box input {
            padding: 8px 12px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            color: #fff;
            border-radius: 6px;
            min-width: 300px;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #00d4ff;
            background: rgba(255,255,255,0.1);
        }
        
        .btn-sm {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-sm:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Ensure dropdowns and inputs are clickable */
        .toolbar-container {
            position: relative;
            z-index: 100;
        }
        
        .table-wrapper {
            position: relative;
        }
        
        select.input-white {
            cursor: pointer;
            position: relative;
            z-index: 10;
        }
        
        select.input-white:focus {
            outline: 2px solid #00d4ff;
            outline-offset: 2px;
        }

        /* Stock Card Clickable Columns */
        .clickable-column {
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 12px !important;
        }

        .clickable-column:hover {
            background-color: rgba(59, 130, 246, 0.08) !important;
            padding-right: 35px !important; /* Beri ruang untuk icon */
        }

        .clickable-column:active {
            background-color: rgba(59, 130, 246, 0.15) !important;
        }

        /* Icon (i) yang muncul saat hover */
        .clickable-column .info-icon {
            display: none;
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            border-radius: 50%;
            font-size: 11px;
            font-weight: bold;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
            pointer-events: auto; /* Icon bisa diklik */
        }

        .clickable-column:hover .info-icon {
            display: inline-flex;
            animation: iconFadeIn 0.2s ease;
        }

        @keyframes iconFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50%) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translateY(-50%) scale(1);
            }
        }

        .info-icon:hover {
            transform: translateY(-50%) scale(1.15);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        /* Stock Card Modal */
        .stock-card-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        .stock-card-modal.show {
            display: flex;
        }

        .stock-card-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 1000px;
            max-height: 85vh;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        .stock-card-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 16px 20px;
            border-bottom: 3px solid #60a5fa;
        }

        .stock-card-header h3 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }

        .stock-card-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .stock-card-search {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .stock-card-search input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
        }

        .stock-card-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .stock-card-body-wrapper {
            max-height: 400px;
            min-height: 350px;
            overflow-y: auto;
            display: block;
        }

        .stock-card-table thead {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
        }

        .stock-card-table thead th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #475569;
        }

        .stock-card-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .stock-card-table tbody tr:hover {
            background: #e0f2fe;
        }

        .stock-card-table tbody td {
            padding: 8px;
            border: 1px solid #e2e8f0;
        }

        .stock-card-table tbody td input[type="checkbox"] {
            cursor: pointer;
        }

        .stock-card-footer {
            border-top: 2px solid #e2e8f0;
            padding: 15px 20px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stock-card-totals {
            display: flex;
            gap: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .stock-card-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-card {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-card.btn-ok {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-card.btn-excel {
            background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
            color: white;
        }

        .btn-card.btn-close {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Price History Modal - sama seperti Stock Card */
        .price-history-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        .price-history-modal.show {
            display: flex;
        }

        .price-history-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 1200px;
            max-height: 85vh;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        .price-history-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 16px 20px;
            border-bottom: 3px solid #60a5fa;
        }

        .price-history-header h3 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }

        .price-history-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .price-history-search {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
            align-items: center;
        }

        .price-history-search select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            min-width: 150px;
        }

        .price-history-search input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
        }

        .price-history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .price-history-body-wrapper {
            max-height: 400px;
            min-height: 350px;
            overflow-y: auto;
            display: block;
        }

        .price-history-table thead {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
        }

        .price-history-table thead th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #475569;
        }

        .price-history-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .price-history-table tbody tr:hover {
            background: #e0f2fe;
        }

        .price-history-table tbody td {
            padding: 8px;
            border: 1px solid #e2e8f0;
        }

        .price-history-footer {
            border-top: 2px solid #e2e8f0;
            padding: 15px 20px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price-history-totals {
            display: flex;
            gap: 20px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="p-2 sm:p-4 min-h-screen flex flex-col lg:flex-row gap-3 sm:gap-4">
        
        @include('components.sidebar')

        <main class="flex-1 flex flex-col gap-3 sm:gap-4 overflow-hidden">
            
            <!-- Header -->
            <header class="bg-white rounded-2xl border border-gray-200 px-4 sm:px-6 py-3.5 shadow-lg flex-shrink-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Material Monitoring Stock</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Position Stock - Monitoring Stok Bahan Baku</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-sm font-semibold shadow-md">
                            {{ strtoupper(substr($user->UserLogon ?? 'AX', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <section id="view-list" class="glass-panel full-height-card" style="position: relative;">
                <!-- Error Message -->
                <div class="error-message" id="errorMessage" style="display: none;">
                    <strong>Error:</strong> <span id="errorText"></span>
                </div>
                
                <!-- Filter Info Message -->
                <div id="filterInfoMessage" style="display: none; padding: 15px; margin: 15px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%); border-left: 4px solid #3b82f6; border-radius: 8px; color: #1e40af;">
                    <strong>ℹ️ Info Filter:</strong> <span id="filterInfoText"></span>
                </div>

                <!-- Filter Toolbar with Tailwind CSS -->
                <div class="p-4 border-b" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%) !important; border-color: rgba(59, 130, 246, 0.2) !important; position: relative; z-index: 999;">
                    <div class="flex flex-wrap gap-4 items-center">
                        <!-- Date Range -->
                        <div class="flex items-center gap-2">
                            <label class="text-gray-800 font-semibold whitespace-nowrap text-sm">Position Stock → From Date</label>
                            <input 
                                type="date" 
                                id="dateFrom" 
                                value="{{ $dateFrom }}" 
                                class="px-3 py-2 bg-white text-gray-900 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer"
                                style="min-width: 150px;"
                            >
                            <label class="text-gray-800 font-semibold text-sm">to</label>
                            <input 
                                type="date" 
                                id="dateTo" 
                                value="{{ $dateTo }}" 
                                class="px-3 py-2 bg-white text-gray-900 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer"
                                style="min-width: 150px;"
                            >
                        </div>
                        
                        <!-- Department Dropdown -->
                        <div class="flex items-center gap-2">
                            <label class="text-gray-800 font-semibold text-sm">Department</label>
                            <select 
                                id="department" 
                                class="px-3 py-2 bg-white text-gray-900 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer"
                                style="min-width: 200px;"
                            >
                                <option value="ALL" style="color: #111827;">ALL DEPARTMENT</option>
                                @if(count($departments ?? []) > 0)
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->Id }}" {{ $department == $dept->Id ? 'selected' : '' }} style="color: #111827;">
                                            {{ $dept->Department }} ({{ $dept->Initial }})
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled style="color: #6b7280;">No departments found</option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Search Box with Tailwind -->
                <div class="px-4 py-3" style="background: rgba(255, 255, 255, 0.5); border-bottom: 1px solid rgba(59, 130, 246, 0.2);">
                    <div class="flex gap-3 items-center">
                        <input 
                            type="text" 
                            id="searchInput" 
                            placeholder="Search by Item Code, Name, Category..." 
                            class="flex-1 px-4 py-2 bg-white text-gray-900 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-500"
                            style="max-width: 400px;"
                        >
                        <button 
                            onclick="doSearch()" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-200 cursor-pointer"
                        >
                            Find
                        </button>
                        <button 
                            onclick="clearSearch()" 
                            class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition-colors duration-200 cursor-pointer"
                        >
                            Clear
                        </button>
                        <button 
                            onclick="exportToExcel()" 
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors duration-200 cursor-pointer flex items-center gap-2"
                        >
                            📊 To Excel
                        </button>
                    </div>
                </div>

                @if(isset($error))
                    <div style="padding: 20px; color: #ff6b6b; background: rgba(255,107,107,0.1); border-radius: 8px; margin: 20px;">
                        <strong>Error:</strong> {{ $error }}
                    </div>
                @endif

                <div class="table-wrapper" style="position: relative;">
                    <!-- Modern Loading Overlay -->
                    <div class="loading-overlay hidden" id="loadingOverlay">
                        <svg class="animate-spin h-12 w-12 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-4 text-sm text-gray-700 font-medium">Loading stock data...</p>
                    </div>
                    
                    <div class="table-responsive" style="max-height: calc(100vh - 350px); overflow-y: auto;">
                    <table class="data-table hover-table" style="font-size: 12px;">
                        <thead style="position: sticky; top: 0; background: #1a1f3a; z-index: 10;">
                            <tr>
                                <th style="width: 40px;">List</th>
                                <th style="min-width: 120px;">Item Code</th>
                                <th style="min-width: 250px;">Item Name</th>
                                <th style="width: 60px;">Unit</th>
                                <th style="min-width: 100px;">Category</th>
                                <th style="width: 100px; text-align: right;">Item Price</th>
                                <th style="width: 100px; text-align: right;">Last PO</th>
                                <th style="width: 100px; text-align: right;" id="headerEndUntil">End Until: {{ date('d-M-y', strtotime($dateFrom)) }}</th>
                                <th style="width: 100px; text-align: right;" id="headerEndFor">End For: {{ date('d-M-y', strtotime($dateTo)) }}</th>
                                <th style="width: 120px; text-align: right;">Subtotal</th>
                                <th style="width: 100px; text-align: right;">PPN (11%)</th>
                                <th style="width: 120px; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <tr>
                                <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                                    Loading data...
                                </td>
                            </tr>
                        </tbody>
                        <tfoot style="background: linear-gradient(135deg, #1e3a8a 0%, #6366f1 100%); font-weight: bold; position: sticky; bottom: 0; color: #ffffff;">
                            <tr>
                                <td colspan="9" style="text-align: right; padding: 10px; color: #ffffff; font-weight: 700;">Grand Total:</td>
                                <td style="text-align: right; color: #fbbf24; font-weight: 700;" id="footerSubtotal">0.00</td>
                                <td style="text-align: right; color: #fbbf24; font-weight: 700;" id="footerPPN">0.00</td>
                                <td style="text-align: right; color: #10b981; font-weight: 700; font-size: 1.1rem;" id="footerTotal">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                    </div>
                    
                    <div class="panel-footer">
                        <span id="entryCount">Showing 0 entries</span>
                    </div>
                </div>
            </section>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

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
                    <button onclick="confirmStockCard()" class="btn-card btn-ok">✓ OK</button>
                    <button onclick="exportStockCard()" class="btn-card btn-excel">📊 To Excel</button>
                    <button onclick="closeStockCardModal()" class="btn-card btn-close">✕ Close</button>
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
                    <button onclick="closePriceHistoryModal()" class="btn-card btn-close" style="width: 80px;">✕ Close</button>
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
        
        // Fungsi untuk muat data stok via AJAX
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
        
        // Fungsi untuk render baris tabel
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
                        <td class="clickable-column" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                            ${stock.ItemCode || ''}
                            <span class="info-icon">i</span>
                        </td>
                        <td class="clickable-column" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                            ${stock.ItemName || ''}
                            <span class="info-icon">i</span>
                        </td>
                        <td style="text-align: center;">${stock.Unit || 'PCS'}</td>
                        <td>${stock.Category || '-'}</td>
                        <td class="clickable-column" style="text-align: right;" onclick="showPriceHistory('${stock.ItemCode}', '${stock.ItemName}')">
                            ${formatNumber(stock.BasePrice)}
                            <span class="info-icon">i</span>
                        </td>
                        <td style="text-align: right;"></td>
                        <td style="text-align: right; background-color: #e3f2fd;"></td>
                        <td style="text-align: right; background-color: #e8f5e9;"></td>
                        <td style="text-align: right;">${formatNumber(stock.Subtotal)}</td>
                        <td style="text-align: right;">${formatNumber(stock.PPN)}</td>
                        <td style="text-align: right; font-weight: 600;">${formatNumber(stock.Total)}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        // Fungsi untuk update total di footer
        function updateTotals(totals) {
            document.getElementById('footerSubtotal').textContent = formatNumber(totals.subtotal);
            document.getElementById('footerPPN').textContent = formatNumber(totals.ppn);
            document.getElementById('footerTotal').textContent = formatNumber(totals.total);
        }
        
        // Fungsi untuk update header tabel dengan tanggal dinamis
        function updateHeaders(dateFrom, dateTo) {
            const formattedDateFrom = formatDate(dateFrom);
            const formattedDateTo = formatDate(dateTo);
            document.getElementById('headerEndUntil').textContent = `End Until: ${formattedDateFrom}`;
            document.getElementById('headerEndFor').textContent = `End For: ${formattedDateTo}`;
        }
        
        // Format angka dengan 2 desimal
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
        
        // Terapkan filter - muat ulang data dengan parameter baru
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
            const keyword = document.getElementById('searchInput').value.toLowerCase();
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
            document.getElementById('searchInput').value = '';
            const rows = document.querySelectorAll('#tableBody tr');
            rows.forEach(row => row.style.display = '');
            document.getElementById('entryCount').textContent = `Showing ${currentData.length} entries`;
        }

        function exportExcel() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            const searchInput = document.getElementById('searchInput').value;
            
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

        // ========================================
        // STOCK CARD FUNCTIONS
        // ========================================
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
                        <td>${item.DocNo || '-'}</td>
                        <td>${item.DocDate ? formatDateOnly(item.DocDate) : '-'}</td>
                        <td style="text-align: right;">${formatNumber(item.QtyIn)}</td>
                        <td style="text-align: right;">${formatNumber(item.QtyOut)}</td>
                        <td style="text-align: right; font-weight: 600;">${formatNumber(item.Balance)}</td>
                        <td>${item.CutOffIn || '-'}</td>
                        <td>${item.CutOffOut || '-'}</td>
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

        // ========================================
        // PRICE HISTORY FUNCTIONS
        // ========================================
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
                        <td>${item.DocNo || '-'}</td>
                        <td>${item.TRX_Date ? formatDateOnly(item.TRX_Date) : '-'}</td>
                        <td>${item.ItemCode || '-'}</td>
                        <td>${item.ItemName || '-'}</td>
                        <td style="text-align: right; font-weight: 600; color: #2563eb;">${formatNumber(item.ItemPrice)}</td>
                        <td style="text-align: right;">${formatNumber(item.QtyPO)}</td>
                        <td>${item.Uom || 'PCS'}</td>
                        <td style="text-align: right; font-weight: 600;">${formatNumber(item.SubTotalFinal)}</td>
                        <td>${item.Vendor || '-'}</td>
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
