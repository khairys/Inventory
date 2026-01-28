{{-- Material Received - Form Fields --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mb-4">
    <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Doc No:</label>
        <input type="text" id="docNoInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-100 text-gray-700 text-xs cursor-not-allowed" value="" disabled readonly>
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Doc Date:</label>
        <input type="date" id="docDateInput" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500" value="">
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">From Dept:</label>
        <select id="fromDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-gray-700 text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            <option value="">- Pilih Dept -</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">To Dept:</label>
        <select id="toDeptSelect" class="w-full px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            <option value="">- Pilih Dept -</option>
        </select>
    </div>

    <div class="lg:col-span-2">
        <label class="block text-xs font-medium text-gray-700 mb-1">Ref No:</label>
        <div class="flex gap-1.5">
            <input type="text" id="refNumberInput" class="flex-1 px-2 py-1.5 border border-gray-300 rounded bg-white text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer hover:bg-blue-50" placeholder="Click to search and select from PO/PR documents" readonly onclick="openItemPOPRLookup()" title="Click to open PO/PR lookup">
            <button type="button" class="px-2.5 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-xs" onclick="openItemPOPRLookup()" title="Search and select items from PO/PR">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </div>
    </div>
</div>
