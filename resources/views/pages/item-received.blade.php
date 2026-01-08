<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Received - WMS Pro</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Critical CSS to prevent FOUC -->
    <style>
        /* Prevent flash of unstyled content */
        body { margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { min-width: 260px; }
        [class*="bg-gradient"] { background: #f5f7fa; }
    </style>
    
    <!-- Preconnect to CDN for faster loading -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS - blocking for instant styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Local CSS -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="p-2 sm:p-4 min-h-screen flex flex-col lg:flex-row gap-3 sm:gap-4">
        
        @include('components.sidebar')

        <main class="flex-1 flex flex-col gap-3 sm:gap-4 overflow-hidden">
            
            <!-- Header -->
            <header class="bg-white rounded-2xl border border-gray-200 px-4 sm:px-6 py-3.5 shadow-lg flex-shrink-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Material Received</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Raw Material Receiving Documents</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-sm font-semibold shadow-md">
                            {{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col gap-3 sm:gap-4">
                
                <!-- Filter & Search Section -->
                <section class="bg-white rounded-2xl border border-gray-200 shadow-lg">
                    <div class="border-b border-gray-200 px-4 sm:px-6 py-3 bg-gray-50">
                        <h4 class="text-base font-semibold text-gray-800">Filter & Search</h4>
                    </div>
                    <div class="p-4 sm:p-6">
                        <form method="GET" action="{{ route('material-received') }}" class="flex flex-col gap-4">
                            <div class="flex flex-col lg:flex-row gap-3">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Doc No / Ref</label>
                                    <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                                    <input type="date" name="date_from" value="{{ $dateFrom }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                                    <input type="date" name="date_to" value="{{ $dateTo }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors shadow-md hover:shadow-lg flex items-center gap-2">
                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                    </svg>
                                    Find
                                </button>
                                <a href="{{ route('material-received.export', ['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                                   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition-colors shadow-md hover:shadow-lg flex items-center gap-2">
                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                    </svg>
                                    To Excel
                                </a>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Data Table Section -->
                <section class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden">
                    <div class="border-b border-gray-200 px-4 sm:px-6 py-3 bg-gray-50 flex items-center justify-between">
                        <h4 class="text-base font-semibold text-gray-800">Item Received List</h4>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">{{ count($receivedItems) }} Records</span>
                    </div>
                    <div class="flex-1 overflow-auto p-4 sm:p-6">
                        <table class="w-full text-xs sm:text-sm">
                            <thead class="bg-gray-100 sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Doc Series</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Doc References</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Created By</th>
                                    <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receivedItems as $item)
                                <tr class="hover:bg-blue-50 border-b border-gray-100 cursor-pointer transition-colors" data-trx-uid="{{ $item->TRX_UID }}">
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <button class="w-6 h-6 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors" onclick="toggleDetails('{{ $item->TRX_UID }}')">
                                            ▶
                                        </button>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700">{{ date('d/m/Y', strtotime($item->TRX_Date)) }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden md:table-cell">{{ $item->DocSeriesName ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5">
                                        <span class="font-semibold text-blue-600">{{ $item->DocNo }}</span>
                                    </td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $item->RefNumber }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $item->DeptFrom ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden lg:table-cell">{{ $item->DeptTo ?? 'OFFICE' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5 text-gray-700 hidden xl:table-cell">{{ $item->Operator ?? 'N/A' }}</td>
                                    <td class="px-2 sm:px-3 py-2.5">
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
                                        <div class="detail-container bg-gray-50 p-4 border-t border-gray-200">
                                            <div class="loading-spinner flex flex-col items-center justify-center py-8">
                                                <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <p class="mt-3 text-sm text-gray-600 font-medium">Loading details...</p>
                                            </div>
                                        </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 40px;">
                                        No data found for the selected date range
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

    <style>
        .filter-form .form-row {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        .filter-form .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .filter-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #555;
        }
        .filter-form .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .filter-form .form-control:focus {
            outline: none;
            border-color: #667eea;
        }
        .filter-form .btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 9px 24px;
            height: 40px;
        }

        /* Expand Button Styles */
        .expand-btn {
            transition: transform 0.2s ease;
        }
        .expand-btn.expanded {
            transform: rotate(90deg);
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .detail-table th {
            background-color: #e9ecef;
            padding: 8px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .detail-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #dee2e6;
            font-size: 13px;
        }
        
        .btn-success {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 9px 24px;
            height: 40px;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(17, 153, 142, 0.3);
        }
    </style>

    <script>
        const loadedDetails = new Set();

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
                const response = await fetch(`/material-received/details/${trxUid}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) throw new Error('Failed to load details');
                
                const data = await response.json();
                
                if (data.details && data.details.length > 0) {
                    let html = '<h5 class="text-base font-semibold text-gray-800 mb-4">Detail Items:</h5>';
                    html += '<div class="overflow-x-auto">';
                    html += '<table class="w-full text-xs sm:text-sm">';
                    html += '<thead class="bg-gray-200">';
                    html += '<tr>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">TRX Date</th>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">Item Code</th>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">Item Name</th>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">Brand</th>';
                    html += '<th class="px-3 py-2 text-right font-semibold text-gray-700">Qty Total</th>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">Unit</th>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">Remark</th>';
                    html += '<th class="px-3 py-2 text-left font-semibold text-gray-700">Ref No</th>';
                    html += '</tr></thead><tbody>';
                    
                    data.details.forEach((item, index) => {
                        const rowClass = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                        html += `<tr class="${rowClass} border-b border-gray-200">`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.TRX_Date ? new Date(item.TRX_Date).toLocaleDateString('en-GB') : ''}</td>`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.ItemCode || ''}</td>`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.ItemName || ''}</td>`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.Brand || '--'}</td>`;
                        html += `<td class="px-3 py-2.5 text-right font-semibold text-gray-900">${item.QtyTotal || 0}</td>`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.UnitContent || ''}</td>`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.LineRemark || ''}</td>`;
                        html += `<td class="px-3 py-2.5 text-gray-700">${item.RefNo || ''}</td>`;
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
    </script>

</body>
</html>
