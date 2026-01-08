<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f1f1; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #555; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="p-4 h-screen flex gap-4">
        
        <!-- Floating Sidebar -->
        <nav class="w-56 bg-gradient-to-b from-gray-900 to-gray-800 text-white flex flex-col shadow-2xl rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-gray-700">
                <h2 class="text-xl font-bold tracking-tight">WMS<span class="text-blue-400">Pro</span></h2>
            </div>
            <ul class="flex-1 py-4">
                <li><a href="{{ route('dashboard') }}" class="block px-4 py-2.5 bg-blue-600 font-medium border-l-4 border-blue-400">Dashboard</a></li>
                <li><a href="{{ route('material-received') }}" class="block px-4 py-2.5 hover:bg-gray-800 border-l-4 border-transparent hover:border-gray-600 transition-all">Material Received</a></li>
                <li><a href="{{ route('material-issued') }}" class="block px-4 py-2.5 hover:bg-gray-800 border-l-4 border-transparent hover:border-gray-600 transition-all">Material Issued</a></li>
                <li><a href="{{ route('material-stock') }}" class="block px-4 py-2.5 hover:bg-gray-800 border-l-4 border-transparent hover:border-gray-600 transition-all">Material Stock</a></li>
            </ul>
            <div class="p-4 border-t border-gray-700">
                <a href="{{ route('logout') }}" class="block px-4 py-2 bg-red-600 hover:bg-red-700 rounded text-center text-sm transition-colors">Logout</a>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col gap-4 overflow-hidden">
            
            <!-- Floating Header Box -->
            <header class="bg-white rounded-2xl border border-gray-200 px-6 py-3.5 shadow-lg flex-shrink-0">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Dashboard Overview</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $user['NamaUser'] ?? 'User' }} • {{ $user['DeptName'] ?? 'Department' }} • {{ date('d M Y, H:i') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 text-white rounded-lg flex items-center justify-center font-bold text-sm shadow-md">
                        {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
                    </div>
                </div>
            </header>

            <!-- Content Grid Layout -->
            <div class="flex-1 flex flex-col gap-4 overflow-hidden">
                
                <!-- TOP ROW: Approval List + Low Stock -->
                <div class="grid grid-cols-2 gap-4" style="height: 50%;">
                    
                    <!-- Approval List Dokumen IN -->
                    <section class="bg-white rounded-2xl border border-gray-200 shadow-lg flex flex-col overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center bg-gray-50 flex-shrink-0">
                            <h4 class="font-semibold text-gray-800 text-sm">Approval List Dokumen IN</h4>
                            <div class="px-3 py-1 bg-blue-100 border border-blue-300 rounded-lg">
                                <span class="text-blue-700 font-bold text-xs">{{ count($pendingApprovals) }}</span>
                                <span class="text-blue-600 text-xs ml-1">Pending</span>
                            </div>
                        </div>
                    <div class="overflow-auto scrollbar-thin flex-1">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50 sticky top-0 border-b border-gray-200">
                                <tr>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Reference</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Type</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">From Dept</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">To Dept</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Operator</th>
                                    <th class="px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Qty Items</th>
                                    <th class="px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Total Value</th>
                                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                                    <th class="px-3 py-2.5 text-right font-semibold text-gray-700 whitespace-nowrap">Days</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($pendingApprovals as $doc)
                                @php
                                    $daysPending = now()->diffInDays($doc->TRX_Date);
                                    $statusClass = $doc->LastDocStatus == 1 ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : 'bg-orange-50 text-orange-700 border-orange-200';
                                    $statusText = $doc->LastDocStatus == 1 ? 'Draft' : 'Verified';
                                    $urgencyClass = $daysPending > 7 ? 'text-red-600 font-semibold' : ($daysPending > 3 ? 'text-orange-600' : 'text-gray-600');
                                @endphp
                                <tr class="hover:bg-blue-50 transition-colors">
                                    <td class="px-3 py-2.5 whitespace-nowrap text-gray-600">{{ date('d/m/y', strtotime($doc->TRX_Date)) }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap font-medium text-blue-600">{{ $doc->DocNo }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-gray-600">{{ $doc->DocReff ?? '-' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-gray-600">{{ $doc->DocType ?? 'FGIN' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-gray-700">{{ $doc->DeptFrom ?? 'N/A' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-gray-700">{{ $doc->DeptTo ?? 'N/A' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-gray-600">{{ $doc->Operator ?? '-' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-right text-gray-700">{{ isset($doc->QtyItems) ? number_format($doc->QtyItems) : '-' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-right font-medium text-gray-800">{{ isset($doc->TotalValue) ? 'Rp ' . number_format($doc->TotalValue, 0) : '-' }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-center">
                                        <span class="px-2 py-1 {{ $statusClass }} text-xs rounded border font-medium">{{ $statusText }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 whitespace-nowrap text-right {{ $urgencyClass }}">{{ $daysPending }}d</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="px-3 py-12 text-center text-gray-400">
                                        <div class="text-4xl mb-2 opacity-20">✓</div>
                                        <div class="text-sm">No pending approvals</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </section>

                    <!-- Low Stock Item List -->
                    <section class="bg-white rounded-2xl border border-gray-200 shadow-lg flex flex-col overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center bg-gray-50 flex-shrink-0">
                            <h4 class="font-semibold text-gray-800 text-sm">Low Stock Item List</h4>
                            <div class="px-3 py-1 bg-red-100 border border-red-300 rounded-lg">
                                <span class="text-red-700 font-bold text-xs">{{ count($lowStockItems) }}</span>
                                <span class="text-red-600 text-xs ml-1">critical</span>
                            </div>
                        </div>
                        <div class="overflow-auto scrollbar-thin flex-1">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 sticky top-0 border-b border-gray-200">
                                    <tr>
                                        <th class="px-3 py-2.5 text-left font-semibold text-gray-700">Item</th>
                                        <th class="px-3 py-2.5 text-right font-semibold text-gray-700">Current</th>
                                        <th class="px-3 py-2.5 text-right font-semibold text-gray-700">Min</th>
                                        <th class="px-3 py-2.5 text-right font-semibold text-gray-700">Max</th>
                                        <th class="px-3 py-2.5 text-right font-semibold text-gray-700">Level</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($lowStockItems as $item)
                                    @php
                                        $percentage = $item->StockPercentage ?? 0;
                                        $levelClass = $percentage < 30 ? 'text-red-600 font-bold' : ($percentage < 60 ? 'text-orange-600 font-semibold' : 'text-yellow-600');
                                        $bgClass = $percentage < 30 ? 'bg-red-50' : ($percentage < 60 ? 'bg-orange-50' : 'bg-yellow-50');
                                    @endphp
                                    <tr class="hover:bg-blue-50 {{ $bgClass }} transition-colors">
                                        <td class="px-3 py-2.5">
                                            <div class="font-medium text-gray-800">{{ Str::limit($item->ItemName ?? 'Unknown', 28) }}</div>
                                            <div class="text-gray-500 text-xs mt-0.5">{{ $item->ItemCode }}</div>
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-medium {{ $levelClass }}">{{ number_format($item->EndingStock ?? 0) }}</td>
                                        <td class="px-3 py-2.5 text-right text-gray-600">{{ number_format($item->MinStock ?? 0) }}</td>
                                        <td class="px-3 py-2.5 text-right text-gray-400">{{ number_format($item->MaxStock ?? 0) }}</td>
                                        <td class="px-3 py-2.5 text-right {{ $levelClass }}">{{ round($percentage) }}%</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-12 text-center text-gray-400">
                                            <div class="text-4xl mb-2 opacity-20">✓</div>
                                            <div class="text-sm">All stock levels are safe</div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>

                </div>

                <!-- BOTTOM ROW: Most Outgoing Item (Full Width) -->
                <section class="bg-white rounded-2xl border border-gray-200 shadow-lg flex flex-col overflow-hidden flex-1">
                    <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center bg-gray-50 flex-shrink-0">
                        <h4 class="font-semibold text-gray-800 text-sm">Most Outgoing Item ({{ date('F Y') }})</h4>
                        <div class="px-3 py-1 bg-green-100 border border-green-300 rounded-lg">
                            <span class="text-green-700 font-bold text-xs">{{ count($mostIssuedItems) }}</span>
                            <span class="text-green-600 text-xs ml-1">items</span>
                        </div>
                    </div>
                    <div class="overflow-auto scrollbar-thin flex-1">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50 sticky top-0 border-b border-gray-200">
                                <tr>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700">#</th>
                                    <th class="px-3 py-2.5 text-left font-semibold text-gray-700">Item</th>
                                    <th class="px-3 py-2.5 text-right font-semibold text-gray-700">Qty Out</th>
                                    <th class="px-3 py-2.5 text-right font-semibold text-gray-700">Trx</th>
                                    <th class="px-3 py-2.5 text-right font-semibold text-gray-700" style="width: 200px;">Persentase</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($mostIssuedItems as $index => $item)
                                @php
                                    $maxQty = $mostIssuedItems->first()->TotalQty ?? 1;
                                    $percentage = round(($item->TotalQty / $maxQty) * 100);
                                    $rankClass = $index == 0 ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : ($index == 1 ? 'bg-gray-200 text-gray-700 border-gray-300' : ($index == 2 ? 'bg-orange-100 text-orange-800 border-orange-300' : 'bg-gray-100 text-gray-600 border-gray-200'));
                                @endphp
                                <tr class="hover:bg-blue-50 transition-colors">
                                    <td class="px-3 py-2.5">
                                        <span class="inline-flex items-center justify-center w-7 h-7 {{ $rankClass }} rounded border text-xs font-bold">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <div class="font-medium text-gray-800">{{ Str::limit($item->ItemName ?? 'Unknown', 40) }}</div>
                                        <div class="text-gray-500 text-xs mt-0.5">{{ $item->ItemCode }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-bold text-blue-600">{{ number_format($item->TotalQty ?? 0) }}</td>
                                    <td class="px-3 py-2.5 text-right text-gray-600">{{ $item->TransactionCount ?? 0 }}×</td>
                                    <td class="px-3 py-2.5">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-200 rounded-full h-4 overflow-hidden">
                                                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-full rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-700 w-10 text-right">{{ $percentage }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-12 text-center text-gray-400">
                                        <div class="text-4xl mb-2 opacity-20">📊</div>
                                        <div class="text-sm">No outgoing data for this month</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            <!-- Floating Footer Box -->
            <footer class="bg-white rounded-2xl border border-gray-200 px-6 py-2.5 text-center shadow-lg flex-shrink-0">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Inventory System • On-Site V.1.0 • Loaded in {{ round((microtime(true) - LARAVEL_START) * 1000) }}ms</p>
            </footer>


        </main>
    </div>

</body>
</html>
