<nav x-data="{ open: false }" class="bg-gray-800 border-b border-gray-900">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate>
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                    <div class="ml-2">
                        <a class="text-md text-white font-bold" :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('VRaintomy') }}
                        </a>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('unlog')" :active="request()->routeIs('unlog')" class="text-lg font-medium">
                        {{ __('Home') }}
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('pretest')" class="text-lg font-medium">
                        {{ __('Pre-test') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/otak3d')" :active="Request::is('otak3d*')" class="text-lg font-medium">
                        {{ __('3D Model') }}
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('posttest.index')" class="text-lg font-medium">
                        {{ __('Post-test') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-orange-300 bg-gray-700 hover:text-orange-700 focus:outline-none transition ease-in-out duration-150">
                            <div 
                                x-data="{{ json_encode(['name' => auth()->user()->name ?? 'Guest']) }}" 
                                x-text="name" 
                                x-on:profile-updated.window="name = $event.detail.name">
                            </div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 transition-transform duration-300" 
                                     :class="{ 'rotate-180': open }"
                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 
                                    111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 
                                    010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95">
                            <x-dropdown-link :href="route('login')" wire:navigate>
                                {{ __('login') }}
                            </x-dropdown-link>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" 
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-700 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6 transition-transform duration-300" 
                         :class="{ 'rotate-90': open }"
                         stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform -translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-2"
         class="sm:hidden">
        <div class="px-4 pt-3 text-white">
            <div 
                x-data="{{ json_encode(['name' => auth()->user()->name ?? 'Guest']) }}" 
                x-text="name" 
                x-on:profile-updated.window="name = $event.detail.name">
            </div>
            <div class="font-medium text-sm text-orange-500">{{ auth()->user()->email ?? 'guest@empty.domain' }}</div>
        </div>
        <div class="pt-2 pb-1">
            <x-responsive-nav-link :href="route('unlog')" :active="request()->routeIs('unlog')" class="text-lg font-medium">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('pretest')" class="text-lg font-medium">
                {{ __('Pre-test') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/otak3d')" :active="Request::is('otak3d*')" class="text-lg font-medium">
                {{ __('3D Model') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('posttest.index')" class="text-lg font-medium">
                {{ __('Post-test') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pb-1">
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('login')" wire:navigate>
                    {{ __('login') }}
                </x-responsive-nav-link>
            </div>
        </div>
    </div>
</nav>