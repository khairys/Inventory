                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 sticky top-0 z-[1]">
                            <tr>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 35px;">*</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap" style="width: 30px;"></th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Date</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Document Series</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Doc No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden md:table-cell">Reff No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept From</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden lg:table-cell">Dept To</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Vehicle No</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Driver</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Ship To</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Plant Location</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap hidden xl:table-cell">Remark</th>
                                <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($documents as $doc)
                            <tr class="hover:bg-gray-50 transition-colors cursor-pointer row-selectable" 
                                id="row-{{ $doc->TRX_UID }}" 
                                data-docno="{{ $doc->DocNo }}" 
                                data-trxuid="{{ $doc->TRX_UID }}"
                                data-status="{{ $doc->DataStatus }}"
                                onclick="selectRow('{{ $doc->TRX_UID }}', '{{ $doc->DocNo }}', '{{ $doc->DataStatus }}')">
                                <td class="px-2 py-1.5 text-center"><input type="checkbox" onclick="event.stopPropagation()" class="rounded border-gray-300"></td>
                                <td class="px-2 py-1.5 text-center">
                                    <button class="w-5 h-5 flex items-center justify-center text-gray-600 hover:text-blue-600 transition-colors mx-auto" onclick="event.stopPropagation(); toggleDetail(event, '{{ $doc->TRX_UID }}')" title="Show/Hide Details">
                                        <span class="icon-expand">â–¶</span>
                                    </button>
                                </td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ date('d/m/Y', strtotime($doc->TRX_Date)) }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden lg:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->DocSeriesName }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center font-medium text-blue-600 cursor-pointer hover:text-blue-800 hover:underline" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->DocNo }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden md:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->ReffNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-700 hidden lg:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->DeptFrom ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-700 hidden lg:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->DeptTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->VehicleNo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->DriverName ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->ShipTo ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->Location ?? 'SKI' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center text-gray-600 hidden xl:table-cell cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">{{ $doc->Remarks ?? '' }}</td>
                                <td class="px-2 py-1.5 whitespace-nowrap text-center cursor-pointer" ondblclick="window.location.href='/material/issued/{{ $doc->TRX_UID }}/edit'">
                                    @if($doc->DataStatus == 'Open Data')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-green-100 text-green-800 border-green-200">{{ $doc->DataStatus }}</span>
                                    @elseif($doc->DataStatus == 'Draft')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-yellow-100 text-yellow-800 border-yellow-200">{{ $doc->DataStatus }}</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border bg-gray-100 text-gray-800 border-gray-200">{{ $doc->DataStatus }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="detail-row" id="detail-{{ $doc->TRX_UID }}" style="display: none;">
                                <td colspan="14" class="px-0 py-0 bg-gray-50 border-t border-gray-200">
                                    <div class="detail-container px-3 py-3">
                                        <div class="loading-detail flex flex-col items-center justify-center py-6">
                                            <svg class="animate-spin h-8 w-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <p class="mt-2 text-xs text-gray-500 font-medium">Loading details...</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="14" class="px-4 py-12 text-center text-gray-400">
                                    <div class="text-sm">No data available</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="border-t border-gray-200 px-4 py-3 bg-gray-50 flex-shrink-0">
                    <span class="text-sm text-gray-600">Showing {{ count($documents ?? []) }} entries</span>
                </div>
            </section>

            <!-- TAMPILAN DETAIL -->
            <section id="view-detail" class="bg-white rounded-xl border border-gray-200 shadow-lg flex-1 flex flex-col overflow-hidden" style="display: none;">
                <!-- Toolbar -->
                <div class="border-b border-gray-200 px-2 sm:px-4 py-2 bg-gray-50 flex-shrink-0">
                    <!-- MOBILE (<768px): Layout vertikal dengan grid -->
                    <div class="md:hidden grid grid-cols-2 gap-2">
                        <!-- Row 1: Back & To Excel -->
                        <button class="px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1" onclick="handleBack()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> <span>Back</span>
                        </button>
                        @if(can_perform_action(84, 'Print'))
                        <a id="btnExcelDetailMobile" href="{{ route('material.issued.export', ['search' => $search ?? '', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                           class="px-3 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 hover:border-emerald-300 text-xs font-medium transition-all duration-300 flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span>To Excel</span>
                        </a>
                        @else
                        <button class="px-3 py-2 bg-gray-100 border border-gray-300 text-gray-400 rounded-lg cursor-not-allowed text-xs font-medium flex items-center justify-center gap-1" disabled>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> <span>Export</span>
                        </button>
                        @endif
                        
