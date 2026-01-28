{{-- Material Received - Table Row Component --}}
<tr class="hover:bg-gray-50 border-b border-gray-100 cursor-pointer transition-colors row-selectable" 
    id="row-{{ $item->TRX_UID }}"
    data-trx-uid="{{ $item->TRX_UID }}" 
    data-docno="{{ $item->DocNo }}"
    data-status="{{ $item->LastDocStatus ?? $item->DataStatus ?? 1 }}"
    data-dept-from="{{ $item->DeptIdFrom ?? '' }}"
    onclick="selectRow(this, '{{ $item->TRX_UID }}')"
    ondblclick="openDetailWithStatusCheck('{{ $item->TRX_UID }}', '{{ $item->DataStatus }}')">
    
    {{-- Actions Column --}}
    <td class="px-2 py-1.5 text-center relative">
        @include('material.received.partials._action-dropdown', ['item' => $item])
    </td>
    
    {{-- Expand Button --}}
    <td class="px-2 py-1.5 text-center">
        <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="toggleDetails(event, this, '{{ $item->TRX_UID }}')">
            <span class="icon-expand">▶</span>
        </button>
    </td>
    
    {{-- Date --}}
    <td class="px-2 py-1.5 text-center text-gray-700">{{ date('d/m/Y', strtotime($item->TRX_Date)) }}</td>
    
    {{-- Doc Series --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden md:table-cell">{{ $item->DocSeriesName ?? 'N/A' }}</td>
    
    {{-- Doc Num --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DocNum ?? '-' }}</td>
    
    {{-- Doc No --}}
    <td class="px-2 py-1.5 text-center">
        <span class="font-semibold text-blue-600">{{ $item->DocNo }}</span>
    </td>
    
    {{-- Doc References --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->RefNumber }}</td>
    
    {{-- Dept From --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptFrom ?? 'N/A' }}</td>
    
    {{-- Dept To --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->DeptTo ?? 'OFFICE' }}</td>
    
    {{-- Remark --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden lg:table-cell">{{ $item->Remarks ?? '' }}</td>
    
    {{-- Created By --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->Operator ?? 'N/A' }}</td>
    
    {{-- Created Date --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->CreatedDate ? date('d/m/Y', strtotime($item->CreatedDate)) : '-' }}</td>
    
    {{-- Payment Due --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->PaymentDue ? date('d/m/Y', strtotime($item->PaymentDue)) : '-' }}</td>
    
    {{-- Vendor --}}
    <td class="px-2 py-1.5 text-center text-gray-700 hidden xl:table-cell">{{ $item->BPName ?? '-' }}</td>
    
    {{-- Status --}}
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
        <span class="status-badge inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusConfig['class'] }} cursor-pointer" 
              onclick="event.stopPropagation(); showTransactionLog('{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
            {{ $statusConfig['text'] }}
        </span>
    </td>
</tr>

{{-- Detail Row (expandable) --}}
<tr class="detail-row" id="detail-{{ $item->TRX_UID }}" style="display: none;">
    <td colspan="15" class="px-0 py-0">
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
