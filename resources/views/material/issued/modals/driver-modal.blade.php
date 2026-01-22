    <!-- Modal Driver -->
    <div id="driverModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-3 sm:px-4 py-2 border-b border-gray-300 bg-gradient-to-r from-gray-600 to-gray-700 rounded-t-xl">
                <h3 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Driver Selection</h3>
            </div>
            <div class="p-3 flex-1 overflow-hidden flex flex-col">
                <div class="flex flex-wrap gap-1.5 mb-3 p-2 bg-gray-50 rounded-lg">
                    <input type="text" id="driverSearch" placeholder="Search driver..." class="flex-1 min-w-[180px] px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <button class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs font-medium transition-colors shadow-sm flex items-center gap-1" onclick="filterDrivers()">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Find
                    </button>
                    <button class="px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-50 text-xs font-medium text-gray-700 transition-colors" onclick="clearDriverSearch()">Clear</button>
                    <button class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1" onclick="closeDriverLookup()"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Close</button>
                </div>
                <div class="flex-1 overflow-auto border border-gray-200 rounded-lg">
                    <table id="driverTable" class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th onclick="sortDriverTable(0)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Driver ID â–²â–¼</th>
                                <th onclick="sortDriverTable(1)" class="px-2 py-2 text-center font-semibold text-gray-700 cursor-pointer hover:bg-gray-200 transition-colors whitespace-nowrap">Driver Name â–²â–¼</th>
                            </tr>
                        </thead>
                        <tbody id="driverTableBody" class="divide-y divide-gray-100">
                            <!-- Driver data will be loaded from backend API -->
                            <tr>
                                <td colspan="2" class="px-4 py-8 text-center text-gray-400">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Loading drivers...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Stock RM Lookup -->
