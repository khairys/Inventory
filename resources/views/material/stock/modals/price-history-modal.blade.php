<!-- Price History Modal -->
<div id="priceHistoryModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[90vh] flex flex-col">
        <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-green-600 to-green-700 rounded-t-xl flex items-center justify-between">
            <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Price History
            </h3>
            <button type="button" onclick="closePriceHistoryModal()" class="text-white hover:text-gray-200 text-2xl font-bold w-8 h-8 flex items-center justify-center rounded hover:bg-white hover:bg-opacity-20 transition-all">&times;</button>
        </div>
        <div class="p-3 flex-1 overflow-hidden flex flex-col">
            <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg justify-end">
                <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closePriceHistoryModal()">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Close
                </button>
            </div>
            <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                <table class="w-full text-xs">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">#</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">PO No</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">PO Date</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Vendor</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Quantity</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Price</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Total</th>
                        </tr>
                    </thead>
                    <tbody id="priceHistoryTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                <div class="text-sm">Loading price history data...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
