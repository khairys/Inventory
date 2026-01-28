{{-- Material Received - Empty Table State --}}
<tr>
    <td colspan="15" class="text-center py-12">
        <div class="flex flex-col items-center">
            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <p class="text-gray-600 font-medium text-base mb-2">No Material Received</p>
            <p class="text-gray-400 text-sm">No data found for period <strong class="text-blue-600">{{ $periode }}</strong> ({{ $periodeName ?? '' }})</p>
            <p class="text-gray-400 text-xs mt-2">Try selecting a different period or date range</p>
        </div>
    </td>
</tr>
