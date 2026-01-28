{{-- Material Received - Items Table --}}
<div class="mb-4">
    <div class="flex items-center justify-between mb-2">
        <h4 class="text-xs font-semibold text-gray-700">Detail Items</h4>
        {{-- Add Items button removed - modal moved to Ref No search button --}}
    </div>
    <div class="overflow-x-auto rounded-lg border border-gray-300 bg-white shadow-sm">
        <table class="w-full text-xs border-collapse">
            <thead class="bg-gray-50">
                <tr class="border-b border-gray-300">
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">+</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-12">X</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">PO No</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[120px]">Item Code</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[200px]">Item Name</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap min-w-[100px]">Brand</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Received Qty</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-24">Receive Remain</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap w-20">Unit Received</th>
                    <th class="px-3 py-2.5 text-center font-semibold text-gray-700 whitespace-nowrap min-w-[150px]">Item Remark</th>
                </tr>
            </thead>
            <tbody id="itemTableBody" class="divide-y divide-gray-200">
                {{-- Items will be populated dynamically --}}
            </tbody>
        </table>
    </div>
</div>
