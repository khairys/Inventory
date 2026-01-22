<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Material Issued - IM MEI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset("css/global.css") }}">
    <link rel="stylesheet" href="{{ asset("css/material-issued.css") }}?v={{ time() }}">
    
    <!-- Konfigurasi Routes untuk JavaScript -->
    <script>
        window.APP_ROUTES = {
            materialIssuedIndex: '{{ route("material.issued.index") }}',
            materialIssuedExport: '{{ route("material.issued.export") }}',
            materialIssuedUpdate: '/material/issued/update/{{ $trxUid ?? "" }}',
            materialIssuedDepartments: '/material/issued/departments',
            materialIssuedShipTo: '/material/issued/shipto',
            materialIssuedVehicles: '/material/issued/vehicles',
            materialIssuedDrivers: '/material/issued/drivers',
            materialIssuedStockRM: '/material/issued/stock-rm',
            materialIssuedDetailItems: '/material/issued/detail-items/{{ $trxUid ?? "" }}'
        };
        
        // Data User Session
        window.APP_USER = {
            deptId: '{{ $user["DeptId"] ?? "" }}',
            deptName: '{{ $user["Department"] ?? "" }}',
            userName: '{{ $user["NamaUser"] ?? "" }}'
        };
        
        // Page Mode
        window.PAGE_MODE = 'edit';
        window.TRX_UID = '{{ $trxUid ?? "" }}';
        
        // Document Data from Backend
        window.DOCUMENT_DATA = {
            docNo: '{{ $document->DocNo ?? "" }}',
            docDate: '{{ $document->TRX_Date ?? "" }}',
            fromDept: '{{ $document->DeptIdFrom ?? "" }}',
            fromDeptName: '{{ $document->DeptFrom ?? "" }}',
            toDept: '{{ $document->DeptIdTo ?? "" }}',
            toDeptName: '{{ $document->DeptTo ?? "" }}',
            shipTo: '{{ $document->ShipToBPId ?? "" }}',
            shipToName: '{{ $document->ShipTo ?? "" }}',
            vehicle: '{{ $document->VehicleNo ?? "" }}',
            driver: '{{ $document->DriverId ?? "" }}',
            driverName: '{{ $document->DriverName ?? "" }}',
            refNo: '{{ $document->ReffNo ?? "" }}',
            remarks: '{{ $document->Remarks ?? "" }}',
            docType: '{{ $document->DocSeriesCode ?? "MEI" }}',
            dataStatus: '{{ $document->DataStatus ?? "" }}'
        };
    </script>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4">
        
        @include("components.sidebar")

        <main class="flex-1 flex flex-col gap-2 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800 page-title">
                            Edit Material Issued
                        </h3>
                        <p class="text-xs text-gray-500">Edit Dokumen Pengeluaran Material - {{ $document->DocNo ?? 'N/A' }}</p>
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

            <!-- Form Section -->
            <section class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 flex flex-col overflow-hidden">
                
                <!-- Action Buttons -->
                <div class="border-b border-gray-200 px-3 py-2 bg-gray-50 flex-shrink-0">
                    <!-- MOBILE (<768px): Layout vertikal stacked -->
                    <div class="flex md:hidden flex-col gap-1.5">
                        <button class="px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleBack()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back to List</span>
                        </button>
                        
                        @if(can_perform_action(84, 'Print'))
                        <a href="{{ route('material.issued.export') }}" 
                           class="px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>To Excel</span>
                        </a>
                        @endif
                        
                        <!-- Save & Cancel Buttons -->
                        <button class="px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleSave()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save Changes</span>
                        </button>
                        <button class="px-3 py-2 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleCancel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                        </button>
                    </div>
                    
                    <!-- TABLET & DESKTOP (≥768px): Layout horizontal -->
                    <div class="hidden md:flex flex-wrap gap-1.5">
                        <button class="px-3 py-1.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleBack()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back to List</span>
                        </button>
                        
                        @if(can_perform_action(84, 'Print'))
                        <a href="{{ route('material.issued.export') }}" 
                           class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>To Excel</span>
                        </a>
                        @endif
                        
                        <!-- Save & Cancel Buttons -->
                        <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleSave()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save Changes</span>
                        </button>
                        <button class="px-3 py-1.5 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleCancel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                        </button>
                    </div>
                </div>

                <!-- Badge Status -->
                <div class="px-3 py-1.5 bg-gray-50 border-b border-gray-200 flex-shrink-0 flex items-center justify-between gap-2">
                    <span id="statusBadge" class="inline-block px-2.5 py-1 bg-emerald-100 text-emerald-700 border border-emerald-300 rounded text-xs font-semibold">Status: Open Data</span>
                    <div id="docTypeInfo" class="flex-shrink-0"></div>
                </div>

                <!-- Konten Form -->
                <div class="flex-1 overflow-y-auto scrollbar-thin px-3 py-2.5">
                    <!-- Field Form -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Doc No:</label>
                            <input type="text" id="docNoInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="{{ $document->DocNo ?? '' }}" disabled readonly>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Doc Date:</label>
                            <input type="date" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="{{ isset($document->TRX_Date) ? \Carbon\Carbon::parse($document->TRX_Date)->format('Y-m-d') : date('Y-m-d') }}" disabled>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
                            <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" disabled>
                                <option value="{{ $document->DeptIdFrom ?? '' }}" selected>{{ $document->DeptFrom ?? 'N/A' }}</option>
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
                                <input type="text" id="shipToInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled>
                                <button id="btnShipTo" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openCustomerLookup()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Vehicle:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="vehicleInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled>
                                <button id="btnVehicle" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openVehicleLookup()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Driver:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="driverInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled>
                                <button id="btnDriver" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openDriverLookup()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-xs font-semibold text-gray-700">Detail Items</h4>
                            <button id="btnAddStockRM" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs font-medium flex items-center gap-1" onclick="openStockRMLookup()" title="Add Item from Stock RM">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Add Stock</span>
                            </button>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-300 bg-white shadow-sm">
                            <table class="w-full text-xs border-collapse">
                                <thead class="bg-gray-50">
                                    <tr class="border-b border-gray-300">
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">+</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">X</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">L</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">Job Order</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">Item Code</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[200px]">Item Name</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[100px]">Brand</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Qty Out</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit</th>
                                        <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-[150px]">Line Remark</th>
                                    </tr>
                                </thead>
                                <tbody id="itemTableBody" class="divide-y divide-gray-200">
                                    <tr>
                                        <td colspan="10" class="px-4 py-8 text-center text-gray-400">
                                            <div class="text-sm">Loading items...</div>
                                        </td>
                                    </tr>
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
                                <button type="button" class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="addRemarkNote()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> <span>Add Note</span>
                                </button>
                                <button type="button" class="px-3 py-1.5 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 text-xs font-medium transition-colors flex items-center gap-1" onclick="clearRemarkTextarea()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Clear</span>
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
            
            @include("components.footer")
        </main>
    </div>

    {{-- Modal Components --}}
    @include("material.issued.modals.vehicle-modal")
    @include("material.issued.modals.driver-modal")
    @include("material.issued.modals.stock-rm-modal")
    @include("material.issued.modals.customer-modal")
    @include("material.issued.modals.alert-modal")

    <!-- JavaScript - Form Handler untuk Edit Page -->
    <script src="{{ asset("js/material-issued/form-handler.js") }}?v={{ time() }}"></script>
</body>
</html>
