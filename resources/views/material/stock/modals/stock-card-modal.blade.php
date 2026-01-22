<!-- Stock Card Modal -->
<div id="stockCardModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col">
        <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-xl flex items-center justify-between">
            <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Stock Card
            </h3>
            <button type="button" onclick="closeStockCardModal()" class="text-white hover:text-gray-200 text-2xl font-bold w-8 h-8 flex items-center justify-center rounded hover:bg-white hover:bg-opacity-20 transition-all">&times;</button>
        </div>
        <div class="p-3 flex-1 overflow-hidden flex flex-col">
            <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                <input type="text" id="stockCardSearch" placeholder="Search by description..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeStockCardModal()">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Close
                </button>
            </div>
            <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                <table class="w-full text-xs">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">#</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Tanggal</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700 whitespace-nowrap">Keterangan</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Qty Masuk</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Qty Keluar</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Saldo</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Harga</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Total</th>
                        </tr>
                    </thead>
                    <tbody id="stockCardTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                                <div class="text-sm">Loading stock card data...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
