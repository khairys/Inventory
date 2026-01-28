{{-- 
    Material Received - Main Index View (Modular Version)
    This file uses @include directives to load separate component files
    for better maintainability and organization.
    
    Original: received.blade.php (1483 lines)
    Refactored: Modular structure with separated components
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Received - IM MEI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Pra-koneksi ke CDN -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
    <!-- Material Received Modular CSS -->
    <link rel="stylesheet" href="{{ asset('css/material-received/base.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/material-received/dropdown.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/material-received/modal.css') }}?v={{ time() }}">
    
    <!-- Konfigurasi Routes dan Data untuk JavaScript -->
    @include('material.received.partials._routes-config')
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <!-- Wrapper -->
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <!-- Main content -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            {{-- Header Section --}}
            @include('material.received.partials._header')

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">
                
                {{-- Filter & Search Section --}}
                @include('material.received.partials._filter-section')

                {{-- List View Wrapper --}}
                <div id="view-list" class="flex flex-col gap-2 flex-1" style="min-height: 0;">
                    {{-- Data Table Section --}}
                    @include('material.received.partials._data-table')
                </div>
                {{-- End List View Wrapper --}}

                {{-- Detail/Edit Form View --}}
                @include('material.received.partials._detail-form')

            </div>

            @include('components.footer')

        </main>
    </div>

    {{-- Modals --}}
    @include('material.received.modals._item-popr-modal')
    @include('material.received.modals._item-modal')
    @include('material.received.modals._supplier-modal')
    @include('material.received.modals._item-lookup-modal')
    @include('material.received.modals._confirm-modal')
    @include('material.received.modals._alert-modal')
    @include('material.received.modals._period-modal')
    @include('material.received.modals._transaction-log-modal')

    <!-- Material Received Modular JavaScript -->
    <script src="{{ asset('js/material-received/core.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/document-series.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/table-handlers.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/form-handlers.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/modal-item-popr.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/modal-period.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/modal-supplier.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/modal-item-lookup.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/modal-transaction-log.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/modal-item-edit.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/material-received/main.js') }}?v={{ time() }}"></script>
    
    {{-- Inline Scripts --}}
    @include('material.received.partials._scripts')
    
    {{-- Modal Not Permitted --}}
    @include('components.modal-not-permitted')

</body>
</html>
