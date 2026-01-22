<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Issued - IM MEI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset("css/global.css") }}">
    <link rel="stylesheet" href="{{ asset("css/material-issued.css") }}?v={{ time() }}">
    
    <!-- Konfigurasi Routes untuk JavaScript -->
    <script>
        window.APP_ROUTES = {
            materialIssuedIndex: '{{ route("material.issued.index") }}',
            materialIssuedExport: '{{ route("material.issued.export") }}',
            materialIssuedExportDetail: '/material/issued/export-detail',
            materialIssuedDepartments: '/material/issued/departments',
            materialIssuedShipTo: '/material/issued/shipto',
            materialIssuedVehicles: '/material/issued/vehicles',
            materialIssuedDrivers: '/material/issued/drivers',
            materialIssuedStockRM: '/material/issued/stock-rm',
            materialIssuedDetailItems: '/material/issued/detail-items',
            materialIssuedShow: '/material/issued',
            materialIssuedGenerateDocNo: '/material/issued/generate-docno'
        };
        
        // Data User Session
        window.APP_USER = {
            deptId: '{{ $user["DeptId"] ?? "" }}',
            deptName: '{{ $user["Department"] ?? "" }}',
            userName: '{{ $user["NamaUser"] ?? "" }}'
        };
    </script>
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">
    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include("components.sidebar")

        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            {{-- Header Section --}}
            @include("material.issued.sections.header")

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">

            {{-- Filter & Search Section --}}
            @include("material.issued.sections.filter-search")

            {{-- Table List Section --}}
            @include("material.issued.sections.table-list")

            {{-- Detail View Section (Modal) --}}
            @include("material.issued.sections.detail-view")
            
            </div>
            
            @include("components.footer")
        </main>
    </div>

    {{-- Modal Components (only for list view) --}}
    @include("material.issued.modals.alert-modal")

    <!-- JavaScript -->
    <script src="{{ asset("js/material-issued.js") }}?v={{ time() }}"></script>
</body>
</html>
