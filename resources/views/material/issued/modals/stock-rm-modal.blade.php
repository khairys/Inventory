    <!-- Modal Stock RM Lookup -->
    <div id="stockRMModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-[95vw] max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg> 
                    Stock RM Selection
                </h3>
                <p class="text-xs text-gray-300 mt-1">
                    <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    Items showing "Unlimited" are catalog items not yet tracked in physical stock
                </p>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="stockRMSearch" placeholder="Enter text to search..." class="flex-1 min-w-[200px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterStockRM()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearStockRMSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="selectAllStockRM()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Choice All
                    </button>
                </div>
                <!-- Wrapper with horizontal scroll -->
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg" style="overflow-x: auto; overflow-y: auto;">
                    <table id="stockRMTable" class="text-xs" style="width: max-content; min-width: 100%;">
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 60px;">Choice</th>
                                <th onclick="sortStockRMTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Item Code â–²â–¼</th>
                                <th onclick="sortStockRMTable(2)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 250px;">Item Name â–²â–¼</th>
                                <th onclick="sortStockRMTable(3)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Brand â–²â–¼</th>
                                <th onclick="sortStockRMTable(4)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 100px;">Stock Pack â–²â–¼</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Unit Pack</th>
                                <th onclick="sortStockRMTable(6)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap border border-gray-300" style="min-width: 120px;">Stock Content â–²â–¼</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Unit Content</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 80px;">Uom Pack</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Uom Content</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Item Group</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 100px;">Item Type</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap border border-gray-300" style="min-width: 300px;">Line UID</th>
                            </tr>
                        </thead>
                        <tbody id="stockRMTableBody" class="divide-y divide-gray-100">
                            <!-- Stock RM data will be loaded from backend API -->
                            <tr>
                                <td colspan="13" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading stock data...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Footer with stock summary and buttons -->
                <div class="border-t border-gray-200 px-3 py-2 bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-2 mb-2">
                        <div class="flex gap-4 text-xs">
                            <span class="font-medium text-gray-700">Total Stock Pack: <strong id="totalStockPack" class="text-blue-600">0.00</strong></span>
                            <span class="font-medium text-gray-700">Total Stock Content: <strong id="totalStockContent" class="text-blue-600">0.00</strong></span>
                        </div>
                        <span id="stockRMSelectedCount" class="text-xs font-medium text-gray-700">Selected: <strong class="text-blue-500">0</strong> items</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5 justify-end">
                        <button class="px-4 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 font-semibold text-xs transition-colors flex items-center gap-1 shadow-sm" onclick="addSelectedStockRM()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> OK
                        </button>
                        <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors flex items-center gap-1 shadow-sm" onclick="exportStockRMToExcel()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> To Excel
                        </button>
                        <button class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-xs font-medium transition-colors flex items-center gap-1" onclick="showAttachmentInfo()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> Attachment
                        </button>
                        <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeStockRMLookup()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Item -->
