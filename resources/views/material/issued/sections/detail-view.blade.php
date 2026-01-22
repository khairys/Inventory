                        <!-- Save & Cancel Buttons -->
                        <button class="px-3 py-2 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleSave()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save</span>
                        </button>
                        <button class="px-3 py-2 bg-red-50 border border-red-300 text-red-600 rounded-lg hover:bg-red-100 hover:text-red-700 hover:border-red-400 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleCancel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> <span>Cancel</span>
                        </button>
                    </div>
                    
                    <!-- TABLET & DESKTOP (â‰¥768px): Layout horizontal -->
                    <div class="hidden md:flex flex-wrap gap-1.5">
                        <button class="px-3 py-1.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleBack()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                        </button>
                        
                        @if(can_perform_action(84, 'Print'))
                        <a id="btnExcelDetail" href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}\" 
                           class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>To Excel</span>
                        </a>
                        @else
                        <button class="px-3 py-1.5 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center gap-1" disabled>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> <span>Export</span>
                        </button>
                        @endif
                        
                        <!-- Save & Cancel Buttons -->
                        <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg border border-blue-600 hover:bg-blue-700 hover:border-blue-700 text-xs font-medium transition-all duration-300 flex items-center gap-1" onclick="handleSave()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> <span>Save</span>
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
                            <input type="text" id="docNoInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled readonly>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Doc Date:</label>
                            <input type="date" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="2025-12-18" disabled>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
                            <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" onchange="markFormChanged()" disabled>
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
                            <label class="block text-xs font-medium text-gray-700 mb-1">To Dept:</label>
                            <select id="toDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" onchange="markFormChanged()">
                                <option value="">- Pilih Dept -</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Ship To:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="shipToInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled>
                                <button id="btnShipTo" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openCustomerLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Vehicle:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="vehicleInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled>
                                <button id="btnVehicle" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openVehicleLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Driver:</label>
                            <div class="flex gap-1.5">
                                <input type="text" id="driverInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled>
                                <button id="btnDriver" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openDriverLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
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
                                    <!-- Items will be populated dynamically -->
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
            
            </div>
            
            @include('components.footer')
        </main>
    </div>

    <!-- Modal Kendaraan -->
    <div id="vehicleModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Vehicle Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="vehicleSearch" placeholder="Search vehicle..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterVehicles()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearVehicleSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeVehicleLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="vehicleTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th onclick="sortVehicleTable(0)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Vehicle No â–²â–¼</th>
                                <th onclick="sortVehicleTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Vehicle Description â–²â–¼</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody" class="divide-y divide-gray-100">
                            <!-- Vehicle data will be loaded from backend API -->
                            <tr>
                                <td colspan="2" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading vehicles...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Driver -->
    <div id="driverModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
