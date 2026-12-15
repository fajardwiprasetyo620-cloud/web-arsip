<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-200/90 shadow-2xs transition-all duration-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl 2xl:max-w-[96rem] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 lg:space-x-8 lg:-my-px lg:ms-10 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('arsip.index')" :active="request()->routeIs('arsip.*')">
                        {{ __('Daftar Arsip') }}
                    </x-nav-link>
                    <x-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')" class="inline-flex items-center gap-1.5">
                        <span>{{ __('Peminjaman') }}</span>
                        @if(($jumlahPeminjamanTerlambat ?? 0) > 0)
                            <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-black leading-none text-white bg-rose-600 rounded-full shadow-xs animate-pulse" title="{{ $jumlahPeminjamanTerlambat }} peminjaman terlambat">
                                {{ $jumlahPeminjamanTerlambat }}
                            </span>
                        @endif
                    </x-nav-link>
                    <x-nav-link :href="route('qr.scan')" :active="request()->routeIs('qr.scan')">
                        {{ __('Scan QR') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Command Palette & Help Trigger Buttons (Desktop) -->
            <div class="hidden lg:flex items-center ms-auto me-3 gap-2">
                <button type="button" 
                        @click="$dispatch('open-command-palette')"
                        class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-500 bg-slate-100 hover:bg-slate-200 hover:text-slate-700 rounded-xl border border-slate-200 transition shadow-2xs cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Cari Arsip / Menu...</span>
                    <kbd class="px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded-md">Ctrl K</kbd>
                </button>

                <button type="button" 
                        @click="$dispatch('open-help-modal')"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 hover:text-emerald-900 rounded-xl border border-emerald-200 transition shadow-2xs cursor-pointer"
                        title="Bantuan & Panduan Sistem (?)">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Bantuan</span>
                    <kbd class="px-1 py-0.5 text-[9px] font-mono text-emerald-700 bg-white border border-emerald-200 rounded">?</kbd>
                </button>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden lg:flex lg:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('pengguna.index')">
                            {{ __('Kelola Anggota Tim Kearsipan') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('depo.perawatan.index')">
                            {{ __('Pemeliharaan & Fumigasi Depo') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('dashboard.executivePdf')" target="_blank">
                            {{ __('Laporan Eksekutif Depo (PDF)') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('arsip.logs')">
                            {{ __('Log Aktivitas Sistem') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('database.backup')">
                            {{ __('Backup Database (.sql)') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                konfirmasiLogout(event, this.closest('form'));">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Search & Help & Hamburger (Mobile) -->
            <div class="-me-2 flex items-center gap-1 lg:hidden">
                <button type="button" 
                        @click="$dispatch('open-help-modal')" 
                        class="p-2 rounded-md text-emerald-700 hover:text-emerald-800 hover:bg-emerald-50 transition" 
                        title="Bantuan & Panduan Sistem">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </button>
                <button type="button" 
                        @click="$dispatch('open-command-palette')" 
                        class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 transition" 
                        title="Pencarian Cepat">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </button>
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden max-h-[calc(100vh-4rem)] overflow-y-auto bg-white border-b border-gray-200 shadow-lg">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('arsip.index')" :active="request()->routeIs('arsip.*')">
                {{ __('Daftar Arsip') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')" class="flex justify-between items-center">
                <span>{{ __('Peminjaman') }}</span>
                @if(($jumlahPeminjamanTerlambat ?? 0) > 0)
                    <span class="px-2 py-0.5 text-xs font-bold text-white bg-rose-600 rounded-full shadow-2xs">
                        {{ $jumlahPeminjamanTerlambat }} Terlambat
                    </span>
                @endif
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('qr.scan')" :active="request()->routeIs('qr.scan')">
                {{ __('Scan QR') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('pengguna.index')">
                    {{ __('Kelola Anggota Tim Kearsipan') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('depo.perawatan.index')">
                    {{ __('Pemeliharaan & Fumigasi Depo') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('dashboard.executivePdf')" target="_blank">
                    {{ __('Laporan Eksekutif Depo (PDF)') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('database.backup')">
                    {{ __('Backup Database (.sql)') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        konfirmasiLogout(event, this.closest('form'));">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>