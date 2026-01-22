<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Monitoring Stock - IM MEI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-stock.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 lg:overflow-y-auto">
            
            <!-- Header Section -->
            @include('material.stock.sections.header')

            <div class="flex flex-col gap-2 flex-1" style="min-height: 0;">

                <!-- Filter & Search Section -->
                @include('material.stock.sections.filter-search')
                
                <!-- Table List Section -->
                @include('material.stock.sections.table-list')

            </div>
        </main>

    </div>
    
    <!-- Stock Card Modal -->
    @include('material.stock.modals.stock-card-modal')
    
    <!-- Price History Modal -->
    @include('material.stock.modals.price-history-modal')
    
    <!-- Modal Not Permitted -->
    @include('components.modal-not-permitted')
    
    <!-- JavaScript -->
    <script>
        // Define routes for JavaScript
        window.stockDataRoute = '{{ route('material.stock.data') }}';
        window.stockCardRoute = '{{ route('material.stock.stock-card') }}';
        window.priceHistoryRoute = '{{ route('material.stock.price-history') }}';
    </script>
    <script src="{{ asset('js/material-stock/main.js') }}"></script>

</body>
</html>
