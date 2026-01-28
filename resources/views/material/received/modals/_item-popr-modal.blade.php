{{-- Material Received - Item POPR Selection Modal --}}
<div id="itemPOPRModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-7xl max-h-[90vh] flex flex-col">
        <div class="px-4 py-3 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    Item PO/PR Selection
                </h3>
                <button onclick="closeItemPOPRLookup()" class="text-white hover:text-gray-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        <div class="p-3 flex-1 overflow-hidden flex flex-col">
            <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                <input type="text" id="itemPOPRSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterItemPOPR()">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                </button>
                <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearItemPOPRSearch()">Clear</button>
                <button id="btnToggleSelectAllItemPOPR" class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="toggleSelectAllItemPOPR()">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> <span id="btnToggleSelectAllItemPOPRText">Choice All</span>
                </button>
            </div>
            <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                <table id="itemPOPRTable" class="text-xs" style="width: max-content; min-width: 100%;">
                    <thead class="bg-gray-100 sticky top-0 z-[1]">
                        <tr>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 60px;">Select</th>
                            <th onclick="sortItemPOPRTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Item Code ▲▼</th>
                            <th onclick="sortItemPOPRTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 250px;">Item Name ▲▼</th>
                            <th onclick="sortItemPOPRTable(3)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Brand ▲▼</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Add Spec</th>
                            <th onclick="sortItemPOPRTable(5)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Qty PO ▲▼</th>
                            <th onclick="sortItemPOPRTable(6)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Qty Received ▲▼</th>
                            <th onclick="sortItemPOPRTable(7)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Outstanding ▲▼</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Unit</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Vendor</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Doc Purchase</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 150px;">Item Remarks</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Currency</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Price</th>
                        </tr>
                    </thead>
                    <tbody id="itemPOPRTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="14" class="px-4 py-8 text-center text-gray-400">
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Loading item data...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="border-t border-gray-200 px-3 py-2 bg-gray-50 mt-2">
                <div class="flex justify-between items-center mb-2">
                    <span id="itemPOPRSelectedCount" class="text-xs font-medium text-gray-700">Selected: <strong class="text-blue-500">0</strong> items</span>
                </div>
                <div class="flex flex-wrap gap-1.5 justify-end">
                    <button class="px-4 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 font-semibold text-xs transition-colors flex items-center gap-1 shadow-sm" onclick="addSelectedItemPOPR()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK
                    </button>
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm" onclick="exportItemPOPRToExcel()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                    </button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeItemPOPRLookup()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
