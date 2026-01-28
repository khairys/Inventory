{{-- Material Received - Action Dropdown Component --}}
<div class="action-dropdown-container inline-block">
    <button class="action-btn w-6 h-6 flex items-center justify-center text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors mx-auto" onclick="event.stopPropagation(); toggleActionDropdown(this, '{{ $item->TRX_UID }}')" title="Actions">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
        </svg>
    </button>
    <div class="action-dropdown hidden absolute left-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50" onclick="event.stopPropagation()">
        <div class="py-1">
            {{-- App CEO --}}
            <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('appCEO', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    AppCEO
                </span>
            </a>
            
            {{-- Open Doc --}}
            <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('openDoc', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Open Doc
                </span>
            </a>
            
            {{-- Cancel --}}
            <a href="#" class="block px-4 py-2 text-xs text-red-600 hover:bg-red-50 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('cancel', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Cancel
                </span>
            </a>
            
            {{-- App Dept --}}
            <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('appDept', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    AppDept
                </span>
            </a>
            
            {{-- Approve Inter-Warehouse (conditional) --}}
            @if(isset($item->DeptIdFrom) && !empty($item->DeptIdFrom) && $item->LastDocStatus == 1)
            <a href="#" class="block px-4 py-2 text-xs text-green-600 hover:bg-green-50 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('approve', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Approve
                </span>
            </a>
            @endif
            
            {{-- Print --}}
            <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors" onclick="event.preventDefault(); event.stopPropagation(); handleAction('print', '{{ $item->TRX_UID }}', '{{ $item->DocNo }}')">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Print
                </span>
            </a>
        </div>
    </div>
</div>
