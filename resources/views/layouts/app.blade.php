<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        <!-- Alpine.js (Required for Sidebar) -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-black text-gray-300" x-data="{ sidebarOpen: false }">
        <div class="flex h-screen overflow-hidden bg-black">
            
            <!-- Sidebar Component -->
            <x-sidebar />

            <!-- Main Content Column -->
            <div class="flex flex-col flex-1 w-0 overflow-hidden">
                
                <!-- Navbar Component -->
                <x-navbar />

                <!-- Main Scrollable Area -->
                <main class="flex-1 relative overflow-y-auto focus:outline-none">
                    
                    <!-- Page Heading -->
                    @isset($header)
                        <header class="bg-gray-900 shadow border-b border-gray-800">
                            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <div class="py-6">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 fade-in">
                            
                            <!-- Toast Notifications -->
                            <x-toast />
                            
                            @if($errors->any())
                                <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded relative mb-6 shadow-lg" role="alert">
                                    <ul class="list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Page Content -->
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-80 z-40 lg:hidden" x-cloak></div>
    </body>
</html>
