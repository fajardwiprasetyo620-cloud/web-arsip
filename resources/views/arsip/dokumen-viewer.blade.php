<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Dokumen Terproteksi - {{ $arsip->kode_berkas }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            .watermark-overlay { opacity: 0.25 !important; }
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col font-sans select-none">

    <!-- Top Navigation Bar -->
    <header class="no-print bg-slate-950/95 border-b border-slate-800 px-4 sm:px-6 py-3 shrink-0 flex flex-col md:flex-row items-start md:items-center justify-between gap-3 sticky top-0 z-50 backdrop-blur-md">
        <div class="flex items-center gap-3 overflow-hidden">
            <a href="{{ route('arsip.index') }}" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition cursor-pointer" title="Kembali ke Daftar Arsip">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div class="truncate">
                <div class="flex items-center gap-2">
                    <h1 class="font-black text-sm sm:text-base text-white font-mono tracking-tight truncate">{{ $arsip->kode_berkas }}</h1>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        {{ $arsip->program ?? 'BPJS' }}
                    </span>
                    <span class="hidden sm:inline px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                        UU PDP Terproteksi
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5 truncate">
                    @if($arsip->nama_tenaga_kerja)
                        {{ $arsip->nama_tenaga_kerja }} @if($arsip->nomor_kpj)(KPJ: {{ $arsip->nomor_kpj }})@endif &bull; {{ $arsip->nama_perusahaan }}
                    @else
                        {{ $arsip->nama_berkas }}
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 self-end md:self-center shrink-0">
            <!-- Metadata Lokasi Fisik -->
            <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-[11px] text-slate-300">
                <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span>{{ $arsip->ruangan }} &bull; {{ $arsip->rak }} &bull; Baris {{ $arsip->baris }} &bull; {{ $arsip->box }}</span>
            </div>

            <!-- Tombol Cetak Dokumen -->
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 hover:text-white transition border border-slate-700 cursor-pointer">
                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak</span>
            </button>

            <!-- Tutup -->
            <button type="button" onclick="window.close(); if(!window.closed) window.location.href='{{ route('arsip.index') }}';" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-bold text-white transition cursor-pointer">
                Tutup
            </button>
        </div>
    </header>

    <!-- Main Document Viewer Container -->
    <main class="flex-1 relative flex items-center justify-center p-2 sm:p-4 bg-slate-900/90 overflow-hidden">
        
        <!-- Viewer Content (PDF Iframe atau Gambar) -->
        <div class="relative w-full h-[calc(100vh-4rem)] max-w-6xl bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-700 flex items-center justify-center">
            
            @if($isPdf)
                <iframe src="{{ $rawUrl }}" class="w-full h-full border-0 bg-white" title="Dokumen PDF {{ $arsip->kode_berkas }}"></iframe>
            @else
                <img src="{{ $rawUrl }}" alt="Dokumen {{ $arsip->kode_berkas }}" class="max-w-full max-h-full object-contain bg-white">
            @endif

            <!-- DYNAMIC REPEATING TRANSLUCENT WATERMARK OVERLAY -->
            <div class="watermark-overlay pointer-events-none absolute inset-0 overflow-hidden flex flex-col justify-around select-none z-30 opacity-15">
                @for($i = 0; $i < 8; $i++)
                    <div class="flex justify-around whitespace-nowrap transform -rotate-12 text-slate-900 font-black text-xs sm:text-sm tracking-widest uppercase">
                        <span>RAHASIA BPJS KETENAGAKERJAAN &bull; {{ Auth::user()->name }} &bull; {{ now()->translatedFormat('d/m/Y H:i') }} WIB</span>
                        <span class="hidden md:inline">RAHASIA BPJS KETENAGAKERJAAN &bull; {{ Auth::user()->name }} &bull; {{ now()->translatedFormat('d/m/Y H:i') }} WIB</span>
                    </div>
                @endfor
            </div>

            <!-- Bottom Floating Security Pill -->
            <div class="no-print absolute bottom-4 left-1/2 -translate-x-1/2 pointer-events-none px-4 py-1.5 rounded-full bg-slate-950/90 text-white text-[11px] font-semibold backdrop-blur-md shadow-2xl flex items-center gap-2 border border-white/20 select-none z-40 max-w-xl text-center">
                <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <span>DOKUMEN RAHASIA BPJS &bull; DIAKSES OLEH {{ Auth::user()->name }} (IP: {{ request()->ip() }}) &bull; DILINDUNGI UU NO. 27/2022 (UU PDP)</span>
            </div>
        </div>

    </main>

</body>
</html>
