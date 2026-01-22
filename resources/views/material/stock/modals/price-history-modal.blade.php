<!-- Price History Modal -->
<div id="priceHistoryModal" class="modal-overlay" style="display: none;">
    <div class="modal-container modal-xl">
        <div class="modal-header">
            <h3 class="text-base font-bold text-gray-800">Price History</h3>
            <button type="button" onclick="closePriceHistoryModal()" class="close-btn">&times;</button>
        </div>
        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
            <div class="border border-gray-200 rounded overflow-hidden">
                <table class="w-full text-xs">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">#</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700">PO No</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700">PO Date</th>
                            <th class="px-2 py-2 text-left font-semibold text-gray-700">Vendor</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Quantity</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Price</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700">Total</th>
                        </tr>
                    </thead>
                    <tbody id="priceHistoryTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="7" class="px-2 py-8 text-center text-gray-400">
                                <div class="text-sm">Loading price history data...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" onclick="closePriceHistoryModal()" class="btn-secondary">Close</button>
        </div>
    </div>
</div>
