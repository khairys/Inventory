{{-- Material Received - Routes Configuration --}}
<script>
    window.APP_ROUTES = {
        materialReceivedIndex: '{{ route("material.received.index") }}',
        materialReceivedShow: '{{ route("material.received.show", ["docNo" => "__ID__"]) }}'.replace('/__ID__', ''),
        materialReceivedDetails: '{{ route("material.received.details", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
        materialReceivedUpdateDetails: '{{ route("material.received.update-details") }}',
        materialReceivedExport: '{{ route("material.received.export") }}',
        materialReceivedDepartments: '{{ route("material.received.departments") }}',
        materialReceivedDocumentSeries: '{{ route("material.received.document-series") }}',
        materialReceivedSearchItems: '{{ route("material.received.search-items") }}',
        materialReceivedGenerateDocNo: '{{ route("material.received.generate-docno") }}',
        materialReceivedGetNextRefNumber: '{{ route("material.received.get-next-refnumber") }}',
        materialReceivedSuppliers: '{{ route("material.received.suppliers") }}',
        materialReceivedGetItemPOPR: '{{ route("material.received.get-item-popr") }}',
        materialReceivedPeriods: '{{ route("material.received.periods") }}',
        materialReceivedSavePeriod: '{{ route("material.received.save-period") }}',
        materialReceivedStore: '{{ route("material.received.store") }}',
        materialReceivedUpdate: '{{ route("material.received.update", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
        materialReceivedDestroy: '{{ route("material.received.destroy", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
        materialReceivedTransactionLog: '{{ route("material.received.transaction-log", ["trxUid" => "__ID__"]) }}',
        materialReceivedActionPrint: '{{ route("material.received.action.print", ["trxUid" => "__TRXUID__"]) }}',
        materialReceivedActionAppDept: '{{ route("material.received.action.app-dept", ["trxUid" => "__TRXUID__"]) }}',
        // Dynamic Actions & Approval Routes
        materialReceivedAvailableActions: '{{ route("material.received.available-actions") }}',
        materialReceivedApprove: '{{ route("material.received.approve", ["trxUid" => "__TRXUID__"]) }}',
        materialReceivedApprovalHistory: '{{ route("material.received.approval-history", ["trxUid" => "__TRXUID__"]) }}'
    };
    
    // Data dari server
    window.APP_DATA = {
        periode: {{ $periode ?? 'null' }},
        currentPeriode: '{{ $periode ?? date("Ym") }}'
    };
</script>
