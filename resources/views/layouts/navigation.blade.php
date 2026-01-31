<nav x-data="{ open: false }"
    class="fixed top-0 z-50 w-full bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">

    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Left: Desktop sidebar toggle + Logo + Title --}}
            <div class="flex items-center gap-3">

                {{-- Desktop Sidebar Toggle (hidden on mobile) --}}
                <button
                    @click="$dispatch('toggle-sidebar')"
                    class="hidden sm:inline-flex items-center justify-center w-9 h-9 p-1.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                </button>

                {{-- Logo + Title --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 sm:gap-3">
                    <x-application-logo class="block h-8 sm:h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />

                    {{-- App Title --}}
                    <div class="flex flex-col">
                        <span class="text-base sm:text-lg font-bold text-gray-800 dark:text-gray-100 leading-tight">
                            POS System
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400 hidden sm:block">
                            Point of Sale
                        </span>
                    </div>
                </a>
            </div>

            {{-- Right: Desktop shows profile dropdown, Mobile shows hamburger --}}
            <div class="flex items-center gap-2">

                {{-- Profile Dropdown (desktop only) --}}
                <div class="hidden sm:block">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition">
                                @auth
                                <span>{{ Auth::user()->name }}</span>
                                @else
                                <span>Tamu</span>
                                @endauth

                                <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- Hamburger (mobile only) --}}
                <button
                    @click="$dispatch('toggle-mobile-sidebar')"
                    class="sm:hidden inline-flex items-center justify-center w-9 h-9 p-1.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</nav>