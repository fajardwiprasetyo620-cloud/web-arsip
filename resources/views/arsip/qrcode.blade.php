<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Stiker QR - {{ $arsip->kode_berkas }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Styles khusus Cetak Printer (A4) */
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                box-shadow: none !important;
                border: none !important;
            }
            /* Bila mode single, pusatkan di kertas */
            .single-print-wrapper {
                display: flex !important;
                justify-content: center !important;
                align-items: flex-start !important;
                padding-top: 15mm !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen" x-data="{ printMode: 'sheet' }">

    @php
        $rakText = preg_match('/^rak\b/i', trim($arsip->rak)) ? trim($arsip->rak) : 'Rak ' . trim($arsip->rak);
        $barisText = preg_match('/^baris\b/i', trim($arsip->baris)) ? trim($arsip->baris) : 'Baris ' . trim($arsip->baris);
        $boxText = preg_match('/^box\b/i', trim($arsip->box)) ? trim($arsip->box) : 'Box ' . trim($arsip->box);
        $namaTampil = $arsip->nama_tenaga_kerja 
            ? ($arsip->nama_tenaga_kerja . ($arsip->nomor_kpj ? ' (KPJ: ' . $arsip->nomor_kpj . ')' : '') . ' - ' . ($arsip->nama_perusahaan ?? $arsip->nama_berkas))
            : $arsip->nama_berkas;
    @endphp

    <!-- TOP TOOLBAR & NAVIGASI (Hanya tampil di layar) -->
    <header class="no-print bg-white border-b border-gray-200 shadow-xs sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-3">
            
            <!-- Sisi Kiri: Tombol Kembali & Info Dokumen -->
            <div class="flex items-center gap-3">
                <a href="{{ route('arsip.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Daftar Arsip</span>
                </a>
                <div class="h-5 w-px bg-gray-200"></div>
                <div>
                    <h1 class="text-sm sm:text-base font-extrabold text-slate-900 leading-tight">
                        Cetak Stiker Label QR
                    </h1>
                    <p class="text-xs text-slate-500 font-mono">
                        {{ $arsip->kode_berkas }}
                    </p>
                </div>
            </div>

            <!-- Sisi Kanan: Pilihan Format & Tombol Cetak -->
            <div class="flex flex-wrap items-center gap-2.5">
                
                <!-- Pilihan Mode Cetak -->
                <div class="bg-slate-100 p-1 rounded-xl border border-slate-200 flex items-center gap-1">
                    <button type="button" 
                            @click="printMode = 'sheet'" 
                            :class="printMode === 'sheet' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium'"
                            class="px-3 py-1.5 text-xs rounded-lg transition inline-flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span>1 Lembar A4 (12 Stiker)</span>
                    </button>
                    <button type="button" 
                            @click="printMode = 'single'" 
                            :class="printMode === 'single' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium'"
                            class="px-3 py-1.5 text-xs rounded-lg transition inline-flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span>1 Stiker Tunggal</span>
                    </button>
                </div>

                <!-- Tombol Print Utama -->
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-4 py-2 rounded-xl shadow-sm hover:shadow transition duration-150 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span>Cetak Sekarang (Print)</span>
                </button>
            </div>
        </div>

        @if ($alamatLokal)
            <!-- Helper Kompatibilitas Scan HP (Clean Pill Banner) -->
            <div class="{{ $pakaiIp ? 'bg-emerald-50 border-t border-emerald-200 text-emerald-950' : 'bg-amber-50/90 border-t border-amber-200 text-amber-900' }} px-4 py-2 text-xs flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    @if ($pakaiIp)
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>
                            <strong>Siap Scan Kamera HP / Google Lens:</strong> Barcode aktif memakai IP Wi-Fi Laptop: <code class="font-bold text-emerald-800 bg-emerald-100/80 px-1.5 py-0.5 rounded">{{ $customIp }}</code>. Dokumen dapat langsung dibuka via smartphone di jaringan yang sama.
                        </span>
                    @else
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span>
                            <strong>Mode Domain Lokal:</strong> Barcode saat ini memakai domain <code>{{ request()->getHost() }}</code> (hanya terbaca di laptop).
                        </span>
                    @endif
                </div>
                <div>
                    @if ($pakaiIp)
                        <a href="{{ request()->fullUrlWithQuery(['use_domain' => 1]) }}" class="text-xs text-emerald-800 underline hover:text-emerald-950 font-semibold">
                            Ganti ke domain (.test)
                        </a>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['use_domain' => null]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-md shadow-2xs transition">
                            Ganti ke IP HP ({{ $lanIp }})
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </header>

    <!-- AREA KONTEN / LEMBAR CETAK -->
    <main class="py-8 px-4 flex justify-center">

        <!-- ========================================== -->
        <!-- MODE 1: LEMBAR PENUH A4 (12 STIKER DUPLIKAT) -->
        <!-- ========================================== -->
        <div x-show="printMode === 'sheet'" class="w-[210mm] max-w-full bg-white shadow-xl sm:rounded-2xl p-4 sm:p-6 border border-gray-200 print:border-none print:shadow-none print:p-0 print:w-full">
            
            <div class="no-print mb-4 pb-3 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Pratinjau Lembar A4 (Format 3x4 = 12 Stiker)</h2>
                    <p class="text-xs text-slate-400">Cocok dicetak pada kertas stiker label A4 untuk map berkas fisik tanpa membuang sisa kertas.</p>
                </div>
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">12 Label per Halaman</span>
            </div>

            <!-- Grid 3 Kolom x 4 Baris = 12 Stiker Presisi A4 -->
            <div class="grid grid-cols-3 gap-3 print:gap-2">
                @for ($i = 0; $i < 12; $i++)
                    <div class="bg-white rounded-xl p-3 border-2 border-dashed border-emerald-600/70 text-center flex flex-col justify-between break-inside-avoid shadow-2xs print:shadow-none print:border-slate-800">
                        <div>
                            <!-- Header Stiker -->
                            <div class="bg-emerald-600 text-white py-1 px-2 rounded-md font-black text-[10px] tracking-wider uppercase mb-1.5 print:bg-slate-800">
                                E-ARSIP BPJS
                            </div>
                            
                            <!-- Kode Berkas -->
                            <div class="text-xs font-black text-slate-900 font-mono tracking-tight leading-tight truncate" title="{{ $arsip->kode_berkas }}">
                                {{ $arsip->kode_berkas }}
                            </div>
                            
                            <!-- Uraian Singkat / Peserta -->
                            <div class="text-[9.5px] text-slate-600 font-medium line-clamp-2 my-1 leading-tight h-[24px]">
                                {{ $namaTampil }}
                            </div>
                        </div>

                        <!-- Barcode QR Code -->
                        <div class="my-1.5 p-1.5 bg-slate-50 border border-gray-200 rounded-lg inline-flex items-center justify-center self-center print:bg-white print:border-none">
                            <div class="[&>svg]:w-24 [&>svg]:h-24 [&>svg]:max-w-full [&>svg]:h-auto">
                                {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(95)->margin(1)->generate($url) !!}
                            </div>
                        </div>

                        <!-- Lokasi Fisik Rapi (Tanpa Duplikasi Kata) -->
                        <div class="pt-1.5 border-t border-gray-200 text-center">
                            <div class="text-[10px] font-bold text-emerald-800 truncate" title="{{ $arsip->ruangan }}">
                                {{ $arsip->ruangan }}
                            </div>
                            <div class="text-[9px] text-slate-500 font-medium">
                                {{ $rakText }} &bull; {{ $barisText }} &bull; {{ $boxText }}
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODE 2: STIKER TUNGGAL (1 LABEL PRESISI)    -->
        <!-- ========================================== -->
        <div x-show="printMode === 'single'" class="single-print-wrapper flex flex-col items-center">
            
            <div class="no-print mb-4 text-center">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pratinjau Stiker Tunggal</span>
                <p class="text-xs text-slate-400 mt-0.5">Format label standar boks/map (Ukuran: 85mm &times; 110mm)</p>
            </div>

            <!-- Kartu Stiker Tunggal -->
            <div class="w-[280px] bg-white rounded-2xl p-5 border-2 border-dashed border-emerald-600 shadow-xl text-center transition my-auto print:shadow-none print:border-slate-800">
                <!-- Header Stiker -->
                <div class="bg-emerald-600 text-white py-1.5 px-3 rounded-lg font-black text-xs tracking-wider uppercase mb-2.5 print:bg-slate-800">
                    E-ARSIP BPJS
                </div>

                <!-- Kode Berkas Monospace -->
                <div class="text-base font-black text-slate-900 font-mono tracking-tight leading-tight">
                    {{ $arsip->kode_berkas }}
                </div>

                <!-- Nama Peserta & Perusahaan -->
                <div class="text-xs text-slate-600 font-medium line-clamp-2 my-2 leading-tight">
                    {{ $namaTampil }}
                </div>

                <!-- Barcode QR Code Asli -->
                <div class="my-3 p-3 bg-slate-50 border border-gray-200 rounded-xl inline-flex flex-col items-center justify-center shadow-2xs print:bg-white print:border-none">
                    <div class="[&>svg]:w-36 [&>svg]:h-36 [&>svg]:max-w-full [&>svg]:h-auto">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(145)->margin(1)->generate($url) !!}
                    </div>
                    <span class="text-[9px] text-slate-400 mt-1 font-mono tracking-tighter no-print">Scan via Kamera HP / Google Lens</span>
                </div>

                <!-- Footer Lokasi Fisik (Bebas Kata Berulang) -->
                <div class="pt-2 border-t border-gray-200">
                    <div class="text-xs font-bold text-emerald-800">
                        {{ $arsip->ruangan }}
                    </div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5">
                        {{ $rakText }} &bull; {{ $barisText }} &bull; {{ $boxText }}
                    </div>
                </div>
            </div>
        </div>

    </main>

</body>
</html>