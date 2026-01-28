{{-- Material Received - Data Table Section --}}
<section class="bg-white rounded-xl border border-gray-200 shadow-md flex-1 content-section-scrollable">
    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between flex-shrink-0">
        <h4 class="text-sm font-semibold text-gray-800">Item Received List</h4>
        <div class="flex items-center gap-2">
            <span class="text-xs text-gray-600">Period: <strong class="text-blue-600">{{ $periode }}</strong></span>
            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">{{ count($receivedItems) }} Records</span>
        </div>
    </div>
    <div class="table-wrapper-scroll">
        <table class="w-full text-xs">
            <thead class="bg-gray-100 sticky top-0 z-10">
                <tr>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 50px;">Actions</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 40px;"></th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Date</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Doc Series</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Doc Num</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Doc References</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Remark</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Created By</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Created Date</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Payment Due</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Vendor</th>
                    <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($receivedItems as $item)
                    @include('material.received.partials._table-row', ['item' => $item])
                @empty
                    @include('material.received.partials._table-empty')
                @endforelse
            </tbody>
        </table>
    </div>
</section>
