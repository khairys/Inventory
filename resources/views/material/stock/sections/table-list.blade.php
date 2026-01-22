<!-- Table Card -->
<section id="view-list" class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable" style="position: relative;">
    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between flex-shrink-0">
        <h4 class="text-sm font-semibold text-gray-800">Stock Monitoring List</h4>
        <span class="text-xs text-gray-600 font-medium" id="entryCount">Loading...</span>
    </div>

    @if(isset($error))
        <div class="mx-3 my-2 px-3 py-2 bg-red-50 border border-red-200 rounded">
            <p class="text-xs text-red-700"><strong>Error:</strong> {{ $error }}</p>
        </div>
    @endif

    <!-- Modern Loading Overlay -->
    <div class="loading-overlay hidden" id="loadingOverlay" style="position: absolute; inset: 0; z-index: 1000;">
        <svg class="animate-spin h-12 w-12 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="mt-4 text-sm text-gray-700 font-medium">Loading stock data...</p>
    </div>
    
    <div class="table-wrapper-scroll">
        <table class="w-full text-xs">
            <thead class="bg-gray-100 sticky top-0 z-10">
                <tr>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 40px;">List</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 120px;">Item Code</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 250px;">Item Name</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 60px;">Unit</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="min-width: 100px;">Category</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">Item Price</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">Last PO</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;" id="headerEndUntil">End Until: {{ date('d-M-y', strtotime($dateFrom)) }}</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;" id="headerEndFor">End For: {{ date('d-M-y', strtotime($dateTo)) }}</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 120px;">Subtotal</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 100px;">PPN (11%)</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 120px;">Total</th>
                </tr>
            </thead>
            <tbody id="tableBody" class="divide-y divide-gray-100">
                <tr>
                    <td colspan="12" class="px-2 py-12 text-center text-gray-400">
                        <div class="text-sm">Loading data...</div>
                    </td>
                </tr>
            </tbody>
            <tfoot class="bg-gradient-to-r from-blue-900 to-blue-700 sticky bottom-0 z-10">
                <tr>
                    <td colspan="9" class="px-2 py-2 text-center text-white font-bold text-xs">Grand Total:</td>
                    <td class="px-2 py-2 text-center text-yellow-300 font-bold text-xs" id="footerSubtotal">0.00</td>
                    <td class="px-2 py-2 text-center text-yellow-300 font-bold text-xs" id="footerPPN">0.00</td>
                    <td class="px-2 py-2 text-center text-green-300 font-bold text-sm" id="footerTotal">0.00</td>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
