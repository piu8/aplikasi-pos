<aside
    x-data="{
        desktopOpen: true,
        mobileOpen: false
    }"
    x-on:toggle-sidebar.window="desktopOpen = !desktopOpen"
    x-on:toggle-mobile-sidebar.window="mobileOpen = !mobileOpen"
    class="contents">

    {{-- OVERLAY (mobile only, shown behind sidebar) --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition-opacity duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileOpen = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-30 sm:hidden">
    </div>

    {{-- MOBILE SIDEBAR (slide from right, includes profile + logout) --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition-transform duration-300 ease-out"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform duration-300 ease-out"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed top-0 right-0 z-40 w-72 h-full bg-white dark:bg-gray-800 border-l border-gray-200 dark:border-gray-700 flex flex-col sm:hidden">

        {{-- Mobile Header --}}
        <div class="h-16 flex items-center justify-between px-4 border-b dark:border-gray-700">
            <span class="font-bold text-lg dark:text-white">Menu</span>
            <button
                @click="mobileOpen = false"
                class="p-1.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Mobile Menu Items --}}
        <div class="flex-1 px-3 py-4 overflow-y-auto">
            <ul class="space-y-1 font-medium">

                <li>
                    <a href="{{ route('dashboard') }}"
                        @click="mobileOpen = false"
                        class="flex items-center p-2.5 rounded-lg transition
                        {{ request()->routeIs('dashboard')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                {{-- Menu Master --}}
                <li class="pt-4 pb-1">
                    <div class="px-3 text-xs font-semibold text-gray-400 uppercase dark:text-gray-500 tracking-wider">
                        Menu Master
                    </div>
                </li>

                <li>
                    <a href="{{ route('supplier.index') }}"
                        @click="mobileOpen = false"
                        class="flex items-center p-2.5 rounded-lg transition
                        {{ request()->routeIs('supplier.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                        </svg>
                        <span class="ms-3">Supplier</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('barang.index') }}"
                        @click="mobileOpen = false"
                        class="flex items-center p-2.5 rounded-lg transition
                        {{ request()->routeIs('barang.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" />
                            <polyline points="3.27 6 12 11 20.73 6" />
                            <line x1="12" y1="22" x2="12" y2="11" />
                        </svg>
                        <span class="ms-3">Barang</span>
                    </a>
                </li>

                {{-- Menu Transaksi --}}
                <li class="pt-4 pb-1">
                    <div class="px-3 text-xs font-semibold text-gray-400 uppercase dark:text-gray-500 tracking-wider">
                        Menu Transaksi
                    </div>
                </li>

                <li>
                    <a href="{{ route('penjualan.index') }}"
                        @click="mobileOpen = false"
                        class="flex items-center p-2.5 rounded-lg transition
                        {{ request()->routeIs('penjualan.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                            <polyline points="17 6 23 6 23 12" />
                        </svg>
                        <span class="ms-3">Penjualan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('pembelian.index') }}"
                        @click="mobileOpen = false"
                        class="flex items-center p-2.5 rounded-lg transition
                        {{ request()->routeIs('pembelian.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 18 13.5 8.5 8.5 13.5 1 6" />
                            <polyline points="17 18 23 18 23 12" />
                        </svg>
                        <span class="ms-3">Pembelian</span>
                    </a>
                </li>

            </ul>
        </div>

        {{-- Mobile Profile & Logout (di bawah) --}}
        <div class="border-t dark:border-gray-700 p-3">
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="8" r="4" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-800 dark:text-white truncate">
                        @auth {{ Auth::user()->name }} @else Tamu @endauth
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                        @auth {{ Auth::user()->email }} @else Guest @endauth
                    </p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
                @click="mobileOpen = false"
                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
                </svg>
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </div>

    {{-- DESKTOP SIDEBAR (collapsible, left side) --}}
    <div
        x-bind:class="desktopOpen ? 'translate-x-0' : '-translate-x-full'"
        class="hidden sm:flex fixed top-0 left-0 z-30 w-64 h-full bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex-col overflow-hidden transition-transform duration-300 ease-out">

        {{-- Desktop Header --}}
        <div class="h-16 flex items-center px-4 border-b dark:border-gray-700 shrink-0">
            <span class="font-bold text-lg dark:text-white whitespace-nowrap">My App</span>
        </div>

        {{-- Desktop Menu --}}
        <div class="flex-1 px-3 py-4 overflow-y-auto">
            <ul class="space-y-1 font-medium">

                <li>
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center p-2.5 rounded-lg transition whitespace-nowrap
                        {{ request()->routeIs('dashboard')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                <li class="pt-4 pb-1">
                    <div class="px-3 text-xs font-semibold text-gray-400 uppercase dark:text-gray-500 tracking-wider">
                        Menu Master
                    </div>
                </li>

                <li>
                    <a href="{{ route('supplier.index') }}"
                        class="flex items-center p-2.5 rounded-lg transition whitespace-nowrap
                        {{ request()->routeIs('supplier.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                        </svg>
                        <span class="ms-3">Supplier</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('barang.index') }}"
                        class="flex items-center p-2.5 rounded-lg transition whitespace-nowrap
                        {{ request()->routeIs('barang.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" />
                            <polyline points="3.27 6 12 11 20.73 6" />
                            <line x1="12" y1="22" x2="12" y2="11" />
                        </svg>
                        <span class="ms-3">Barang</span>
                    </a>
                </li>

                <li class="pt-4 pb-1">
                    <div class="px-3 text-xs font-semibold text-gray-400 uppercase dark:text-gray-500 tracking-wider">
                        Menu Transaksi
                    </div>
                </li>

                <li>
                    <a href="{{ route('penjualan.index') }}"
                        class="flex items-center p-2.5 rounded-lg transition whitespace-nowrap
                        {{ request()->routeIs('penjualan.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                            <polyline points="17 6 23 6 23 12" />
                        </svg>
                        <span class="ms-3">Penjualan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('pembelian.index') }}"
                        class="flex items-center p-2.5 rounded-lg transition whitespace-nowrap
                        {{ request()->routeIs('pembelian.*')
                            ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
                            : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 18 13.5 8.5 8.5 13.5 1 6" />
                            <polyline points="17 18 23 18 23 12" />
                        </svg>
                        <span class="ms-3">Pembelian</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

</aside>