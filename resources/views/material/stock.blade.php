<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Monitoring Stock - WMS Pro</title>
    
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
        /* ========================================
           RESPONSIVE DESIGN SYSTEM
           ======================================== */
        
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
        
        /* Navbar Spacing - Progressive */
        @media (max-width: 1023px) {
            body {
                padding-top: 0;
            }
        }
        
        /* Tablet horizontal navbar - all items visible */
        @media (min-width: 768px) and (max-width: 1023px) {
            /* Navbar items already visible, no dropdown needed */
        }
        
        /* Mobile collapsed menu */
        @media (max-width: 767px) {
            /* Hamburger menu active */
        }
        
        /* Mobile First Breakpoints */
        @media (max-width: 639px) {
            .responsive-hide-mobile { display: none !important; }
        }
        
        @media (min-width: 640px) and (max-width: 1023px) {
            .responsive-hide-tablet { display: none !important; }
        }
        
        @media (min-width: 1024px) {
            .responsive-hide-desktop { display: none !important; }
        }
        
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
        
        /* ========================================
           RESPONSIVE TABLE WRAPPER
           ======================================== */
        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Sticky first column on mobile */
        @media (max-width: 768px) {
            .main-table thead th:first-child,
            .main-table tbody td:first-child {
                position: sticky;
                left: 0;
                z-index: 10;
                background: white;
                box-shadow: 2px 0 5px rgba(0,0,0,0.05);
            }
            
            .main-table thead th:first-child {
                z-index: 11;
            }
        }
        
        /* Table minimum width untuk horizontal scroll */
        .main-table {
            min-width: 1200px;
        }
        
        @media (max-width: 640px) {
            .main-table {
                font-size: 11px;
            }
            
            .main-table th,
            .main-table td {
                padding: 8px 6px !important;
            }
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
            margin: 20px auto;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }
        
        /* Responsive Modal Adjustments */
        @media (max-width: 768px) {
            .stock-card-content,
            .price-history-content {
                width: 95%;
                max-width: 100%;
                margin: 10px auto;
                max-height: 95vh;
                border-radius: 12px;
            }
            
            .stock-card-header,
            .price-history-header {
                padding: 15px !important;
            }
            
            .stock-card-header h2,
            .stock-card-header h3,
            .price-history-header h2 {
                font-size: 14px !important;
            }
            
            .stock-card-filters,
            .price-history-filters {
                flex-direction: column !important;
                gap: 10px !important;
            }
            
            .stock-card-filters > div,
            .price-history-filters > div {
                width: 100% !important;
            }
            
            .stock-card-filters input,
            .stock-card-filters select,
            .price-history-filters input,
            .price-history-filters select {
                width: 100% !important;
                min-width: auto !important;
            }
            
            .btn-card {
                padding: 8px 12px !important;
                font-size: 12px !important;
            }
        }
        
        @media (max-width: 640px) {
            .stock-card-content,
            .price-history-content {
                width: 100%;
                height: 100%;
                max-height: 100vh;
                margin: 0;
                border-radius: 0;
            }
            
            .stock-card-table,
            .price-history-table {
                font-size: 10px;
            }
            
            .stock-card-table th,
            .stock-card-table td,
            .price-history-table th,
            .price-history-table td {
                padding: 6px 4px !important;
            }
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
        
        /* ========================================
           SCROLLBAR STYLING FOR MOBILE
           ======================================== */
        .table-wrapper::-webkit-scrollbar,
        .stock-card-body-wrapper::-webkit-scrollbar,
        .price-history-body-wrapper::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        .table-wrapper::-webkit-scrollbar-track,
        .stock-card-body-wrapper::-webkit-scrollbar-track,
        .price-history-body-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        .table-wrapper::-webkit-scrollbar-thumb,
        .stock-card-body-wrapper::-webkit-scrollbar-thumb,
        .price-history-body-wrapper::-webkit-scrollbar-thumb,
        .table-wrapper-scroll::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        
        .table-wrapper::-webkit-scrollbar-thumb:hover,
        .stock-card-body-wrapper::-webkit-scrollbar-thumb:hover,
        .price-history-body-wrapper::-webkit-scrollbar-thumb:hover,
        .table-wrapper-scroll::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        
        /* Table Wrapper Scroll - Custom Scrollbar */
        .table-wrapper-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        .table-wrapper-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        /* Content Section Scrollable - For Table Container */
        @media (min-width: 1024px) {
            .content-section-scrollable {
                display: flex;
                flex-direction: column;
                overflow: hidden;
                min-height: 0;
            }
            
            .table-wrapper-scroll {
                flex: 1;
                overflow-y: auto;
                overflow-x: auto;
                min-height: 0;
            }
        }
        
        /* Mobile Horizontal Scroll Indicator */
        @media (max-width: 768px) {
            .table-wrapper::after {
                content: '← Swipe to see more →';
                position: absolute;
                bottom: 10px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(59, 130, 246, 0.9);
                color: white;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 600;
                pointer-events: none;
                opacity: 0;
                animation: swipeHint 3s ease-in-out 1s;
                z-index: 20;
            }
        }
        
        @keyframes swipeHint {
            0%, 100% { opacity: 0; }
            10%, 90% { opacity: 1; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <!-- Wrapper dengan padding top untuk navbar mobile -->
    <div class="lg:p-4 p-0 h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 overflow-hidden">
        
        @include('components.sidebar')

        <!-- Main content dengan padding top di mobile untuk navbar -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-4 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto lg:overflow-hidden">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1.5">
                    <div>
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800">Material Monitoring Stock</h3>
                        <p class="text-xs text-gray-500">Position Stock - Monitoring Stok Bahan Baku</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs font-semibold shadow-md">
                            {{ strtoupper(substr($user->UserLogon ?? 'AX', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col gap-2 flex-1 overflow-hidden" style="min-height: 0;">

            <!-- Filter & Search Card -->
            <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-shrink-0">
                <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Filter & Search</h4>
                </div>
                <div class="p-2.5 sm:p-3">
                    <div class="flex flex-col gap-2">
                        <!-- Baris 1: Date Range & Department -->
                        <div class="flex flex-col lg:flex-row gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                                <input 
                                    type="date" 
                                    id="dateFrom" 
                                    value="{{ $dateFrom }}" 
                                    class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                                <input 
                                    type="date" 
                                    id="dateTo" 
                                    value="{{ $dateTo }}" 
                                    class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                                <select 
                                    id="department" 
                                    class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                >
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
                        
                        <!-- Baris 2: Search & Buttons -->
                        <div class="flex flex-col lg:flex-row gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Search Item</label>
                                <input 
                                    type="text" 
                                    id="searchInput" 
                                    placeholder="Search by Item Code, Name, Category..." 
                                    class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                        </div>
                        
                        <!-- Baris 3: Action Buttons -->
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <button onclick="doSearch()" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                </svg>
                                Find
                            </button>
                            
                            <button onclick="clearSearch()" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Clear
                            </button>
                            
                            <div class="border-l border-gray-300 h-6"></div>
                            
                            <button onclick="exportToExcel()" class="px-2 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors shadow-sm flex items-center gap-1">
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
