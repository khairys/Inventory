{{-- Halaman Dashboard - Menampilkan ringkasan modul dan aktivitas user --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    
    <!-- Optimalisasi -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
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
    



    
    <!-- CSS  -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <!-- Wrapper navbar mobile -->
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <!-- Main content -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto lg:overflow-hidden lg:min-h-0">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md shrink-0">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 page-title">
                            Dashboard
                        </h2>
                        <p class="text-sm text-gray-500">Ringkasan Aktivitas dan Status Sistem • {{ date('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="text-sm font-semibold text-gray-800">{{ $user['NamaUser'] ?? 'User' }}</span>
                        </div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs sm:text-sm font-semibold shadow-md">
                            {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="dashboard-grid flex-1 lg:overflow-hidden" style="min-height: 0;">
                
                <!-- Daftar Dokumen Pending Approval -->
                <section class="glass-panel dashboard-section">
                    <div class="section-header">
                        <h4>Pending Document Approvals</h4>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">{{ count($pendingApprovals) }} Pending</span>
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Doc No</th>
                                    <th>Doc Series</th>
                                    <th>Doc Reference</th>
                                    <th>From Dept</th>
                                    <th>To Dept</th>
                                    <th>Created By</th>
                                    <th>Created Date</th>
                                    <th>Payment Due</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingApprovals as $doc)
                                @php
                                    $statusText = $doc->DataStatus ?? 'Unknown';
                                    
                                    // Map status berdasarkan LastDocStatus (sama seperti Material Received)
                                    // 1 = Open Data (hijau), 3 = Dept Verified (biru)
                                    if ($doc->LastDocStatus == 1) {
                                        $statusClass = 'bg-green-100 text-green-800 border-green-200';
                                    } elseif ($doc->LastDocStatus == 3) {
                                        $statusClass = 'bg-blue-100 text-blue-800 border-blue-200';
                                    } else {
                                        // Fallback untuk status lain
                                        $statusClass = 'bg-gray-100 text-gray-800 border-gray-200';
                                    }
                                    
                                    // Payment Due: hide jika NULL atau invalid date (1900-01-01)
                                    $paymentDue = '-';
                                    if (isset($doc->PaymentDue)) {
                                        $paymentDate = strtotime($doc->PaymentDue);
                                        $year = date('Y', $paymentDate);
                                        // Hide jika tahun 1900 (default invalid) atau sebelum 2000
                                        if ($year >= 2000) {
                                            $paymentDue = date('d M Y', $paymentDate);
                                        }
                                    }
                                @endphp
                                <tr class="hover:bg-blue-50 border-b border-gray-100 transition-colors">
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <span class="font-semibold text-blue-600">{{ $doc->DocNo }}</span>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 text-xs hidden md:table-cell">{{ $doc->DocSeriesName ?? '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden md:table-cell">{{ $doc->RefNumber ?? '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $doc->DeptFrom ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $doc->DeptTo ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden xl:table-cell">{{ $doc->CreatedBy ?? '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 text-xs hidden xl:table-cell">{{ isset($doc->CreatedDate) ? date('d M Y H:i', strtotime($doc->CreatedDate)) : '-' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden xl:table-cell">{{ $paymentDue }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-center">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr class="border-0">
                                    <td colspan="9" class="px-4 py-12 text-center border-0">
                                        <div class="flex flex-col items-center justify-center gap-3 min-h-[200px]">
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

                <!-- Stok Rendah -->
                <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 flex flex-col overflow-hidden">
                    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-800">Critical & Low Stock Items</h4>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">{{ count($lowStockItems) }} Critical</span>
                        </div>
                    </div>
                    <div class="flex-1 overflow-auto">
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

                <!-- Item Keluar Terbanyak -->
                <section class="bg-white rounded-xl border border-gray-200 shadow-md lg:col-span-2 flex flex-col overflow-hidden">
                    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-800">Outgoing Items - {{ date('F Y') }}</h4>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">{{ count($mostIssuedItems) }} Items</span>
                        </div>
                    </div>
                    <div class="flex-1 overflow-auto">
                        <table class="w-full text-xs sm:text-sm">
                            <thead class="bg-gray-100 sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 sm:px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 50px;">No</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Item</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Total Qty</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Transactions</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 250px;">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mostIssuedItems as $index => $item)
                                @php
                                    // Calculate percentage based on item's actual percentage from controller
                                    $percentage = $item->Percentage ?? 0;
                                    $rankBadgeClass = $index == 0 ? 'bg-yellow-400 text-yellow-900' : ($index == 1 ? 'bg-gray-300 text-gray-900' : ($index == 2 ? 'bg-orange-400 text-orange-900' : 'bg-blue-100 text-blue-800'));
                                    
                                    // Color gradient based on percentage
                                    if ($percentage >= 30) {
                                        $barColorClass = 'from-green-500 to-green-600';
                                    } elseif ($percentage >= 20) {
                                        $barColorClass = 'from-blue-500 to-blue-600';
                                    } elseif ($percentage >= 10) {
                                        $barColorClass = 'from-yellow-500 to-yellow-600';
                                    } else {
                                        $barColorClass = 'from-gray-400 to-gray-500';
                                    }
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
                                            <div class="flex-1 bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                                <div class="bg-gradient-to-r {{ $barColorClass }} h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-700 min-w-12 text-right">{{ number_format($percentage, 1) }}%</span>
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
            @include('components.footer')

        </main>
    </div>

</body>
</html>

