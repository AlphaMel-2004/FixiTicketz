<nav class="bg-gray-900 border-b border-gray-800 sticky top-0 z-40 h-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full">
            <!-- Left Side: Hamburger & Logo (Mobile) -->
            <div class="flex items-center">
                <!-- Hamburger (Mobile) -->
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none lg:hidden mr-2">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <!-- Logo (Mobile Only - Desktop has it in sidebar) -->
                <div class="lg:hidden flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-white tracking-wider flex items-center gap-2">
                        <span class="text-blue-500">Fixi</span>Ticketz
                    </a>
                </div>
            </div>

            <!-- Right Side: User Dropdown -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-300 hover:text-white focus:outline-none transition duration-150 ease-in-out">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-blue-400 font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                            </div>
                            <div class="ml-1 hidden sm:block">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-500 border-b border-gray-100">
                            {{ Auth::user()->email }}
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        
                        <div class="border-t border-gray-100"></div>

                        <!-- Logout Modal Component -->
                        <x-confirm-logout />
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
