<!-- Stock Card Modal -->
<div id="stockCardModal" class="modal-overlay" style="display: none;">
    <div class="modal-container modal-xl">
        <div class="modal-header">
            <h3 class="text-base font-bold text-gray-800">Stock Card</h3>
            <button type="button" onclick="closeStockCardModal()" class="close-btn">&times;</button>
        </div>
        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
            <div class="mb-3 flex flex-col sm:flex-row gap-2">
                <input type="text" id="stockCardSearch" placeholder="Search by description..." class="border border-gray-300 rounded px-3 py-2 text-sm flex-1">
            </div>
            <div class="border border-gray-200 rounded overflow-hidden">
                <table class="w-full text-xs">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">#</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700">Tanggal</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700">Keterangan</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Qty Masuk</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Qty Keluar</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Saldo</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Harga</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Total</th>
                        </tr>
                    </thead>
                    <tbody id="stockCardTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="8" class="px-2 py-8 text-center text-gray-400">
                                <div class="text-sm">Loading stock card data...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" onclick="closeStockCardModal()" class="btn-secondary">Close</button>
        </div>
    </div>
</div>
