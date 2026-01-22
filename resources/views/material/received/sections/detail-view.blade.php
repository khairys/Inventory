<section id="view-detail" class="bg-white rounded-2xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
    <!-- Toolbar -->
    <div class="border-b border-gray-200 p-2.5 sm:p-3 bg-gray-50 flex-shrink-0">
        <div class="flex flex-wrap gap-1.5">
            <button class="px-3 py-1.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="handleBack()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
            </button>
            
            @if(can_perform_action(83, 'EXPORT'))
            <a id="btnExcelDetail" href="{{ route('material.received.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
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
                <input type="date" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" value="">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
                <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-gray-700 text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">- Pilih Dept -</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">To Dept:</label>
                <select id="toDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">- Pilih Dept -</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-gray-700 mb-1">Ref No:</label>
                <div class="flex gap-1.5">
                    <input type="text" id="refNumberInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer hover:bg-blue-50" placeholder="Click to search and select from PO/PR documents" readonly onclick="openItemPOPRLookup()" title="Click to open PO/PR lookup">
                    <button type="button" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openItemPOPRLookup()" title="Search and select items from PO/PR">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-xs font-semibold text-gray-700">Detail Items</h4>
                <!-- Add Items button removed - modal moved to Ref No search button -->
            </div>
            <div class="overflow-x-auto rounded-lg border border-gray-300 bg-white shadow-sm">
                <table class="w-full text-xs border-collapse">
                    <thead class="bg-gray-50">
                        <tr class="border-b border-gray-300">
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">+</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">X</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">PO No</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">Item Code</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[200px]">Item Name</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[100px]">Brand</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Received Qty</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit Received</th>
                            <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-[150px]">Item Remark</th>
                        </tr>
                    </thead>
                    <tbody id="itemTableBody" class="divide-y divide-gray-200">
                        <!-- Items will be populated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian Remark -->
        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Remark:</label>
            <textarea id="remarkTextarea" placeholder="Enter remark for this document..." class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 resize-none" rows="3"></textarea>
        
        </div>
    </div>
</section>
