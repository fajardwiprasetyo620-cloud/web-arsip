<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Arsip LPK - {{ $arsip->kode_berkas }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-3 sm:p-4">
    
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden border border-gray-200">
        <!-- Header Kartu BPJS -->
        <div class="bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-700 p-6 text-center relative overflow-hidden text-white">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xs"></div>
            <div class="absolute -left-4 -bottom-4 w-16 h-16 bg-white/10 rounded-full blur-xs"></div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 text-white text-[11px] font-bold tracking-wide uppercase mb-2">
                <span>Voucher LPK BPJS Ketenagakerjaan</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-white relative z-10">Kantor Cabang Rawamangun</h1>
            <p class="text-emerald-100 text-xs font-medium relative z-10 mt-1">Sistem Informasi Pengarsipan Fisik &amp; Digital</p>
        </div>
        
        <!-- Isi Kartu -->
        <div class="p-5 sm:p-6">
            <!-- Status & Kode Berkas -->
            <div class="mb-5 text-center">
                <div class="flex items-center justify-center gap-2 mb-3">
                    @if ($arsip->status === 'Tersedia')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Tersedia di Rak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                            Sedang Dipinjam
                        </span>
                    @endif

                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold rounded-full border {{ $arsip->status_retensi_badge }}">
                        <span>{{ $arsip->status_retensi }} ({{ $arsip->umur_tahun }} Th)</span>
                    </span>
                </div>

                <h2 class="text-lg sm:text-xl font-black text-gray-900 tracking-tight font-mono break-all">{{ $arsip->kode_berkas }}</h2>
                
                @if($arsip->nomor_penetapan)
                    <div class="text-xs text-gray-500 font-mono mt-1">No. Penetapan: <strong class="text-gray-800">{{ $arsip->nomor_penetapan }}</strong></div>
                @endif
                @if($arsip->kode_transaksi)
                    <div class="text-[11px] text-gray-400 font-mono mt-0.5">Kode Trx: {{ $arsip->kode_transaksi }}</div>
                @endif
            </div>

            <!-- Detail Uraian Masalah & Peserta -->
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 mb-4">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Uraian Masalah / Peserta</div>
                @if($arsip->nama_tenaga_kerja)
                    <div class="font-extrabold text-base text-gray-900 flex items-center justify-between flex-wrap gap-1">
                        <span>{{ $arsip->nama_tenaga_kerja }}</span>
                        @if($arsip->nomor_kpj)
                            <span class="text-xs font-mono font-semibold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded border border-emerald-200">KPJ: {{ $arsip->nomor_kpj }}</span>
                        @endif
                    </div>
                    <div class="text-xs text-gray-600 font-medium mt-1">{{ $arsip->nama_perusahaan }}</div>
                @else
                    <div class="font-bold text-gray-900 text-sm">{{ $arsip->nama_berkas }}</div>
                @endif

                @if($arsip->keterangan)
                    <div class="text-xs text-gray-500 mt-2 pt-2 border-t border-slate-200 italic">
                        "{{ $arsip->keterangan }}"
                    </div>
                @endif
            </div>

            <!-- Finansial Voucher jika ada -->
            @if($arsip->jumlah_bayar > 0)
                <div class="p-3.5 bg-emerald-50/60 rounded-xl border border-emerald-200 mb-4 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Jumlah Pembayaran Voucher</div>
                        <div class="text-lg font-black text-emerald-700">{{ $arsip->formatted_jumlah_bayar }}</div>
                        @if($arsip->bank)
                            <div class="text-xs text-emerald-900 font-medium mt-0.5">
                                {{ $arsip->bank }} &bull; {{ $arsip->nomor_rekening }}
                                @if($arsip->atas_nama)
                                    <span class="text-emerald-700">(a.n. {{ $arsip->atas_nama }})</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Posisi Fisik di Ruang Arsip -->
            <div class="space-y-2.5">
                <div class="flex items-center p-3 bg-slate-50 rounded-xl border border-gray-100">
                    <div class="w-9 h-9 rounded-full bg-purple-50 text-purple-700 flex items-center justify-center shadow-2xs border border-purple-200 mr-3 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Ruangan Penyimpanan</p>
                        <p class="text-gray-900 font-extrabold text-sm">{{ $arsip->ruangan }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="p-2.5 bg-blue-50/70 rounded-xl border border-blue-200 text-center">
                        <p class="text-[10px] text-blue-700 font-bold uppercase tracking-wider">Rak</p>
                        <p class="text-blue-950 font-black text-sm mt-0.5">{{ $arsip->rak }}</p>
                    </div>
                    <div class="p-2.5 bg-emerald-50/70 rounded-xl border border-emerald-200 text-center">
                        <p class="text-[10px] text-emerald-700 font-bold uppercase tracking-wider">Baris</p>
                        <p class="text-emerald-950 font-black text-sm mt-0.5">Baris {{ $arsip->baris }}</p>
                    </div>
                    <div class="p-2.5 bg-amber-50/70 rounded-xl border border-amber-200 text-center">
                        <p class="text-[10px] text-amber-700 font-bold uppercase tracking-wider">Box</p>
                        <p class="text-amber-950 font-black text-sm mt-0.5">{{ preg_match('/^box/i', $arsip->box) ? $arsip->box : 'Box ' . $arsip->box }}</p>
                    </div>
                </div>
            </div>

            <!-- Softcopy Button jika ada -->
            @if($arsip->file_dokumen)
                <div class="mt-4">
                    <a href="{{ route('arsip.file', $arsip->id) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl shadow transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span>Buka Berkas Digital (PDF Scan)</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Footer Kartu -->
        <div class="bg-gray-50 p-4 text-center border-t border-gray-100 flex items-center justify-between text-xs">
            <a href="{{ route('katalog.index') }}" class="text-emerald-700 hover:text-emerald-800 font-bold inline-flex items-center gap-1 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Pencarian Katalog</span>
            </a>
            <span class="text-gray-400">BPJS Ketenagakerjaan</span>
        </div>
    </div>

</body>
</html>
