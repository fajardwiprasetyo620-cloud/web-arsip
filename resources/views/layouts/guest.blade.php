<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Arsip BPJS') }} - Masuk</title>

        <!-- Pastikan tema terang aktif konsisten -->
        <script>
            document.documentElement.classList.remove('dark');
            localStorage.removeItem('theme');
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased selection:bg-emerald-500 selection:text-white">
        <!-- Background Gradien Korporat BPJS dengan Efek Ambient Glow Halus -->
        <div class="min-h-screen flex flex-col justify-center items-center py-8 sm:py-12 px-4 bg-gradient-to-br from-emerald-950 via-teal-950 to-slate-950 relative overflow-hidden">
            
            <!-- Elemen Dekoratif Cahaya Halus (Glow Orbs) -->
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-600/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Logo & Brand Header -->
            <div class="relative z-10 mb-6 text-center">
                <a href="/" class="inline-flex flex-col items-center group">
                    <div class="bg-white/95 p-3.5 rounded-2xl shadow-xl mb-3 border border-white/40 ring-4 ring-emerald-500/20 group-hover:scale-105 transition transform duration-300">
                        <svg class="w-10 h-10 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-wider drop-shadow-md">
                        E-ARSIP DIGITAL
                    </h1>
                    <div class="inline-flex items-center gap-2 mt-1">
                        <span class="text-emerald-300 text-xs sm:text-sm font-extrabold tracking-widest uppercase">BPJS KETENAGAKERJAAN</span>
                    </div>
                    <p class="text-emerald-100/70 text-xs font-medium mt-0.5">Kantor Cabang Jakarta Rawamangun</p>
                </a>
            </div>

            <!-- Form Card Wrapper -->
            <div class="w-full sm:max-w-md bg-white shadow-2xl rounded-3xl p-7 sm:p-9 border border-white/20 relative z-10 transition duration-300">
                {{ $slot }}
            </div>
            
            <!-- Corporate Footer -->
            <div class="mt-8 text-center relative z-10 text-xs text-emerald-200/60 font-medium">
                <div>&copy; {{ date('Y') }} BPJS Ketenagakerjaan Kantor Cabang Rawamangun.</div>
                <div class="text-[11px] text-emerald-300/40 mt-1">Sistem Tata Kelola Kearsipan Fisik &amp; Dokumen Digital</div>
            </div>
        </div>
    </body>
</html>