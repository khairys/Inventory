{{-- Halaman Empty Module - Template untuk modul yang belum diimplementasi --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $moduleTitle ?? 'Module' }} - IM MEI</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-50 to-blue-50">

    <div class="lg:p-4 p-0 min-h-screen flex flex-col lg:flex-row gap-0 lg:gap-4 lg:h-screen">
        
        @include('components.sidebar')

        <!-- Main content -->
        <main class="flex-1 flex flex-col gap-2 sm:gap-3 lg:gap-1 pt-16 lg:pt-0 px-2 sm:px-3 lg:px-0 pb-2 sm:pb-3 lg:pb-0 overflow-y-auto">
            
            <!-- Header -->
            <header class="bg-white rounded-xl border border-gray-200 px-3 sm:px-4 py-2 shadow-md flex-shrink-0">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-base font-semibold text-gray-800 page-title">
                            {{ $moduleTitle ?? 'Module' }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            @if(isset($moduleInitial))
                                {{ $moduleInitial }} • 
                            @endif
                            Module ID: {{ $moduleId ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="text-sm font-semibold text-gray-800">{{ session('user')['NamaUser'] ?? 'User' }}</span>
                        </div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xs sm:text-sm font-semibold shadow-md">
                            {{ strtoupper(substr(session('user')['NamaUser'] ?? 'US', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="flex-1 bg-white rounded-xl border border-gray-200 shadow-md p-6 sm:p-8 lg:p-12">
                <div class="flex flex-col items-center justify-center h-full text-center">
                    <div class="max-w-md">
                        <div class="text-7xl font-bold text-gray-300 mb-6">XX</div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">Module Under Construction</h2>
                        <p class="text-gray-600 mb-4">
                            Page masih dalam tahap pengembangan. Silakan kembali nanti atau hubungi administrator untuk informasi lebih lanjut.
                        </p>

                    </div>
                </div>
            </div>

        </main>
    </div>

    @include('components.logout-modal')

    <script src="{{ asset('js/global.js') }}"></script>

</body>
</html>
