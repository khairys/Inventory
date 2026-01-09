<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WMS Pro</title>
    
    <!-- CSS untuk mencegah tampilan tanpa style -->
    <style>
        /* Cegah tampilan tanpa style */
        body { margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { min-width: 260px; }
        [class*="bg-gradient"] { background: #f5f7fa; }
        
        /* Responsive Sidebar & Navbar */
        @media (min-width: 1024px) {
            #desktopSidebar {
                min-height: calc(100vh - 2rem);
                max-height: calc(100vh - 2rem);
            }
        }
        
        /* Responsive Tables */
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .data-table {
            min-width: 800px;
        }
        
        @media (max-width: 640px) {
            .data-table {
                font-size: 11px;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 6px !important;
            }
        }
        
        /* Dashboard Grid Responsive - Flex Based */
        .dashboard-grid {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        /* Tablet: Flex wrap dengan min-width */
        @media (min-width: 768px) {
            .dashboard-grid {
                flex-direction: row;
                flex-wrap: wrap;
            }
            
            .dashboard-grid > * {
                flex: 1 1 calc(50% - 0.5rem);
                min-width: 300px;
            }
        }
        
        /* Desktop: 3 kolom equal width */
        @media (min-width: 1280px) {
            .dashboard-grid > * {
                flex: 1 1 calc(33.333% - 0.67rem);
                min-width: 350px;
                max-width: none;
            }
        }
        
        /* Section Card Responsive */
        .dashboard-section {
            display: flex;
            flex-direction: column;
            min-height: 400px;
            max-height: 600px;
        }
        
        @media (max-width: 640px) {
            .dashboard-section {
                min-height: 350px;
            }
            
            .section-header h4 {
                font-size: 14px !important;
            }
            
            .badge-count {
                font-size: 11px !important;
            }
        }
    </style>
    
    <!-- Pra-koneksi ke CDN untuk loading lebih cepat -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <!-- Wrapper dengan padding top untuk navbar mobile -->
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4">
        
        @include('components.sidebar')

        <!-- Main content dengan padding top di mobile untuk navbar -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-4 overflow-hidden pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0">
            
            <!-- Bagian Header -->
            <header class="bg-white rounded-2xl border border-gray-200 px-4 sm:px-6 py-3.5 shadow-lg flex-shrink-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                    <div>
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800">Dashboard Overview</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $user['NamaUser'] ?? 'User' }} • {{ $user['DeptName'] ?? 'Department' }} • {{ date('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-sm font-semibold shadow-md">
                            {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Grid Layout Konten -->
            <div class="dashboard-grid">
                
                <!-- Daftar Dokumen IN yang Menunggu Approval -->
                <section class="glass-panel dashboard-section">
                    <div class="section-header">
                        <h4>Approval List Dokumen IN</h4>
                        <div class="badge-count badge-blue">
                            <span class="count">{{ count($pendingApprovals) }}</span>
                            <span class="label">Pending</span>
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Doc No</th>
                                    <th>Reference</th>
                                    <th>Type</th>
                                    <th>From Dept</th>
                                    <th>To Dept</th>
                                    <th>Operator</th>
                                    <th class="text-right">Qty Items</th>
                                    <th class="text-right">Total Value</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right">Days</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingApprovals as $doc)
                                @php
                                    $daysPending = now()->diffInDays($doc->TRX_Date);
                                    $statusClass = $doc->LastDocStatus == 1 ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : 'bg-blue-100 text-blue-800 border-blue-200';
                                    $statusText = $doc->LastDocStatus == 1 ? 'Draft' : 'Verified';
                                    $urgencyClass = $daysPending > 7 ? 'text-red-600 font-bold' : ($daysPending > 3 ? 'text-yellow-600 font-semibold' : 'text-gray-700');
                                @endphp
                                <tr class="hover:bg-blue-50 border-b border-gray-100 transition-colors">
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700">{{ date('d/m/y', strtotime($doc->TRX_Date)) }}</td>
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <span class="font-semibold text-blue-600">{{ $doc->DocNo }}</span>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden md:table-cell">{{ $doc->DocReff ?? '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $doc->DocType ?? 'FGIN' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $doc->DeptFrom ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $doc->DeptTo ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden xl:table-cell">{{ $doc->Operator ?? '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right text-gray-700 hidden xl:table-cell">{{ isset($doc->QtyItems) ? number_format($doc->QtyItems) : '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-900 hidden lg:table-cell">{{ isset($doc->TotalValue) ? 'Rp ' . number_format($doc->TotalValue, 0) : '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-center">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right {{ $urgencyClass }}">{{ $daysPending }}d</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="px-4 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="text-gray-500 font-medium">No pending approvals found</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Daftar Barang Stok Rendah -->
                <section class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden">
                    <div class="border-b border-gray-200 px-4 sm:px-6 py-3 bg-gray-50 flex items-center justify-between">
                        <h4 class="text-base font-semibold text-gray-800">Low Stock Item List</h4>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">{{ count($lowStockItems) }}</span>
                            <span class="text-xs text-gray-600 font-medium">Critical</span>
                        </div>
                    </div>
                    <div class="flex-1 overflow-auto p-4 sm:p-6">
                        <table class="w-full text-xs sm:text-sm">
                            <thead class="bg-gray-100 sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Item</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Current</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Min</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Max</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockItems as $item)
                                @php
                                    $percentage = $item->StockPercentage ?? 0;
                                    $levelClass = $percentage < 30 ? 'text-red-600 font-bold' : ($percentage < 60 ? 'text-yellow-600 font-semibold' : 'text-blue-600');
                                    $rowClass = $percentage < 30 ? 'bg-red-50' : ($percentage < 60 ? 'bg-yellow-50' : 'bg-blue-50');
                                @endphp
                                <tr class="hover:{{ $rowClass }} border-b border-gray-100 transition-colors">
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <div class="font-semibold text-gray-900 text-sm">{{ Str::limit($item->ItemName ?? 'Unknown', 35) }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ $item->ItemCode }}</div>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right font-semibold {{ $levelClass }}">{{ number_format($item->EndingStock ?? 0) }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right text-gray-700 hidden md:table-cell">{{ number_format($item->MinStock ?? 0) }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right text-gray-500 hidden lg:table-cell">{{ number_format($item->MaxStock ?? 0) }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right font-semibold {{ $levelClass }}">{{ round($percentage) }}%</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="text-gray-500 font-medium">All stock levels are safe</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Barang Paling Banyak Keluar Bulan Ini -->
                <section class="bg-white rounded-2xl border border-gray-200 shadow-lg lg:col-span-2">
                    <div class="border-b border-gray-200 px-4 sm:px-6 py-3 bg-gray-50 flex items-center justify-between">
                        <h4 class="text-base font-semibold text-gray-800">Most Outgoing Item ({{ date('F Y') }})</h4>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">{{ count($mostIssuedItems) }}</span>
                            <span class="text-xs text-gray-600 font-medium">Items</span>
                        </div>
                    </div>
                    <div class="flex-1 overflow-auto p-4 sm:p-6">
                        <table class="w-full text-xs sm:text-sm">
                            <thead class="bg-gray-100 sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 sm:px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 50px;">#</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Item</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Total Qty</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Transactions</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap" style="width: 250px;">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mostIssuedItems as $index => $item)
                                @php
                                    $maxQty = $mostIssuedItems->first()->TotalQty ?? 1;
                                    $percentage = round(($item->TotalQty / $maxQty) * 100);
                                    $rankBadgeClass = $index == 0 ? 'bg-yellow-400 text-yellow-900' : ($index == 1 ? 'bg-gray-300 text-gray-900' : ($index == 2 ? 'bg-orange-400 text-orange-900' : 'bg-blue-100 text-blue-800'));
                                @endphp
                                <tr class="hover:bg-blue-50 border-b border-gray-100 transition-colors">
                                    <td class="px-2 sm:px-3 py-2.5 text-center">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full font-bold text-xs {{ $rankBadgeClass }}">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <div class="font-semibold text-gray-900 text-sm">{{ Str::limit($item->ItemName ?? 'Unknown', 50) }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ $item->ItemCode }}</div>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right font-semibold text-blue-600">{{ number_format($item->TotalQty ?? 0) }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-right text-gray-700 hidden md:table-cell">{{ $item->TransactionCount ?? 0 }}×</td>
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1 bg-gray-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-full rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-700 min-w-[3rem] text-right">{{ $percentage }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                            <p class="text-gray-500 font-medium">No outgoing items this month</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            <!-- Bagian Footer -->
            <footer class="bg-white rounded-2xl border border-gray-200 shadow-lg px-4 sm:px-6 py-3 text-center flex-shrink-0">
                <p class="text-sm text-gray-600">&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

</body>
</html>
