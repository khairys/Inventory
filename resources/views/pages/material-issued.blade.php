<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Issued - WMS Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f1f1; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #555; }
        
        /* Item Table Buttons */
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
        
        /* Table Input */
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
        
        /* Note Item */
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
        
        /* Modal Overlay for body */
        body.modal-open {
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">
    <div class="p-2 sm:p-4 min-h-screen flex flex-col lg:flex-row gap-3 sm:gap-4">
        
        <!-- Floating Sidebar -->
        <nav class="w-full lg:w-56 bg-gradient-to-b from-gray-900 to-gray-800 text-white flex flex-col shadow-2xl rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-gray-700">
                <h2 class="text-xl font-bold tracking-tight">WMS<span class="text-blue-400">Pro</span></h2>
            </div>
            <ul class="flex-1 py-2 sm:py-4">
                <li><a href="{{ route('dashboard') }}" class="block px-4 py-2.5 hover:bg-gray-800 border-l-4 border-transparent hover:border-gray-600 transition-all">Dashboard</a></li>
                <li><a href="{{ route('material-received') }}" class="block px-4 py-2.5 hover:bg-gray-800 border-l-4 border-transparent hover:border-gray-600 transition-all">Material Received</a></li>
                <li><a href="{{ route('material-issued') }}" class="block px-4 py-2.5 bg-blue-600 font-medium border-l-4 border-blue-400">Material Issued</a></li>
                <li><a href="{{ route('material-stock') }}" class="block px-4 py-2.5 hover:bg-gray-800 border-l-4 border-transparent hover:border-gray-600 transition-all">Material Stock</a></li>
            </ul>
            <div class="p-4 border-t border-gray-700">
                <a href="{{ route('logout') }}" class="block px-4 py-2 bg-red-600 hover:bg-red-700 rounded text-center text-sm transition-colors">Logout</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col gap-3 sm:gap-4 overflow-hidden"
        <main class="flex-1 flex flex-col gap-3 sm:gap-4 overflow-hidden">
            
            <!-- Header -->
            <header class="bg-white rounded-2xl border border-gray-200 px-4 sm:px-6 py-3.5 shadow-lg flex-shrink-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Material Issued</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Pengeluaran Bahan Baku (RMOUT)</p>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 text-white rounded-lg flex items-center justify-center font-bold text-sm shadow-md">
                        {{ strtoupper(substr($user->UserLogon ?? 'AX', 0, 2)) }}
                    </div>
                </div>
            </header>

            <!-- Main Table Section -->
            <section id="view-list" class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden">
                <!-- Toolbar - Single Row -->
                <div class="border-b border-gray-200 p-3 sm:p-4 bg-gray-50 flex-shrink-0">
                    <div class="flex flex-col xl:flex-row gap-3">
                        <!-- Action Buttons - Left Side -->
                        <div class="flex flex-wrap gap-2">
                            <button class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-xs sm:text-sm font-medium text-gray-700 transition-colors flex items-center gap-1 whitespace-nowrap" onclick="location.reload()">
                                <span>↻</span> Refresh
                            </button>
                            <button class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-xs sm:text-sm font-medium transition-colors flex items-center gap-1 whitespace-nowrap" onclick="openDetail()">
                                <span>+</span> New
                            </button>
                            <button class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs sm:text-sm font-medium text-gray-400 cursor-not-allowed flex items-center gap-1 whitespace-nowrap" disabled>
                                <span>✎</span> Edit
                            </button>
                            <button class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs sm:text-sm font-medium text-gray-400 cursor-not-allowed flex items-center gap-1 whitespace-nowrap" disabled>
                                <span>💾</span> Save
                            </button>
                            <button class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs sm:text-sm font-medium text-gray-400 cursor-not-allowed flex items-center gap-1 whitespace-nowrap" disabled>
                                <span>✕</span> Cancel
                            </button>
                            <a href="{{ route('material-issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-xs sm:text-sm font-medium transition-colors flex items-center gap-1 whitespace-nowrap">
                                <span>📊</span> To Excel
                            </a>
                        </div>

                        <!-- Filters - Right Side -->
                        <div class="flex flex-wrap gap-2 xl:ml-auto">
                            <input type="text" id="searchInput" placeholder="Search Doc No..." value="{{ $search ?? '' }}" class="w-full sm:w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors whitespace-nowrap" onclick="doSearch()">Find</button>
                            <input type="text" id="yearSelector" value="2026" readonly class="w-16 px-2 py-2 border border-gray-300 rounded-lg text-sm text-center font-bold bg-white">
                            <input type="date" id="dateFrom" value="{{ $dateFrom }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <input type="date" id="dateTo" value="{{ $dateTo }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors whitespace-nowrap" onclick="filterByDate()">Filter</button>
                        </div>
                    </div>
                </div>

                @if(isset($error))
                    <div class="mx-4 my-3 px-4 py-3 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-700"><strong>Error:</strong> {{ $error }}</p>
                    </div>
                @endif

                <!-- Table Container -->
                <div class="flex-1 overflow-auto scrollbar-thin">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-gray-100 sticky top-0 border-b border-gray-200">
                            <tr>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">*</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Document Series</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Reff No</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Vehicle No</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Driver</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Ship To</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Plant Location</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Remark</th>
                                <th class="px-2 sm:px-3 py-2.5 text-left font-semibold text-gray-700 whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($documents as $doc)
                            <tr class="hover:bg-blue-50 transition-colors" data-docno="{{ $doc->DocNo }}" data-trxuid="{{ $doc->TRX_UID }}">
                                <td class="px-2 sm:px-3 py-2.5"><input type="checkbox" onclick="event.stopPropagation()" class="rounded border-gray-300"></td>
                                <td class="px-2 sm:px-3 py-2.5">
                                    <button class="text-blue-600 hover:text-blue-800 font-bold transition-colors" onclick="toggleDetail(event, '{{ $doc->TRX_UID }}')" title="Show/Hide Details">
                                        <span class="icon-expand">▶</span>
                                    </button>
                                </td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600" onclick="openDetail('{{ $doc->DocNo }}')">{{ date('d/m/Y', strtotime($doc->TRX_Date)) }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DocSeriesName }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap font-medium text-blue-600 cursor-pointer" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DocNo }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden md:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->ReffNo ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-700 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DeptFrom ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-700 hidden lg:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DeptTo ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->VehicleNo ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->DriverName ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->ShipTo ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->Location ?? 'SKI' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap text-gray-600 hidden xl:table-cell" onclick="openDetail('{{ $doc->DocNo }}')">{{ $doc->Remarks ?? '' }}</td>
                                <td class="px-2 sm:px-3 py-2.5 whitespace-nowrap" onclick="openDetail('{{ $doc->DocNo }}')">
                                    @if($doc->DataStatus == 'Open Data')
                                        <span class="inline-block px-2 py-1 bg-green-100 text-green-700 border border-green-300 rounded text-xs font-semibold whitespace-nowrap">{{ $doc->DataStatus }}</span>
                                    @elseif($doc->DataStatus == 'Draft')
                                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded text-xs font-semibold whitespace-nowrap">{{ $doc->DataStatus }}</span>
                                    @else
                                        <span class="inline-block px-2 py-1 bg-gray-100 text-gray-700 border border-gray-300 rounded text-xs font-semibold whitespace-nowrap">{{ $doc->DataStatus }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="detail-row" id="detail-{{ $doc->TRX_UID }}" style="display: none;">
                                <td colspan="14" class="p-0 bg-gray-50">
                                    <div class="p-4 detail-container">
                                        <strong class="block mb-2 text-gray-700">Detail Item:</strong>
                                        <div class="loading-detail text-center py-5 text-gray-500">Loading...</div>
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

                <!-- Footer -->
                <div class="border-t border-gray-200 px-4 py-3 bg-gray-50 flex-shrink-0">
                    <span class="text-sm text-gray-600">Showing {{ count($documents ?? []) }} entries</span>
                </div>
            </section>

            <!-- DETAIL VIEW -->
            <section id="view-detail" class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
                <!-- Toolbar -->
                <div class="border-b border-gray-200 p-3 sm:p-4 bg-gray-50 flex-shrink-0">
                    <div class="flex flex-wrap gap-2">
                        <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm font-medium transition-colors flex items-center gap-1" onclick="handleBack()">
                            <span>←</span> <span>Back</span>
                        </button>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors flex items-center gap-1" onclick="handleSave()">
                            <span>💾</span> <span>Save</span>
                        </button>
                        <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition-colors flex items-center gap-1" onclick="handleCancel()">
                            <span>✕</span> <span>Cancel</span>
                        </button>
                        <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition-colors flex items-center gap-1" onclick="exportExcel()">
                            <span>📊</span> <span>To Excel</span>
                        </button>
                    </div>
                </div>

                <!-- Status Badge -->
                <div class="px-4 py-2 bg-gray-50 border-b border-gray-200 flex-shrink-0">
                    <span id="statusBadge" class="inline-block px-3 py-1.5 bg-green-100 text-green-700 border border-green-300 rounded-lg text-sm font-semibold">Status: Open Data</span>
                </div>

                <!-- Form Content -->
                <div class="flex-1 overflow-y-auto scrollbar-thin p-4">
                    <!-- Form Fields -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Doc No:</label>
                            <input type="text" id="docNoInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" value="SJ.XII.25-0024" disabled>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Doc Date:</label>
                            <input type="date" id="docDateInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="2025-12-18" disabled>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">From Dept:</label>
                            <select id="fromDeptSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" onchange="markFormChanged()" disabled>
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
                            <label class="block text-sm font-medium text-gray-700 mb-1">To Dept:</label>
                            <select id="toDeptSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="markFormChanged()">
                                <option value="">- Pilih Dept -</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ship To:</label>
                            <div class="flex gap-2">
                                <input type="text" id="shipToInput" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" value="PT NEW ASIA PACIFIC COPPER INDONESIA" disabled>
                                <button id="btnShipTo" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" onclick="openCustomerLookup()">🔍</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle:</label>
                            <div class="flex gap-2">
                                <input type="text" id="vehicleInput" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" value="B 1234 CD" disabled>
                                <button id="btnVehicle" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" onclick="openVehicleLookup()">🔍</button>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Driver:</label>
                            <div class="flex gap-2">
                                <input type="text" id="driverInput" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" value="Ika" disabled>
                                <button id="btnDriver" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" onclick="openDriverLookup()">🔍</button>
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
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">+</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">X</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">L</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Job Order</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap hidden sm:table-cell">Brand</th>
                                        <th class="px-2 sm:px-3 py-2 text-right font-semibold text-gray-700 whitespace-nowrap">Qty Out</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                                        <th class="px-2 sm:px-3 py-2 text-left font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Line Remark</th>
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
                            <textarea id="remarkTextarea" placeholder="Add notes here..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none" rows="4" onkeydown="handleRemarkEnter(event)"></textarea>
                            <div class="flex gap-2 mt-2">
                                <button type="button" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition-colors flex items-center gap-1" onclick="addRemarkNote()">
                                    <span>✓</span> <span>Add Note</span>
                                </button>
                                <button type="button" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm font-medium transition-colors flex items-center gap-1" onclick="clearRemarkTextarea()">
                                    <span>✕</span> <span>Clear</span>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Notes History:</label>
                            <div id="notesItems" class="border border-gray-200 rounded-lg p-3 bg-gray-50 min-h-[140px] max-h-[200px] overflow-y-auto scrollbar-thin">
                                <p class="text-gray-400 italic text-sm">No notes yet. Press Enter to add from Remark.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Popup Vehicle Lookup -->
    <div id="vehicleModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-2xl">
                <h3 class="text-lg font-semibold text-gray-800">Find and choose Vehicle for expedition</h3>
            </div>
            <div class="p-6 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-2 mb-4">
                    <input type="text" id="vehicleSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onkeyup="filterVehicles()">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors" onclick="filterVehicles()">Find</button>
                    <button class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm font-medium transition-colors" onclick="clearVehicleSearch()">Clear</button>
                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium transition-colors" onclick="closeVehicleLookup()">Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg scrollbar-thin">
                    <table id="vehicleTable" class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0">
                            <tr>
                                <th onclick="sortVehicleTable(0)" class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors">Vehicle No ▲▼</th>
                                <th onclick="sortVehicleTable(1)" class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors">Vehicle Description ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody" class="divide-y divide-gray-100">
                            <tr onclick="selectVehicle('B 1234 CD', 'Truck Fuso 2015')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">B 1234 CD</td>
                                <td class="px-4 py-3 text-gray-600">Truck Fuso 2015</td>
                            </tr>
                            <tr onclick="selectVehicle('B 5678 EF', 'Van Toyota Hiace')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">B 5678 EF</td>
                                <td class="px-4 py-3 text-gray-600">Van Toyota Hiace</td>
                            </tr>
                            <tr onclick="selectVehicle('B 9012 GH', 'Pick Up Mitsubishi Triton')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">B 9012 GH</td>
                                <td class="px-4 py-3 text-gray-600">Pick Up Mitsubishi Triton</td>
                            </tr>
                            <tr onclick="selectVehicle('B 3456 IJ', 'Box Isuzu Elf')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">B 3456 IJ</td>
                                <td class="px-4 py-3 text-gray-600">Box Isuzu Elf</td>
                            </tr>
                            <tr onclick="selectVehicle('B 7890 KL', 'Truck Hino Ranger')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">B 7890 KL</td>
                                <td class="px-4 py-3 text-gray-600">Truck Hino Ranger</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Driver Lookup -->
    <div id="driverModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-2xl">
                <h3 class="text-lg font-semibold text-gray-800">Find and choose Driver expedition</h3>
            </div>
            <div class="p-6 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-2 mb-4">
                    <input type="text" id="driverSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onkeyup="filterDrivers()">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors" onclick="filterDrivers()">Find</button>
                    <button class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm font-medium transition-colors" onclick="clearDriverSearch()">Clear</button>
                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium transition-colors" onclick="closeDriverLookup()">Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg scrollbar-thin">
                    <table id="driverTable" class="w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0">
                            <tr>
                                <th onclick="sortDriverTable(0)" class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors">Id ▲▼</th>
                                <th onclick="sortDriverTable(1)" class="px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors">Driver Name ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="driverTableBody" class="divide-y divide-gray-100">
                            <tr onclick="selectDriver('1080', 'Ika')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">1080</td>
                                <td class="px-4 py-3 text-gray-600">Ika</td>
                            </tr>
                            <tr onclick="selectDriver('1081', 'Budi Santoso')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">1081</td>
                                <td class="px-4 py-3 text-gray-600">Budi Santoso</td>
                            </tr>
                            <tr onclick="selectDriver('1082', 'Ahmad Yani')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">1082</td>
                                <td class="px-4 py-3 text-gray-600">Ahmad Yani</td>
                            </tr>
                            <tr onclick="selectDriver('1083', 'Rudi Hartono')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">1083</td>
                                <td class="px-4 py-3 text-gray-600">Rudi Hartono</td>
                            </tr>
                            <tr onclick="selectDriver('1084', 'Slamet Riyadi')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-4 py-3 text-gray-700">1084</td>
                                <td class="px-4 py-3 text-gray-600">Slamet Riyadi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Item Selection -->
    <div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-2xl">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800">Find and choose Raw Material Item for issued process</h3>
            </div>
            <div class="p-4 sm:p-6 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-2 mb-4">
                    <input type="text" id="itemSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onkeyup="filterItems()">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors whitespace-nowrap" onclick="filterItems()">Find</button>
                    <button class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm font-medium transition-colors whitespace-nowrap" onclick="clearItemSearch()">Clear</button>
                    <button class="px-4 py-2 bg-green-100 text-green-700 border border-green-300 rounded-lg hover:bg-green-200 text-sm font-medium transition-colors whitespace-nowrap" onclick="choiceAllItems()">✓ Choice All</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg scrollbar-thin">
                    <table id="itemSelectionTable" class="w-full text-xs sm:text-sm">
                        <thead class="bg-gray-100 sticky top-0">
                            <tr>
                                <th class="px-3 py-3 text-center font-semibold text-gray-700 whitespace-nowrap">Choice</th>
                                <th onclick="sortItemTable(1)" class="px-3 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden md:table-cell">Doc PO ▲▼</th>
                                <th onclick="sortItemTable(2)" class="px-3 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden lg:table-cell">Line UID ▲▼</th>
                                <th onclick="sortItemTable(3)" class="px-3 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Item Code ▲▼</th>
                                <th onclick="sortItemTable(4)" class="px-3 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Item Name ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="itemSelectionTableBody" class="divide-y divide-gray-100">
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="034" data-itemname="PANEL SPN DB-1 WATER S TANK (PUMP ROOM)" data-docpo="0188/ME/V/2023" data-lineuid="CFFC9B02-9CEF-4490-AD6D-455DE48341F6"></td>
                                <td>0188/ME/V/2023</td>
                                <td>CFFC9B02-9CEF-4490-AD6D-455DE48341F6</td>
                                <td>034</td>
                                <td>PANEL SPN DB-1 WATER S TANK (PUMP ROOM)</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A 250VG2" data-itemname="10A 250V 2 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="893B2ABF-5D43-450B-845B-08838ABEB53E"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>893B2ABF-5D43-450B-845B-08838ABEB53E</td>
                                <td>10A 250VG2</td>
                                <td>10A 250V 2 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A 250VG3" data-itemname="10A 250V 3 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="2E614875-C0FF-4B28-8D6B-A96B5D1ADE3A"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>2E614875-C0FF-4B28-8D6B-A96B5D1ADE3A</td>
                                <td>10A 250VG3</td>
                                <td>10A 250V 3 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A 250VG4" data-itemname="10A 250V 4 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="6B814039-30AC-4B2E-9915-FCB2D8A20327"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>6B814039-30AC-4B2E-9915-FCB2D8A20327</td>
                                <td>10A 250VG4</td>
                                <td>10A 250V 4 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A250V" data-itemname="10A 250V 1 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="7614C46E-EE48-4B97-B94D-71BAF2891AD4"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>7614C46E-EE48-4B97-B94D-71BAF2891AD4</td>
                                <td>10A250V</td>
                                <td>10A 250V 1 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="16A 250V" data-itemname="16A 250V 1 gang Shuko-Socket Outlet+Safety Shutter" data-docpo="0127/ME/IV/2023" data-lineuid="10BB05D9-67A6-4D8D-8AEC-A83522F458AC"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>10BB05D9-67A6-4D8D-8AEC-A83522F458AC</td>
                                <td>16A 250V</td>
                                <td>16A 250V 1 gang Shuko-Socket Outlet+Safety Shutter</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="1stISO9001" data-itemname="1st Survelliance Audit of ISO 9001:2015" data-docpo="0001/ME/I/2025" data-lineuid="70337FD9-FA91-4692-94B8-B1F5E6E0B840"></td>
                                <td>0001/ME/I/2025</td>
                                <td>70337FD9-FA91-4692-94B8-B1F5E6E0B840</td>
                                <td>1stISO9001</td>
                                <td>1st Survelliance Audit of ISO 9001:2015</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="20A - 500V" data-itemname="20A - 500V 4 Rounds Pins Surface Socket Outlet IP56" data-docpo="0127/ME/IV/2023" data-lineuid="E974A48E-9054-4CAD-B95E-AB2889B79F76"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>E974A48E-9054-4CAD-B95E-AB2889B79F76</td>
                                <td>20A - 500V</td>
                                <td>20A - 500V 4 Rounds Pins Surface Socket Outlet IP56</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AB01" data-itemname="Asuransi Barang" data-docpo="0146/ME/V/2025" data-lineuid="A3948CD2-2F6B-4C16-B176-29FA1AFA9A36"></td>
                                <td>0146/ME/V/2025</td>
                                <td>A3948CD2-2F6B-4C16-B176-29FA1AFA9A36</td>
                                <td>AB01</td>
                                <td>Asuransi Barang</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AB01" data-itemname="Asuransi Barang" data-docpo="0027/ME/XI/2022" data-lineuid="B3132D3B-9E9C-45C9-80B0-13623DFD774A"></td>
                                <td>0027/ME/XI/2022</td>
                                <td>B3132D3B-9E9C-45C9-80B0-13623DFD774A</td>
                                <td>AB01</td>
                                <td>Asuransi Barang</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AB01" data-itemname="Asuransi Barang" data-docpo="0184/ME/VI/2025" data-lineuid="D876AE2E-E362-4044-A0D4-539F4B1C1C6A"></td>
                                <td>0184/ME/VI/2025</td>
                                <td>D876AE2E-E362-4044-A0D4-539F4B1C1C6A</td>
                                <td>AB01</td>
                                <td>Asuransi Barang</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AKC1" data-itemname="Akta Kantor Cabang PT. MEI" data-docpo="0196/ME/XII/2024" data-lineuid="D01F52BB-087C-4DE0-8C5F-9F969511C485"></td>
                                <td>0196/ME/XII/2024</td>
                                <td>D01F52BB-087C-4DE0-8C5F-9F969511C485</td>
                                <td>AKC1</td>
                                <td>Akta Kantor Cabang PT. MEI</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AKC1" data-itemname="Akta Kantor Cabang PT. MEI" data-docpo="0169/ME/VI/2025" data-lineuid="46726667-2FBF-453C-8C2E-3E2FBEFD76E2"></td>
                                <td>0169/ME/VI/2025</td>
                                <td>46726667-2FBF-453C-8C2E-3E2FBEFD76E2</td>
                                <td>AKC1</td>
                                <td>Akta Kantor Cabang PT. MEI</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 pt-4 mt-4 flex flex-col sm:flex-row justify-between items-center gap-3">
                    <span id="selectedCount" class="text-sm font-medium text-gray-700">Selected: 0 items</span>
                    <div class="flex flex-wrap gap-2">
                        <button class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold text-sm transition-colors whitespace-nowrap" onclick="addSelectedItems()">✓ OK</button>
                        <button class="px-4 py-2 bg-green-100 text-green-700 border border-green-300 rounded-lg hover:bg-green-200 text-sm font-medium transition-colors whitespace-nowrap" onclick="exportItemsExcel()">📊 To Excel</button>
                        <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium transition-colors whitespace-nowrap" onclick="closeItemLookup()">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Customer Lookup -->
    <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-2xl">
                <h3 class="text-lg font-semibold text-gray-800">Find and choose Customer</h3>
            </div>
            <div class="p-4 sm:p-6 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-2 mb-4">
                    <input type="text" id="customerSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onkeyup="filterCustomers()">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors whitespace-nowrap" onclick="filterCustomers()">Find</button>
                    <button class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm font-medium transition-colors whitespace-nowrap" onclick="clearSearch()">Clear</button>
                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium transition-colors whitespace-nowrap" onclick="closeCustomerLookup()">Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg scrollbar-thin">
                    <table id="customerTable" class="w-full text-xs sm:text-sm">
                        <thead class="bg-gray-100 sticky top-0">
                            <tr>
                                <th onclick="sortTable(0)" class="px-3 sm:px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Customer Name ▲▼</th>
                                <th onclick="sortTable(1)" class="px-3 sm:px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden md:table-cell">Pre Name ▲▼</th>
                                <th onclick="sortTable(2)" class="px-3 sm:px-4 py-3 text-left font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap hidden lg:table-cell">Shipment Address ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="customerTableBody" class="divide-y divide-gray-100">
                            <tr onclick="selectCustomer('Andrian Sulaeman', 'Jakarta Pusat')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-3 sm:px-4 py-3 text-gray-700">Andrian Sulaeman</td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden md:table-cell">Bpk</td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden lg:table-cell">Jakarta Pusat</td>
                            </tr>
                            <tr onclick="selectCustomer('PT NEW ASIA PACIFIC COPPER INDONESIA', 'Serang, Banten')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-3 sm:px-4 py-3 text-gray-700">PT NEW ASIA PACIFIC COPPER INDONESIA</td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden md:table-cell">PT</td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden lg:table-cell">Serang, Banten</td>
                            </tr>
                            <tr onclick="selectCustomer('A2 Box Panel', '')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-3 sm:px-4 py-3 text-gray-700">A2 Box Panel</td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden md:table-cell"></td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden lg:table-cell"></td>
                            </tr>
                            <tr onclick="selectCustomer('Abadi Berkat Makmur', '')" class="hover:bg-blue-50 cursor-pointer transition-colors">
                                <td class="px-3 sm:px-4 py-3 text-gray-700">Abadi Berkat Makmur</td>
                                <td class="px-3 sm:px-4 py-3 text-gray-600 hidden md:table-cell">PT</td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('ACA ASURANSI', 'BOGOR')">
                                <td>ACA ASURANSI</td>
                                <td>PT</td>
                                <td>BOGOR</td>
                            </tr>
                            <tr onclick="selectCustomer('ACS Listrik', '')">
                                <td>ACS Listrik</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('ADELINDO GEMILANG', 'Gedung Kenari Lama AKS Lantai II No. 117-178, Jl Salemba Raya No.2 Jakarta Pusat 10430')">
                                <td>ADELINDO GEMILANG</td>
                                <td>PT</td>
                                <td>Gedung Kenari Lama AKS Lantai II No. 117-178, Jl Salemba Raya No.2 Jakarta Pusat 10430</td>
                            </tr>
                            <tr onclick="selectCustomer('AFRA KONEKTRA UTAMA', 'JL. BINTARO UTAMA SEKTOR 9 JB1 NO.10, RT.001/RW.010, PD. PUCUNG, PD. AREN - TANGGERANG SELATAN 1521')">
                                <td>AFRA KONEKTRA UTAMA</td>
                                <td></td>
                                <td>JL. BINTARO UTAMA SEKTOR 9 JB1 NO.10, RT.001/RW.010, PD. PUCUNG, PD. AREN - TANGGERANG SELATAN 1521</td>
                            </tr>
                            <tr onclick="selectCustomer('AGRES INFO TEKNOLOGI', 'RUKAN MANGGA DUA SQUARE, JL GUNUNG SAHARI RAYA NO. 1 A NO.1 - 8, RT 000, RW 000, ANCOL, PADEMANG')">
                                <td>AGRES INFO TEKNOLOGI</td>
                                <td></td>
                                <td>RUKAN MANGGA DUA SQUARE, JL GUNUNG SAHARI RAYA NO. 1 A NO.1 - 8, RT 000, RW 000, ANCOL, PADEMANG</td>
                            </tr>
                            <tr onclick="selectCustomer('AKLI', 'JAKARTA 12530')">
                                <td>AKLI</td>
                                <td>PT</td>
                                <td>JAKARTA 12530</td>
                            </tr>
                            <tr onclick="selectCustomer('ANIUGRAH JAYA ABADI', 'Jl.Tanjung Pura II No.49A')">
                                <td>ANIUGRAH JAYA ABADI</td>
                                <td>PT</td>
                                <td>Jl.Tanjung Pura II No.49A</td>
                            </tr>
                            <tr onclick="selectCustomer('APC Official Store', 'Jakarta Utara')">
                                <td>APC Official Store</td>
                                <td>PT</td>
                                <td>Jakarta Utara</td>
                            </tr>
                            <tr onclick="selectCustomer('ARKHAN JAYA', 'CIKARANG BARAT')">
                                <td>ARKHAN JAYA</td>
                                <td>PT</td>
                                <td>CIKARANG BARAT</td>
                            </tr>
                            <tr onclick="selectCustomer('ASKONAS', '')">
                                <td>ASKONAS</td>
                                <td>PT</td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('AURA ELECTRINDO', 'GEDUNG KENARI MAS LT/LG BLOK B NO.193')">
                                <td>AURA ELECTRINDO</td>
                                <td>PT</td>
                                <td>GEDUNG KENARI MAS LT/LG BLOK B NO.193</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Alert/Confirm Modal -->
    <div id="customAlert" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-purple-600 to-purple-700 border-b border-purple-800">
                <h3 id="alertTitle" class="text-lg font-semibold text-white flex items-center gap-2">⚠️ Alert</h3>
            </div>
            <div class="p-6">
                <p id="alertMessage" class="text-gray-700 text-base leading-relaxed"></p>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                <button id="alertBtnCancel" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition-colors" onclick="closeCustomAlert(false)" style="display: none;">Cancel</button>
                <button id="alertBtnOk" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold transition-colors" onclick="closeCustomAlert(true)">OK</button>
            </div>
        </div>
    </div>

    <script>
        // Custom Alert & Confirm System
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

        // Filter by Date
        function filterByDate() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            if (dateFrom) params.append('date_from', dateFrom);
            if (dateTo) params.append('date_to', dateTo);
            if (search) params.append('search', search);
            
            window.location.href = '{{ route("material-issued") }}?' + params.toString();
        }

        // Do Search
        function doSearch() {
            filterByDate();
        }

        // Load Departments for dropdown
        async function loadDepartments() {
            console.log('🔄 loadDepartments() started');
            try {
                console.log('📡 Fetching from /material-issued/departments...');
                const response = await fetch('/material-issued/departments');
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
                    
                    // Clear existing options except first one
                    toDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
                    fromDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
                    console.log('🧹 Cleared existing options');
                    
                    // Add all departments
                    let count = 0;
                    result.departments.forEach(dept => {
                        const optionTo = document.createElement('option');
                        optionTo.value = dept.name;
                        optionTo.textContent = dept.name;
                        toDeptSelect.appendChild(optionTo);
                        
                        const optionFrom = document.createElement('option');
                        optionFrom.value = dept.name;
                        optionFrom.textContent = dept.name;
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

        // Track form changes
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

        // Handle Back Button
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

        // Handle Save Button
        async function handleSave() {
            const confirmed = await customConfirm(
                'Do you want to <strong>save all changes</strong>?',
                '💾 Save Confirmation'
            );
            if (confirmed) {
                // Simulate save process
                await customAlert(
                    'Data saved <strong>successfully</strong>! ✅',
                    '✅ Success'
                );
                formChanged = false;
                captureFormData();
            }
        }

        // Handle Cancel Button
        async function handleCancel() {
            const confirmed = await customConfirm(
                '<strong>Cancel all changes</strong> and reset form?<br><span style="font-size: 0.9rem; opacity: 0.8;">This action cannot be undone.</span>',
                '❌ Cancel Changes'
            );
            if (confirmed) {
                // Reset form to original data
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
        let currentMode = 'view'; // Track current mode: 'new' or 'view'
        let currentDocNo = null;

        async function openDetail(docNo) {
            document.getElementById('view-list').style.display = 'none';
            document.getElementById('view-detail').style.display = 'flex';
            
            // Load departments AFTER detail view is visible
            console.log('Loading departments...');
            await loadDepartments();
            console.log('Departments loaded, proceeding...');
            
            // If no docNo provided, it's NEW mode
            if (!docNo) {
                currentMode = 'new';
                currentDocNo = null;
                clearFormData();
                setNewMode();
            } else {
                // VIEW mode - load existing data
                currentMode = 'view';
                currentDocNo = docNo;
                setViewMode();
                
                // Load data from server
                await loadDocumentData(docNo);
            }
            
            // Capture initial form state
            setTimeout(() => captureFormData(), 100);
        }

        async function loadDocumentData(docNo) {
            try {
                const response = await fetch(`/material-issued/${docNo}`);
                const result = await response.json();
                
                if (result.success) {
                    const doc = result.document;
                    const items = result.items || [];
                    
                    // Populate header fields
                    document.getElementById('docNoInput').value = doc.DocNo || '';
                    document.getElementById('docDateInput').value = doc.TRX_Date ? doc.TRX_Date.split('T')[0] : '';
                    
                    // Set From Dept
                    const fromDeptSelect = document.getElementById('fromDeptSelect');
                    const fromDeptValue = doc.DeptFrom || '';
                    
                    // Try to find exact match
                    let foundFrom = false;
                    for (let i = 0; i < fromDeptSelect.options.length; i++) {
                        if (fromDeptSelect.options[i].value === fromDeptValue) {
                            fromDeptSelect.selectedIndex = i;
                            foundFrom = true;
                            break;
                        }
                    }
                    
                    if (!foundFrom && fromDeptValue) {
                        // Add as new option if not found
                        const newOption = new Option(fromDeptValue, fromDeptValue, true, true);
                        fromDeptSelect.add(newOption);
                    }
                    
                    // Set To Dept - enable for editing
                    const toDeptSelect = document.getElementById('toDeptSelect');
                    const toDeptValue = doc.DeptTo || '';
                    
                    // Try to find exact match
                    let foundTo = false;
                    for (let i = 0; i < toDeptSelect.options.length; i++) {
                        if (toDeptSelect.options[i].value === toDeptValue) {
                            toDeptSelect.selectedIndex = i;
                            foundTo = true;
                            break;
                        }
                    }
                    
                    if (!foundTo && toDeptValue) {
                        // Add as new option if not found
                        const newOption = new Option(toDeptValue, toDeptValue, true, true);
                        toDeptSelect.add(newOption);
                    }
                    
                    toDeptSelect.disabled = false; // Allow editing To Dept
                    
                    // Set other fields - all editable
                    document.getElementById('shipToInput').value = doc.ShipTo || '';
                    document.getElementById('shipToInput').disabled = false;
                    document.getElementById('vehicleInput').value = doc.VehicleNo || '';
                    document.getElementById('vehicleInput').disabled = false;
                    // Handle driver - check multiple possible field names
                    const driverValue = doc.DriverName || doc.Driver || doc.DriverExpedition || '';
                    document.getElementById('driverInput').value = driverValue;
                    document.getElementById('driverInput').disabled = false;
                    
                    // Enable lookup buttons
                    document.getElementById('btnShipTo').disabled = false;
                    document.getElementById('btnVehicle').disabled = false;
                    document.getElementById('btnDriver').disabled = false;
                    
                    // Set status badge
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
                    
                    // Clear and populate items table
                    const tbody = document.getElementById('itemTableBody');
                    tbody.innerHTML = '';
                    
                    if (items.length > 0) {
                        items.forEach(item => {
                            const newRow = tbody.insertRow();
                            newRow.innerHTML = `
                                <td><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row">📋</button></td>
                                <td><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">🗑️</button></td>
                                <td><input type="checkbox" style="cursor: pointer;"></td>
                                <td><input type="text" class="table-input" value="" placeholder="Job Order"></td>
                                <td>${item.ItemCode || ''}</td>
                                <td>${item.ItemName || ''}</td>
                                <td>${item.Brand || '--'}</td>
                                <td class="text-right"><input type="number" class="table-input" value="${item.QtyOut || 0}" step="0.01" style="text-align: right; width: 80px;"></td>
                                <td>${item.UnitContent || 'Pcs'}</td>
                                <td><input type="text" class="table-input" value="${item.LineRemark || ''}" placeholder="-" style="width: 200px;"></td>
                            `;
                        });
                    } else {
                        // Add empty row if no items
                        const newRow = tbody.insertRow();
                        newRow.innerHTML = `
                            <td><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row">📋</button></td>
                            <td><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">🗑️</button></td>
                            <td><input type="checkbox" style="cursor: pointer;"></td>
                            <td><input type="text" class="table-input" value="" placeholder="Job Order"></td>
                            <td></td>
                            <td></td>
                            <td>--</td>
                            <td class="text-right"><input type="number" class="table-input" value="0.00" step="0.01" style="text-align: right; width: 80px;"></td>
                            <td>Pcs</td>
                            <td><input type="text" class="table-input" placeholder="-" style="width: 200px;"></td>
                        `;
                    }
                    
                    // Load remarks if any
                    const notesItems = document.getElementById('notesItems');
                    notesItems.innerHTML = '';
                    if (doc.Remarks) {
                        const noteDiv = document.createElement('div');
                        noteDiv.className = 'note-item';
                        noteDiv.innerHTML = `
                            <div class="flex flex-col gap-1 flex-1">
                                <p class="text-gray-800 text-sm leading-relaxed">${doc.Remarks}</p>
                            </div>
                            <button onclick="removeNote(this)" class="px-2 py-1 bg-red-100 text-red-600 border border-red-300 rounded hover:bg-red-200 transition-colors text-xs font-medium flex-shrink-0">✕</button>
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
            // Enable fields for new document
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
        
            // Enable Ship To, Vehicle, Driver inputs
            document.getElementById('shipToInput').disabled = false;
            document.getElementById('vehicleInput').disabled = false;
            document.getElementById('driverInput').disabled = false;
        
            // Update status badge
            document.getElementById('statusBadge').className = 'badge warning-pill';
            document.getElementById('statusBadge').textContent = 'Status: New Document';
        
            // Enable buttons lookup
            document.getElementById('btnShipTo').disabled = false;
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Mode View: Kunci input agar tidak bisa diedit
        function setViewMode() {
            // Disable fields for viewing existing document
            document.getElementById('docNoInput').disabled = true;
            document.getElementById('docDateInput').disabled = true;

            // ====================================================
            // BAGIAN PENTING: Mematikan Dropdown Dept (Read Only)
            // ====================================================
            document.getElementById('fromDeptSelect').disabled = true;
            document.getElementById('toDeptSelect').disabled = true;
        
            // Buttons remain enabled for lookup but fields are readonly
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
        
            // Reset selects to first option (Placeholder "- Pilih Dept -")
            document.getElementById('fromDeptSelect').selectedIndex = 0;
            document.getElementById('toDeptSelect').selectedIndex = 0;
        
            const tbody = document.getElementById('itemTableBody');
            tbody.innerHTML = '';
        
            const notesItems = document.getElementById('notesItems');
            notesItems.innerHTML = '<p style="color: rgba(0,0,0,0.5); font-style: italic; font-size: 0.9rem;">No notes yet. Press Enter to add from Remark.</p>';
        }

        // Handle Enter key on Remark textarea
        function handleRemarkEnter(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                addRemarkNote();
            }
        }

        // Add note from remark textarea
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
                <button onclick="removeNote(this)" class="px-2 py-1 bg-red-100 text-red-600 border border-red-300 rounded hover:bg-red-200 transition-colors text-xs font-medium flex-shrink-0">✕</button>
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
                const url = '/material-issued/shipto' + (search ? '?search=' + encodeURIComponent(search) : '');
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
                const url = '/material-issued/vehicles' + (search ? '?search=' + encodeURIComponent(search) : '');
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
                const url = '/material-issued/drivers' + (search ? '?search=' + encodeURIComponent(search) : '');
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
                    <td><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row">📋</button></td>
                    <td><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">🗑️</button></td>
                    <td><input type="checkbox" style="cursor: pointer;"></td>
                    <td><input type="text" class="table-input" value="" placeholder="Job Order"></td>
                    <td>${itemCode}</td>
                    <td>${itemCode}</td>
                    <td>${itemName}</td>
                    <td>--</td>
                    <td class="text-right"><input type="number" class="table-input" value="1.00" step="0.01" style="text-align: right; width: 80px;"></td>
                    <td>Pcs</td>
                    <td><input type="text" class="table-input" placeholder="-" style="width: 120px;"></td>
                    <td><input type="text" class="table-input" value="${docPo}" style="width: 100px;"></td>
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
                detailRow.style.display = '';
                icon.textContent = '▼';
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
                        const url = `/material-issued/detail-items/${trxUid}`;
                        console.log('🌐 URL:', url);
                        
                        const response = await fetch(url);
                        console.log('📡 Response status:', response.status, response.statusText);
                        
                        const result = await response.json();
                        console.log('📦 Response data:', result);
                        
                        if (result.success && result.items.length > 0) {
                            console.log(`✅ Got ${result.items.length} items, building table...`);
                            let tableHtml = `
                                <table class="data-table detail-items-table" id="detailTable-${trxUid}" style="width: 100%; margin-top: 10px; background: white;">
                                    <thead>
                                        <tr style="background: #e9ecef;">
                                            <th onclick="sortDetailTable('${trxUid}', 0)" style="padding: 8px; text-align: left; cursor: pointer;">TRX_UID ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 1)" style="padding: 8px; text-align: left; cursor: pointer;">TRX_Date ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 2)" style="padding: 8px; text-align: left; cursor: pointer;">Item Code ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 3)" style="padding: 8px; text-align: left; cursor: pointer;">Item Name ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 4)" style="padding: 8px; text-align: left; cursor: pointer;">Brand ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 5)" style="padding: 8px; text-align: right; cursor: pointer;">Qty Out ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 6)" style="padding: 8px; text-align: left; cursor: pointer;">Unit Out ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 7)" style="padding: 8px; text-align: left; cursor: pointer;">Line Remark ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 8)" style="padding: 8px; text-align: center; cursor: pointer;">Last Doc Status ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 9)" style="padding: 8px; text-align: center; cursor: pointer;">Period ▲▼</th>
                                            <th onclick="sortDetailTable('${trxUid}', 10)" style="padding: 8px; text-align: center; cursor: pointer;">Dept Id From ▲▼</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;
                            
                            result.items.forEach((item, index) => {
                                tableHtml += `
                                    <tr>
                                        <td style="padding: 8px; font-size: 0.85rem;">${item.TRX_UID || ''}</td>
                                        <td style="padding: 8px;">${item.TRX_Date ? new Date(item.TRX_Date).toLocaleDateString('id-ID') : ''}</td>
                                        <td style="padding: 8px;"><strong>${item.ItemCode || ''}</strong></td>
                                        <td style="padding: 8px;">${item.ItemName || ''}</td>
                                        <td style="padding: 8px;">${item.Brand || '--'}</td>
                                        <td style="padding: 8px; text-align: right;"><strong>${parseFloat(item.QtyOut || 0).toFixed(2)}</strong></td>
                                        <td style="padding: 8px;">${item.UnitContent || 'Pcs'}</td>
                                        <td style="padding: 8px;">${item.LineRemark || ''}</td>
                                        <td style="padding: 4px; text-align: center;">
                                            <input type="number" value="${item.LastDocStatus || ''}" 
                                                   style="width: 80px; padding: 4px; border: 1px solid #ddd; border-radius: 4px; text-align: center;"
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'LastDocStatus', this.value)">
                                        </td>
                                        <td style="padding: 4px; text-align: center;">
                                            <input type="text" value="${item.Period || ''}" 
                                                   style="width: 90px; padding: 4px; border: 1px solid #ddd; border-radius: 4px; text-align: center;"
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'Period', this.value)">
                                        </td>
                                        <td style="padding: 4px; text-align: center;">
                                            <input type="number" value="${item.DeptIdFrom || ''}" 
                                                   style="width: 80px; padding: 4px; border: 1px solid #ddd; border-radius: 4px; text-align: center;"
                                                   onchange="markDetailChanged('${trxUid}', ${index}, 'DeptIdFrom', this.value)">
                                        </td>
                                    </tr>`;
                            });
                            
                            tableHtml += `
                                    </tbody>
                                </table>`;
                            
                            console.log('🎨 Updating container with table HTML...');
                            container.innerHTML = '<strong style="display: block; margin-bottom: 10px; color: #333;">Detail Item :</strong>' + tableHtml;
                            console.log('✅ Detail table rendered successfully!');
                        } else {
                            console.log('⚠️ No items found or empty result');
                            container.innerHTML = '<strong style="display: block; margin-bottom: 10px; color: #333;">Detail Item :</strong><p style="text-align: center; padding: 20px; color: #888;">No detail items found</p>';
                        }
                    } catch (error) {
                        console.error('❌ Error loading detail items:', error);
                        console.error('Error details:', error.message);
                        console.error('Stack:', error.stack);
                        container.innerHTML = '<strong style="display: block; margin-bottom: 10px; color: #333;">Detail Item :</strong><p style="text-align: center; padding: 20px; color: #ff6b6b;">Failed to load details: ' + error.message + '</p>';
                    }
                } else {
                    console.log('ℹ️ Detail already loaded (no loading-detail div)');
                }
            } else {
                // Hide detail
                console.log('🔼 Hiding detail row...');
                detailRow.style.display = 'none';
                icon.textContent = '▶';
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