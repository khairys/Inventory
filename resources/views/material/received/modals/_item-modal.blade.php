{{-- Material Received - Item Modal --}}
<div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
        <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
            <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Item Selection for Received
            </h3>
        </div>
        <div class="p-3 flex-1 overflow-hidden flex flex-col">
            <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                <input type="text" id="itemSearch" placeholder="Search item code or name..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                <button class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="searchItems()">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                    Find
                </button>
                <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeItemModal()">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close
                </button>
            </div>
            <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                <table class="w-full text-xs">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Code</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Item Name</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Brand</th>
                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Unit</th>
                        </tr>
                    </thead>
                    <tbody id="itemModalBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-400">Search for items...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
