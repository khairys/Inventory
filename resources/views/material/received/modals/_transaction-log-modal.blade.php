{{-- Material Received - Transaction Log Modal --}}
<div id="transactionLogModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in" style="max-height: 70vh; display: flex; flex-direction: column;">
        {{-- Header --}}
        <div class="px-4 py-3 bg-gradient-to-r from-gray-600 to-gray-700 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-white">Here the TRX Log Status :</h3>
                </div>
                <button onclick="closeTransactionLogModal()" class="w-7 h-7 rounded-lg bg-white bg-opacity-20 hover:bg-opacity-30 transition-all duration-200 flex items-center justify-center group">
                    <svg class="w-4 h-4 text-white group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Search Bar --}}
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="logSearchInput" 
                        placeholder="Enter text to search..." 
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        onkeypress="if(event.key === 'Enter') searchTransactionLog()">
                </div>
                <button onclick="searchTransactionLog()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 active:scale-95 transition-all duration-200">
                    Find
                </button>
                <button onclick="clearLogSearch()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 active:scale-95 transition-all duration-200">
                    Clear
                </button>
                <button onclick="closeTransactionLogModal()" class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm font-medium hover:bg-red-600 active:scale-95 transition-all duration-200">
                    Close
                </button>
            </div>
        </div>

        {{-- Table Content --}}
        <div class="flex-1 overflow-hidden px-4 pb-4 pt-3">
            <div class="h-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Action What</th>
                            <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200">Action Date</th>
                            <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200">Action By</th>
                        </tr>
                    </thead>
                    <tbody id="transactionLogBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Loading transaction log...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
