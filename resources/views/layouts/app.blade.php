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
    </head>
    <body class="font-sans antialiased bg-black text-gray-300">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside class="w-64 bg-gray-900 border-r border-gray-800 fixed h-full overflow-y-auto">
                <div class="p-6">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-white">FixiTicketz</a>
                </div>
                <nav class="mt-6">
                    <a href="{{ route('dashboard') }}" class="block py-2 px-6 hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-blue-400' : '' }}">Dashboard</a>
                    <a href="{{ route('tickets.index') }}" class="block py-2 px-6 hover:bg-gray-800 {{ request()->routeIs('tickets.*') ? 'bg-gray-800 text-blue-400' : '' }}">Tickets</a>
                    
                    @if(auth()->user()->isAdmin())
                        <div class="mt-6 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Admin</div>
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-blue-400' : '' }}">Admin Dashboard</a>
                        <a href="{{ route('admin.categories.index') }}" class="block py-2 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 text-blue-400' : '' }}">Categories</a>
                        <a href="{{ route('admin.users.index') }}" class="block py-2 px-6 hover:bg-gray-800 {{ request()->routeIs('admin.users.*') ? 'bg-gray-800 text-blue-400' : '' }}">Users</a>
                    @endif
                </nav>
                
                <!-- User Dropdown (Simplified) -->
                <div class="absolute bottom-0 w-64 p-4 bg-gray-900 border-t border-gray-800">
                    <div class="flex items-center">
                        <div class="ml-3">
                            <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-400 hover:text-red-300">Log Out</button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 ml-64">
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-gray-900 shadow border-b border-gray-800">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="p-6">
                    @if(session('success'))
                        <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded relative mb-4" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
