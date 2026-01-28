{{-- Material Received - Filter & Search Section --}}
<section id="filter-section" class="bg-white rounded-xl border border-gray-200 shadow-md flex-shrink-0">
    <div class="border-b border-gray-200 px-3 sm:px-4 py-1.5 bg-gray-50 flex items-center justify-between">
        <h4 class="text-sm font-semibold text-gray-800">Filter & Search</h4>
        <span class="text-xs text-gray-600">Period: <strong class="text-blue-600" id="activePeriodDisplay">{{ $periode ?? date('Ym') }}</strong></span>
    </div>
    <div class="p-2.5 sm:p-3">
        <form method="GET" action="{{ route('material.received.index') }}" class="flex flex-col gap-2">
            {{-- Mobile Filter Inputs --}}
            <div class="md:hidden flex flex-col gap-2">
                <div class="w-full">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No / Ref</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                        <input type="date" name="date_from" value="{{ $dateFrom }}" 
                               class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                        <input type="date" name="date_to" value="{{ $dateTo }}" 
                               class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>
            
            {{-- Desktop Filter Inputs --}}
            <div class="hidden md:flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Search Doc No / Ref</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" 
                           class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            {{-- Mobile Buttons --}}
            @include('material.received.partials._filter-buttons-mobile')
            
            {{-- Desktop Buttons --}}
            @include('material.received.partials._filter-buttons-desktop')
        </form>
    </div>
</section>
