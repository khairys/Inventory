<div id="view-list" class="flex flex-col gap-2 flex-1" style="min-height: 0;">
<!-- Bagian Tabel Data -->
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
                <tr class="hover:bg-gray-50 border-b border-gray-100 cursor-pointer transition-colors row-selectable" 
                    id="row-{{ $item->TRX_UID }}"
                    data-trx-uid="{{ $item->TRX_UID }}" 
                    data-docno="{{ $item->DocNo }}"
                    data-status="{{ $item->DataStatus }}"
                    onclick="selectRow('{{ $item->TRX_UID }}', '{{ $item->DocNo }}', '{{ $item->DataStatus }}')"
                    ondblclick="window.location.href='/material/received/{{ $item->TRX_UID }}/edit'">>
                    <td class="px-2 py-1.5 text-center">
                        <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="event.stopPropagation(); toggleDetails('{{ $item->TRX_UID }}')">
                            <span class="icon-expand">▶</span>
                        </button>
                    </td>
                    <td class="px-2 py-1.5 text-center text-gray-700">{{ date('d/m/Y', strtotime($item->TRX_Date)) }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden md:table-cell">{{ $item->DocSeriesName ?? 'N/A' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DocNum ?? '-' }}</td>
                    <td class="px-2 py-1.5 text-center">
                        <span class="font-semibold text-blue-600">{{ $item->DocNo }}</span>
                    </td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->RefNumber }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptFrom ?? 'N/A' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptTo ?? 'OFFICE' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->Remarks ?? '' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->Operator ?? 'N/A' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->CreatedDate ? date('d/m/Y', strtotime($item->CreatedDate)) : '-' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->PaymentDue ? date('d/m/Y', strtotime($item->PaymentDue)) : '-' }}</td>
                    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->BPName ?? '-' }}</td>
                    <td class="px-2 py-1.5 text-center">
                        @php
                            $statusText = $item->DataStatus ?? 'Unknown';
                            
                            // Map status berdasarkan LastDocStatus (berdasarkan data database)
                            // 1 = Open Data (hijau), 3 = Dept Verified (biru)
                            if ($item->LastDocStatus == 1) {
                                $statusConfig = ['class' => 'bg-green-100 text-green-800 border-green-200', 'text' => 'Open Data'];
                            } elseif ($item->LastDocStatus == 3) {
                                $statusConfig = ['class' => 'bg-blue-100 text-blue-800 border-blue-200', 'text' => 'Dept Verified'];
                            } else {
                                // Fallback untuk status lain yang tidak diketahui
                                $statusConfig = ['class' => 'bg-gray-100 text-gray-800 border-gray-200', 'text' => $statusText];
                            }
                        @endphp
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusConfig['class'] }}">
                            {{ $statusConfig['text'] }}
                        </span>
                    </td>
                </tr>
                <tr class="detail-row" id="detail-{{ $item->TRX_UID }}" style="display: none;">
                    <td colspan="14" class="px-0 py-0">
                        <div class="detail-container bg-gray-50 px-2 py-2 border-t border-gray-200">
                            <div class="loading-spinner flex flex-col items-center justify-center py-4">
                                <svg class="animate-spin h-8 w-8 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <p class="mt-2 text-xs text-gray-600 font-medium">Loading details...</p>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-12">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-600 font-medium text-base mb-2">No Material Received</p>
                            <p class="text-gray-400 text-sm">No data found for period <strong class="text-blue-600">{{ $periode }}</strong> ({{ $periodeName }})</p>
                            <p class="text-gray-400 text-xs mt-2">Try selecting a different period or date range</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
</div>
