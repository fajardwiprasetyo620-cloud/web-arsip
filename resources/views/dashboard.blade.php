<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-xl sm:text-2xl text-white leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                {{ __('Dashboard E-Arsip') }}
            </h2>

            <a href="{{ route('dashboard.executivePdf') }}" target="_blank" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs py-2 px-3.5 rounded-xl transition shadow-sm backdrop-blur-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Cetak Ringkasan Eksekutif (PDF)</span>
            </a>
        </div>
    </x-slot>

    {{-- Data disiapkan oleh DashboardController --}}

    <div class="py-10" x-data="{
        shelfModal: false,
        selectedRak: null,
        bukaVisualRak(namaRuang, namaRak, maxBaris, totalArsip, totalBox, detailBaris, barisTerisi) {
            this.selectedRak = {
                ruang: namaRuang,
                rak: namaRak,
                maxBaris: maxBaris,
                totalArsip: totalArsip,
                totalBox: totalBox,
                barisTerisi: barisTerisi || 0,
                detailBaris: detailBaris
            };
            this.shelfModal = true;
        },
        getBoxes(barisNum) {
            if (!this.selectedRak || !this.selectedRak.detailBaris || !this.selectedRak.detailBaris[barisNum]) return [];
            let item = this.selectedRak.detailBaris[barisNum];
            if (item.box_details && item.box_details.length > 0) return item.box_details;
            if (item.boxes && item.boxes.length > 0) {
                return item.boxes.map(b => ({ name: b, count: null }));
            }
            return [];
        },
        formatBox(name) {
            if (!name) return 'Box';
            let s = String(name).trim();
            return s.toLowerCase().startsWith('box') ? s : 'Box ' + s;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- 0. BANNER SELAMAT DATANG -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-emerald-100 mb-8 relative">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-emerald-500 rounded-full mix-blend-multiply filter blur-2xl opacity-10"></div>
                
                <div class="p-6 sm:p-8 text-gray-900 flex flex-col sm:flex-row items-center sm:items-start gap-5 relative z-10">
                    <div class="p-4 bg-emerald-50 text-emerald-600 rounded-full shadow-inner border border-emerald-100">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-center sm:text-left flex-1">
                        <h3 class="text-2xl font-extrabold text-gray-800 mb-2">Selamat datang kembali, {{ Auth::user()->name }}!</h3>
                        <p class="text-sm text-gray-600 font-medium leading-relaxed">
                            Berikut adalah rangkuman aktivitas dan status E-Arsip fisik hari ini. Pastikan untuk selalu memantau arsip yang statusnya sedang dipinjam agar tidak terlewat dari batas waktu pengembalian.
                        </p>
                    </div>
                </div>
            </div>

            @if($jumlahTerlambat > 0)
                <!-- BANNER PERINGATAN KETERLAMBATAN REAL-TIME -->
                <div class="mb-8 bg-gradient-to-r from-rose-500 to-red-600 rounded-2xl p-5 sm:p-6 text-white shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl shrink-0">
                            <svg class="w-8 h-8 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-lg text-white">Perhatian: Ada {{ $jumlahTerlambat }} Peminjaman Melewati Batas Waktu!</h4>
                            <p class="text-rose-100 text-xs sm:text-sm font-medium mt-0.5">Segera kirimkan pesan pengingat WhatsApp kepada peminjam agar berkas fisik segera dikembalikan ke ruang arsip.</p>
                        </div>
                    </div>
                    <a href="{{ route('peminjaman.index') }}" class="shrink-0 bg-white hover:bg-rose-50 text-rose-700 font-extrabold px-5 py-2.5 rounded-xl text-sm shadow transition duration-200 inline-flex items-center gap-2">
                        <span>Tindak Lanjut & Kirim WA</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            @endif

            <!-- 0.5. PORTOFOLIO NILAI FINANSIAL VOUCHER JAMINAN TERARSIP (LPK) -->
            <div class="bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 rounded-2xl shadow-xl border border-emerald-800/40 p-6 sm:p-7 mb-8 text-white relative overflow-hidden">
                <!-- Background ambient decorative lights -->
                <div class="absolute -right-16 -top-16 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10">
                    <!-- Header Widget -->
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-emerald-800/50">
                        <div class="flex items-start gap-3.5">
                            <div class="p-3 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl text-white shadow-lg shadow-emerald-900/40 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-xl font-black text-white tracking-tight">Portofolio Nilai Finansial Voucher Jaminan (LPK)</h3>
                                    <span class="px-2.5 py-0.5 text-[11px] font-extrabold rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                        BPJS Rawamangun
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-emerald-200/80 font-medium mt-0.5">
                                    Akumulasi nilai klaim manfaat jaminan dan pajak PPh 21 dari berkas penetapan fisik yang terarsip di depo.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-xs font-semibold text-emerald-300/90 self-start lg:self-center bg-white/5 border border-white/10 px-3 py-1.5 rounded-xl backdrop-blur-xs">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <span>Terverifikasi Data Penetapan</span>
                        </div>
                    </div>

                    <!-- 3 Metric Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-5 mb-6">
                        <!-- Total Nilai Bayar Jaminan -->
                        <div class="bg-white/10 hover:bg-white/[0.14] border border-emerald-500/30 rounded-xl p-4 sm:p-5 transition backdrop-blur-xs">
                            <span class="text-xs font-semibold text-emerald-200/90 uppercase tracking-wider block mb-1">Total Nilai Pembayaran Klaim</span>
                            <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                                Rp {{ number_format($totalNilaiJaminan, 0, ',', '.') }}
                            </div>
                            <div class="mt-2 text-xs text-emerald-300/80 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>Dari {{ number_format($totalVoucher, 0, ',', '.') }} berkas voucher jaminan</span>
                            </div>
                        </div>

                        <!-- Total PPh 21 -->
                        <div class="bg-white/5 hover:bg-white/10 border border-white/15 rounded-xl p-4 sm:p-5 transition backdrop-blur-xs">
                            <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider block mb-1">Total Potongan Pajak PPh 21</span>
                            <div class="text-2xl sm:text-3xl font-black text-amber-300 tracking-tight">
                                Rp {{ number_format($totalPph21, 0, ',', '.') }}
                            </div>
                            <div class="mt-2 text-xs text-slate-400 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                <span>Pajak penghasilan terpotong kas negara</span>
                            </div>
                        </div>

                        <!-- Rata-rata per Berkas -->
                        <div class="bg-white/5 hover:bg-white/10 border border-white/15 rounded-xl p-4 sm:p-5 transition backdrop-blur-xs">
                            <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider block mb-1">Rata-rata Nominal per Berkas</span>
                            <div class="text-2xl sm:text-3xl font-black text-teal-300 tracking-tight">
                                Rp {{ $totalVoucher > 0 ? number_format($totalNilaiJaminan / $totalVoucher, 0, ',', '.') : '0' }}
                            </div>
                            <div class="mt-2 text-xs text-slate-400 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span>
                                <span>Rata-rata klaim voucher terarsip</span>
                            </div>
                        </div>
                    </div>

                    <!-- Program Breakdown Section -->
                    @if(!empty($portofolioProgram))
                        <div class="pt-4 border-t border-emerald-900/60">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">
                                    Distribusi Portofolio Berdasarkan Program Jaminan
                                </span>
                                <span class="text-[11px] text-slate-400 font-medium">Klik untuk filter di arsip</span>
                            </div>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($portofolioProgram as $pCode => $pData)
                                    <a href="{{ route('arsip.index', ['search' => $pCode]) }}" 
                                       title="Lihat berkas {{ $pData['label'] }}"
                                       class="group inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/5 hover:bg-emerald-600/30 border border-white/10 hover:border-emerald-400/40 transition">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $pData['color'] }};"></span>
                                        <span class="text-xs font-bold text-white group-hover:text-emerald-200">{{ $pCode }}</span>
                                        <span class="text-xs text-emerald-300 font-mono font-semibold">Rp {{ number_format($pData['total_bayar'], 0, ',', '.') }}</span>
                                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-white/10 text-white group-hover:bg-emerald-500/30">
                                            {{ $pData['count'] }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- 1. KARTU RINGKASAN ANGKA -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                <!-- Kartu Total -->
                <div class="bg-white rounded-2xl shadow-[0_2px_16px_rgba(0,0,0,0.05)] border border-gray-100 p-6 flex items-center gap-4 hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                    <div class="p-4 bg-blue-50 text-blue-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Total Arsip Terdaftar</p>
                        <h3 class="text-3xl font-bold text-gray-800"
                            x-data="{ n: 0 }"
                            x-init="$nextTick(() => { let t = {{ $totalArsip }}, s = null; function step(ts) { if (!s) s = ts; let p = Math.min((ts - s) / 700, 1); n = Math.floor(p * t); if (p < 1) requestAnimationFrame(step); else n = t; } requestAnimationFrame(step); })"
                            x-text="n"></h3>
                    </div>
                </div>

                <!-- Kartu Tersedia -->
                <div class="bg-white rounded-2xl shadow-[0_2px_16px_rgba(0,0,0,0.05)] border border-gray-100 p-6 flex items-center gap-4 hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                    <div class="p-4 bg-emerald-50 text-emerald-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Arsip Tersedia di Rak</p>
                        <h3 class="text-3xl font-bold text-emerald-600"
                            x-data="{ n: 0 }"
                            x-init="$nextTick(() => { let t = {{ $tersedia }}, s = null; function step(ts) { if (!s) s = ts; let p = Math.min((ts - s) / 700, 1); n = Math.floor(p * t); if (p < 1) requestAnimationFrame(step); else n = t; } requestAnimationFrame(step); })"
                            x-text="n"></h3>
                    </div>
                </div>

                <!-- Kartu Dipinjam -->
                <div class="bg-white rounded-2xl shadow-[0_2px_16px_rgba(0,0,0,0.05)] border border-gray-100 p-6 flex items-center gap-4 hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                    <div class="p-4 bg-amber-50 text-amber-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Arsip Sedang Dipinjam</p>
                        <h3 class="text-3xl font-bold text-amber-600"
                            x-data="{ n: 0 }"
                            x-init="$nextTick(() => { let t = {{ $dipinjam }}, s = null; function step(ts) { if (!s) s = ts; let p = Math.min((ts - s) / 700, 1); n = Math.floor(p * t); if (p < 1) requestAnimationFrame(step); else n = t; } requestAnimationFrame(step); })"
                            x-text="n"></h3>
                    </div>
                </div>

                <!-- Kartu Terlambat -->
                <div class="bg-white rounded-2xl shadow-[0_2px_16px_rgba(0,0,0,0.05)] border {{ $jumlahTerlambat > 0 ? 'border-red-200' : 'border-gray-100' }} p-6 flex items-center gap-4 hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                    <div class="p-4 bg-red-50 text-red-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Peminjaman Terlambat</p>
                        <h3 class="text-3xl font-bold text-red-600"
                            x-data="{ n: 0 }"
                            x-init="$nextTick(() => { let t = {{ $jumlahTerlambat }}, s = null; function step(ts) { if (!s) s = ts; let p = Math.min((ts - s) / 700, 1); n = Math.floor(p * t); if (p < 1) requestAnimationFrame(step); else n = t; } requestAnimationFrame(step); })"
                            x-text="n"></h3>
                    </div>
                </div>
            </div>

            <!-- SIKLUS RETENSI ARSIP (STANDAR JRA & ANRI) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-7 mb-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="p-2.5 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-base sm:text-lg text-gray-800">Siklus Retensi Arsip (Standar JRA &amp; ANRI)</h3>
                            <p class="text-xs text-gray-500">Monitoring umur simpan dokumen aktif, inaktif, dan berkas jatuh tempo pemusnahan.</p>
                        </div>
                    </div>
                    @if($retensiCounts['jatuh_tempo'] > 0)
                        <a href="{{ route('arsip.pdf.usulMusnah') }}" target="_blank" class="inline-flex items-center gap-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-extrabold text-xs py-2 px-3.5 rounded-xl border border-rose-200 transition">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>Unduh Berita Acara ANRI ({{ $retensiCounts['jatuh_tempo'] }} Berkas)</span>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Aktif -->
                    <a href="{{ route('arsip.index', ['retensi' => 'aktif']) }}" class="p-4 rounded-xl border border-emerald-100 bg-emerald-50/40 hover:bg-emerald-50 hover:border-emerald-200 transition flex items-center justify-between group">
                        <div>
                            <span class="text-xs font-extrabold text-emerald-800 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Arsip Aktif (&le; 2 Tahun)
                            </span>
                            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $retensiCounts['aktif'] }} <span class="text-xs font-semibold text-gray-500">Berkas</span></div>
                            <p class="text-[11px] text-gray-500 mt-0.5">Operasional rutin &amp; frekuensi temu balik tinggi</p>
                        </div>
                        <div class="p-2 bg-white rounded-lg border border-emerald-100 text-emerald-600 group-hover:translate-x-1 transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </a>

                    <!-- Inaktif -->
                    <a href="{{ route('arsip.index', ['retensi' => 'inaktif']) }}" class="p-4 rounded-xl border border-amber-100 bg-amber-50/40 hover:bg-amber-50 hover:border-amber-200 transition flex items-center justify-between group">
                        <div>
                            <span class="text-xs font-extrabold text-amber-800 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Arsip Inaktif (2 - 5 Tahun)
                            </span>
                            <div class="text-2xl font-black text-amber-700 mt-1">{{ $retensiCounts['inaktif'] }} <span class="text-xs font-semibold text-gray-500">Berkas</span></div>
                            <p class="text-[11px] text-gray-500 mt-0.5">Tersimpan tertib di rak depo kearsipan</p>
                        </div>
                        <div class="p-2 bg-white rounded-lg border border-amber-100 text-amber-600 group-hover:translate-x-1 transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </a>

                    <!-- Jatuh Tempo -->
                    <div class="p-4 rounded-xl border border-rose-200 bg-rose-50/40 hover:bg-rose-50 hover:border-rose-300 transition flex items-center justify-between group">
                        <div>
                            <span class="text-xs font-extrabold text-rose-800 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                Jatuh Tempo (&gt; 5 Tahun)
                            </span>
                            <div class="text-2xl font-black text-rose-700 mt-1">{{ $retensiCounts['jatuh_tempo'] }} <span class="text-xs font-semibold text-gray-500">Berkas</span></div>
                            <p class="text-[11px] text-rose-600 font-medium mt-0.5">Memenuhi syarat penilaian &amp; pemusnahan ANRI</p>
                            
                            <div class="mt-2.5 flex items-center gap-2">
                                <a href="{{ route('arsip.index', ['retensi' => 'jatuh_tempo']) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-700 hover:underline">
                                    <span>Lihat Daftar</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                                <span class="text-rose-300">&bull;</span>
                                <a href="{{ route('arsip.pdf.usulMusnah') }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-800 hover:text-rose-950 underline">
                                    <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <span>Cetak BAP (PDF)</span>
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('arsip.index', ['retensi' => 'jatuh_tempo']) }}" class="p-2 bg-white rounded-lg border border-rose-200 text-rose-600 group-hover:translate-x-1 transition shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. AREA GRAFIK EKSEKUTIF ANALYTICS (4-GRID) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Grafik 1: Komposisi Program BPJS Ketenagakerjaan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                                <span>Komposisi Program BPJS</span>
                            </h3>
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md border border-emerald-100">8 Klasifikasi</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-4">Distribusi proporsi berkas berdasarkan program jaminan dan kepesertaan BPJS.</p>
                    </div>
                    <div class="relative h-64 w-full flex justify-center items-center">
                        <canvas id="programChart"></canvas>
                    </div>
                </div>

                <!-- Grafik 2: Tren Aktivitas Kearsipan Bulanan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                <span>Tren Peminjaman &amp; Pengembalian</span>
                            </h3>
                            <span class="text-[11px] font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-md border border-sky-100">6 Bulan Terakhir</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-4">Volume sirkulasi dokumen keluar-masuk ruang arsip per periode bulanan.</p>
                    </div>
                    <div class="relative h-64 w-full flex justify-center items-center">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- Grafik 3: Perbandingan Status Arsip -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Status Ketersediaan Fisik</span>
                            </h3>
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md border border-emerald-100">Tersedia vs Dipinjam</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-4">Perbandingan berkas yang siap di rak terhadap arsip yang sedang dipinjam unit kerja.</p>
                    </div>
                    <div class="relative h-60 w-full flex justify-center items-center">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Grafik 4: Distribusi Arsip per Ruangan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span>Distribusi Arsip per Ruangan</span>
                            </h3>
                            <span class="text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-md border border-indigo-100">Daya Tampung Depo</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-4">Sebaran total dokumen fisik yang disimpan pada tiap ruangan penyimpanan.</p>
                    </div>
                    <div class="relative h-60 w-full flex justify-center items-center">
                        <canvas id="ruanganChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- 2b. PEMINJAMAN TERLAMBAT -->
            <div class="bg-white rounded-xl shadow-sm border {{ $jumlahTerlambat > 0 ? 'border-red-200' : 'border-gray-100' }} p-6 mb-8">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-gray-700 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Peminjaman Melewati Tenggat
                    </h3>
                    <a href="{{ route('peminjaman.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-bold transition">Kelola Peminjaman</a>
                </div>

                @if ($peminjamanTerlambat->isEmpty())
                    <p class="py-6 text-center text-sm text-emerald-700 bg-emerald-50 rounded-lg font-semibold">
                        Tidak ada peminjaman yang melewati tenggat. Semua aman.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-red-50 border-y border-red-100">
                                    <th class="py-3 px-4 font-bold text-sm text-slate-700">Peminjam</th>
                                    <th class="py-3 px-4 font-bold text-sm text-slate-700">Dokumen Arsip</th>
                                    <th class="py-3 px-4 font-bold text-sm text-slate-700 text-center">Tenggat</th>
                                    <th class="py-3 px-4 font-bold text-sm text-slate-700 text-center">Terlambat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($peminjamanTerlambat as $pinjam)
                                    <tr class="hover:bg-red-50/40 transition">
                                        <td class="py-3 px-4 text-sm">
                                            <span class="font-semibold text-gray-800">{{ $pinjam->nama_peminjam }}</span><br>
                                            <span class="text-xs text-gray-500">{{ $pinjam->divisi }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-sm">
                                            <span class="font-bold text-emerald-700">{{ $pinjam->arsip->kode_berkas ?? 'Dihapus' }}</span><br>
                                            <span class="text-xs text-gray-500">{{ $pinjam->arsip->nama_berkas ?? '-' }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-center text-sm text-gray-600">
                                            {{ \Carbon\Carbon::parse($pinjam->tenggat_waktu)->format('d M Y') }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-md border bg-red-50 text-red-700 border-red-100">
                                                {{ abs((int) \Carbon\Carbon::parse($pinjam->tenggat_waktu)->startOfDay()->diffInDays(today())) }} hari
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($jumlahTerlambat > $peminjamanTerlambat->count())
                        <p class="mt-3 text-xs text-gray-500">
                            Menampilkan {{ $peminjamanTerlambat->count() }} yang paling lama dari {{ $jumlahTerlambat }} peminjaman terlambat.
                        </p>
                    @endif
                @endif
            </div>

            <!-- 3. TABEL AKTIVITAS PEMINJAMAN TERBARU -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-gray-700 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Aktivitas Peminjaman Terakhir
                    </h3>
                    <a href="{{ route('peminjaman.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-bold transition flex items-center gap-1">
                        Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-y border-gray-200">
                                <th class="py-3 px-4 font-bold text-sm text-slate-700">Nama Peminjam</th>
                                <th class="py-3 px-4 font-bold text-sm text-slate-700">Dokumen Arsip</th>
                                <th class="py-3 px-4 font-bold text-sm text-slate-700 text-center">Tanggal Pinjam</th>
                                <th class="py-3 px-4 font-bold text-sm text-slate-700 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($peminjamanTerbaru as $pinjam)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-3 px-4 text-sm font-semibold text-gray-800">{{ $pinjam->nama_peminjam }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <span class="font-bold text-emerald-700">{{ $pinjam->arsip->kode_berkas ?? 'Dihapus' }}</span><br>
                                        <span class="text-xs text-gray-500">{{ $pinjam->arsip->nama_berkas ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-md border {{ $pinjam->status == 'Dikembalikan' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }}">
                                            {{ $pinjam->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500 text-sm">
                                        Belum ada data aktivitas peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. MONITORING KAPASITAS & TATA LETAK RAK FISIK -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-7 mb-8" x-data="{ activeRuang: '{{ array_key_first($kapasitasRuang) }}', viewMode: 'denah' }">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 pb-5 border-b border-gray-100">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <span>Monitoring Kapasitas & Tata Letak Rak Fisik</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Pemetaan daya tampung baris rak dan box arsip pada masing-masing ruangan penyimpanan.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- View Mode Switcher: Denah Depo 2D vs Grid -->
                        <div class="inline-flex p-1 bg-slate-100 rounded-xl gap-1 shrink-0">
                            <button type="button" @click="viewMode = 'denah'"
                                    :class="viewMode === 'denah' ? 'bg-emerald-700 text-white shadow-sm font-bold' : 'text-gray-600 hover:text-gray-900 font-medium'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs rounded-lg transition duration-150">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                <span>Denah Depo (2D)</span>
                            </button>
                            <button type="button" @click="viewMode = 'grid'"
                                    :class="viewMode === 'grid' ? 'bg-emerald-700 text-white shadow-sm font-bold' : 'text-gray-600 hover:text-gray-900 font-medium'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs rounded-lg transition duration-150">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                <span>Tampilan Grid</span>
                            </button>
                        </div>

                        <!-- Room Tab Buttons -->
                        <div class="inline-flex p-1 bg-slate-100 rounded-xl gap-1 shrink-0">
                            @foreach($kapasitasRuang as $namaRuang => $rData)
                                <button type="button" @click="activeRuang = '{{ $namaRuang }}'"
                                        :class="activeRuang === '{{ $namaRuang }}' ? 'bg-white text-emerald-800 shadow-2xs font-bold' : 'text-gray-600 hover:text-gray-900 font-medium'"
                                        class="px-3.5 py-1.5 text-xs sm:text-sm rounded-lg transition duration-150">
                                    {{ $namaRuang }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Tab Content per Ruangan -->
                @foreach($kapasitasRuang as $namaRuang => $rData)
                    <div x-show="activeRuang === '{{ $namaRuang }}'" x-cloak class="space-y-6">
                        <!-- Ringkasan Ruangan -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 bg-emerald-50/40 rounded-xl border border-emerald-100/70">
                            <div>
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Berkas</span>
                                <div class="text-xl sm:text-2xl font-black text-emerald-700">{{ $rData['total_arsip'] }} Berkas</div>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Box Fisik</span>
                                <div class="text-xl sm:text-2xl font-black text-emerald-700">{{ $rData['total_box'] }} Box</div>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kapasitas Maksimal</span>
                                <div class="text-xl sm:text-2xl font-black text-emerald-700">{{ $rData['max_baris'] }} Baris / Rak</div>
                            </div>
                        </div>

                        <!-- 1. TAMPILAN DENAH DEPO 2D (BLUEPRINT ARCHITECTURAL FLOORPLAN) -->
                        <div x-show="viewMode === 'denah'" class="space-y-4">
                            <!-- Telemetry & Sensor Info Strip (Standar ANRI) -->
                            <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 bg-slate-900 text-slate-300 rounded-xl text-xs font-mono border border-slate-800">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span class="font-bold text-white uppercase tracking-wider">DENAH ARSITEKTUR TATA RUANG (STANDAR ANRI) &bull; {{ strtoupper($namaRuang) }}</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-[11px]">
                                    <span class="inline-flex items-center gap-1 text-slate-300">
                                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        <span>Suhu: <strong class="text-white">20°C</strong></span>
                                    </span>
                                    <span class="text-slate-600">&bull;</span>
                                    <span class="inline-flex items-center gap-1 text-slate-300">
                                        <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                        <span>Kelembaban: <strong class="text-white">50% RH</strong></span>
                                    </span>
                                    <span class="text-slate-600">&bull;</span>
                                    <span class="inline-flex items-center gap-1 text-slate-300">
                                        <svg class="w-3.5 h-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path></svg>
                                        <span>APAR CO2: <strong class="text-emerald-400">Siap</strong></span>
                                    </span>
                                    <span class="text-slate-600">&bull;</span>
                                    <span class="inline-flex items-center gap-1 text-slate-300">
                                        <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        <span>CCTV: <strong class="text-emerald-400">Aktif</strong></span>
                                    </span>
                                </div>
                            </div>

                            <!-- ARCHITECTURAL BLUEPRINT CANVAS -->
                            <div class="relative bg-slate-900 rounded-2xl border-4 border-slate-800 p-5 sm:p-7 shadow-2xl overflow-hidden">
                                <!-- Blueprint Grid Overlay -->
                                <div class="absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image: linear-gradient(to right, #38bdf8 1px, transparent 1px), linear-gradient(to bottom, #38bdf8 1px, transparent 1px); background-size: 24px 24px;"></div>

                                <!-- NORTH WALL / VENTILATION & SENSORS -->
                                <div class="relative z-10 flex items-center justify-between pb-4 mb-4 border-b border-dashed border-slate-700 text-slate-400 text-[11px] font-mono">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-block w-3 h-3 border border-slate-500 bg-slate-800 rounded-xs"></span>
                                        <span>DINDING UTARA &bull; DUCTING HVAC PRECISION AC (STANDAR ARSIP STATIS)</span>
                                    </div>
                                    <div class="hidden sm:flex items-center gap-4">
                                        <span>SENSOR ASAP #01: <strong class="text-emerald-400">NORMAL</strong></span>
                                        <span>SKALA: 1:50</span>
                                    </div>
                                </div>

                                <!-- MAIN FLOORPLAN: WEST BAY - CENTRAL AISLE - EAST BAY -->
                                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                                    
                                    <!-- WEST BAY (Sayap Barat: Rak A & Rak B) -->
                                    <div class="lg:col-span-5 flex flex-col gap-4 bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                                        <div class="flex items-center justify-between pb-2 border-b border-slate-800 text-xs font-mono font-bold text-slate-400">
                                            <span class="flex items-center gap-1.5">
                                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                                <span>ZONA BARAT (SAYAP KIRI)</span>
                                            </span>
                                            <span class="text-[10px] text-slate-500">2 UNIT LEMARI BAJA</span>
                                        </div>

                                        @foreach(['Rak A', 'Rak B'] as $rKey)
                                            @if(isset($rData['raks'][$rKey]))
                                                @php
                                                    $rak = $rData['raks'][$rKey];
                                                    $badgeColor = $rak['persen'] >= 85 ? 'bg-red-500/20 text-red-300 border-red-500/30' : ($rak['persen'] >= 50 ? 'bg-amber-500/20 text-amber-300 border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30');
                                                    $barColor = $rak['persen'] >= 85 ? 'bg-red-500' : ($rak['persen'] >= 50 ? 'bg-amber-500' : 'bg-emerald-500');
                                                @endphp
                                                <div class="bg-slate-900/90 rounded-xl border-2 border-slate-700/80 p-3.5 hover:border-emerald-500 transition-all shadow-md group">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-7 h-7 rounded-lg bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400 font-black text-xs font-mono">
                                                                {{ substr($rKey, -1) }}
                                                            </div>
                                                            <div>
                                                                <h4 class="font-black text-sm text-white group-hover:text-emerald-300 transition">{{ $rKey }}</h4>
                                                                <p class="text-[10px] text-slate-400 font-mono">{{ $rak['total_box'] }} Box &bull; {{ $rak['total_arsip'] }} Berkas</p>
                                                            </div>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono border {{ $badgeColor }}">
                                                            {{ $rak['baris_terisi'] }}/{{ $rak['max_baris'] }} Baris ({{ $rak['persen'] }}%)
                                                        </span>
                                                    </div>

                                                    <!-- Progress Bar -->
                                                    <div class="w-full bg-slate-800 rounded-full h-1.5 mb-3 overflow-hidden">
                                                        <div class="{{ $barColor }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $rak['persen'] }}%"></div>
                                                    </div>

                                                    <!-- Architectural Tier Levels preview -->
                                                    <div class="grid {{ $rak['max_baris'] == 5 ? 'grid-cols-5' : 'grid-cols-4' }} gap-1.5 mb-3">
                                                        @for($b = $rak['max_baris']; $b >= 1; $b--)
                                                            @php
                                                                $bInfo = $rak['detail_baris'][$b] ?? null;
                                                                $hasContent = $bInfo && $bInfo['total_arsip'] > 0;
                                                            @endphp
                                                            <div class="p-1.5 rounded border text-center font-mono {{ $hasContent ? 'bg-emerald-950/70 border-emerald-500/50 text-emerald-200' : 'bg-slate-800/40 border-slate-700/60 text-slate-500' }}"
                                                                 title="Baris {{ $b }}: {{ $hasContent ? ($bInfo['total_box'].' Box, '.$bInfo['total_arsip'].' Berkas') : 'Kosong' }}">
                                                                <span class="block text-[9px] text-slate-400">T{{ $b }}</span>
                                                                <span class="block text-[10px] font-bold {{ $hasContent ? 'text-emerald-400' : 'text-slate-600' }}">{{ $hasContent ? $bInfo['total_box'].'B' : '-' }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>

                                                    <!-- Interactive Buttons -->
                                                    <div class="flex items-center gap-2 pt-2 border-t border-slate-800">
                                                        <button type="button"
                                                                @click="bukaVisualRak('{{ $namaRuang }}', '{{ $rKey }}', {{ $rak['max_baris'] }}, {{ $rak['total_arsip'] }}, {{ $rak['total_box'] }}, {{ json_encode($rak['detail_baris']) }}, {{ $rak['baris_terisi'] }})"
                                                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 rounded-lg shadow-sm transition cursor-pointer">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                            <span>Visual Lemari 3D</span>
                                                        </button>
                                                        <a href="{{ route('arsip.index', ['ruangan' => $namaRuang, 'search' => $rKey]) }}" 
                                                           title="Daftar Berkas di {{ $rKey }}"
                                                           class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-bold transition">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <!-- CENTRAL AISLE (Lorong Utama 1.5M / Jalur Trolley) -->
                                    <div class="lg:col-span-2 flex flex-col items-center justify-between py-4 px-2 bg-slate-950/40 rounded-xl border border-dashed border-slate-700 relative">
                                        <!-- Top Arrow indicator -->
                                        <div class="text-center font-mono text-[10px] text-slate-500 font-bold flex flex-col items-center gap-1">
                                            <svg class="w-4 h-4 text-emerald-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                            <span>KE ARAH DALAM</span>
                                        </div>

                                        <!-- Center Striped Floor Line -->
                                        <div class="my-4 py-4 px-1 flex flex-col items-center justify-center text-center">
                                            <div class="w-0.5 h-16 border-r-2 border-dashed border-amber-400/60 my-1"></div>
                                            <div class="px-2 py-2.5 bg-slate-900 border border-slate-700 rounded-lg text-slate-300 text-center shadow-inner">
                                                <svg class="w-4 h-4 text-amber-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                                <span class="block text-[8px] font-mono font-black text-amber-300 tracking-wider">LORONG 1.5M</span>
                                                <span class="block text-[7px] font-mono text-slate-400">Jalur Trolley</span>
                                            </div>
                                            <div class="w-0.5 h-16 border-r-2 border-dashed border-amber-400/60 my-1"></div>
                                        </div>

                                        <!-- Bottom Door / Evakuasi indicator -->
                                        <div class="text-center font-mono text-[10px] text-slate-500 font-bold flex flex-col items-center gap-1">
                                            <span class="text-[9px] text-emerald-400 font-black">AKSES PINTU</span>
                                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                        </div>
                                    </div>

                                    <!-- EAST BAY (Sayap Timur: Rak C & Rak D) -->
                                    <div class="lg:col-span-5 flex flex-col gap-4 bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                                        <div class="flex items-center justify-between pb-2 border-b border-slate-800 text-xs font-mono font-bold text-slate-400">
                                            <span class="flex items-center gap-1.5">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                <span>ZONA TIMUR (SAYAP KANAN)</span>
                                            </span>
                                            <span class="text-[10px] text-slate-500">2 UNIT LEMARI BAJA</span>
                                        </div>

                                        @foreach(['Rak C', 'Rak D'] as $rKey)
                                            @if(isset($rData['raks'][$rKey]))
                                                @php
                                                    $rak = $rData['raks'][$rKey];
                                                    $badgeColor = $rak['persen'] >= 85 ? 'bg-red-500/20 text-red-300 border-red-500/30' : ($rak['persen'] >= 50 ? 'bg-amber-500/20 text-amber-300 border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30');
                                                    $barColor = $rak['persen'] >= 85 ? 'bg-red-500' : ($rak['persen'] >= 50 ? 'bg-amber-500' : 'bg-emerald-500');
                                                @endphp
                                                <div class="bg-slate-900/90 rounded-xl border-2 border-slate-700/80 p-3.5 hover:border-emerald-500 transition-all shadow-md group">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-7 h-7 rounded-lg bg-teal-500/20 border border-teal-500/40 flex items-center justify-center text-teal-400 font-black text-xs font-mono">
                                                                {{ substr($rKey, -1) }}
                                                            </div>
                                                            <div>
                                                                <h4 class="font-black text-sm text-white group-hover:text-emerald-300 transition">{{ $rKey }}</h4>
                                                                <p class="text-[10px] text-slate-400 font-mono">{{ $rak['total_box'] }} Box &bull; {{ $rak['total_arsip'] }} Berkas</p>
                                                            </div>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono border {{ $badgeColor }}">
                                                            {{ $rak['baris_terisi'] }}/{{ $rak['max_baris'] }} Baris ({{ $rak['persen'] }}%)
                                                        </span>
                                                    </div>

                                                    <!-- Progress Bar -->
                                                    <div class="w-full bg-slate-800 rounded-full h-1.5 mb-3 overflow-hidden">
                                                        <div class="{{ $barColor }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $rak['persen'] }}%"></div>
                                                    </div>

                                                    <!-- Architectural Tier Levels preview -->
                                                    <div class="grid {{ $rak['max_baris'] == 5 ? 'grid-cols-5' : 'grid-cols-4' }} gap-1.5 mb-3">
                                                        @for($b = $rak['max_baris']; $b >= 1; $b--)
                                                            @php
                                                                $bInfo = $rak['detail_baris'][$b] ?? null;
                                                                $hasContent = $bInfo && $bInfo['total_arsip'] > 0;
                                                            @endphp
                                                            <div class="p-1.5 rounded border text-center font-mono {{ $hasContent ? 'bg-emerald-950/70 border-emerald-500/50 text-emerald-200' : 'bg-slate-800/40 border-slate-700/60 text-slate-500' }}"
                                                                 title="Baris {{ $b }}: {{ $hasContent ? ($bInfo['total_box'].' Box, '.$bInfo['total_arsip'].' Berkas') : 'Kosong' }}">
                                                                <span class="block text-[9px] text-slate-400">T{{ $b }}</span>
                                                                <span class="block text-[10px] font-bold {{ $hasContent ? 'text-emerald-400' : 'text-slate-600' }}">{{ $hasContent ? $bInfo['total_box'].'B' : '-' }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>

                                                    <!-- Interactive Buttons -->
                                                    <div class="flex items-center gap-2 pt-2 border-t border-slate-800">
                                                        <button type="button"
                                                                @click="bukaVisualRak('{{ $namaRuang }}', '{{ $rKey }}', {{ $rak['max_baris'] }}, {{ $rak['total_arsip'] }}, {{ $rak['total_box'] }}, {{ json_encode($rak['detail_baris']) }}, {{ $rak['baris_terisi'] }})"
                                                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 rounded-lg shadow-sm transition cursor-pointer">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                            <span>Visual Lemari 3D</span>
                                                        </button>
                                                        <a href="{{ route('arsip.index', ['ruangan' => $namaRuang, 'search' => $rKey]) }}" 
                                                           title="Daftar Berkas di {{ $rKey }}"
                                                           class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-bold transition">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                </div>

                                <!-- SOUTH WALL / ENTRANCE & ACCESS CONTROL -->
                                <div class="relative z-10 mt-5 pt-4 border-t border-dashed border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-3 text-slate-400 text-[11px] font-mono">
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 rounded bg-slate-800 text-emerald-400 border border-slate-700 font-bold flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            <span>PINTU AKSES RFID MASUK/KELUAR</span>
                                        </span>
                                        <span class="hidden md:inline text-slate-500">Staging Area &amp; Meja Scanner QR Berkas</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-slate-400">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                        <span>Standar Kearsipan BPJS Ketenagakerjaan</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. TAMPILAN GRID (4 KOLOM STANDAR) -->
                        <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
                            @foreach($rData['raks'] as $namaRak => $rakInfo)
                                @php
                                    $badgeColor = $rakInfo['persen'] >= 85 ? 'bg-red-100 text-red-700 border-red-200' : ($rakInfo['persen'] >= 50 ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-emerald-100 text-emerald-700 border-emerald-200');
                                    $barColor = $rakInfo['persen'] >= 85 ? 'bg-red-500' : ($rakInfo['persen'] >= 50 ? 'bg-amber-500' : 'bg-emerald-500');
                                @endphp
                                <div class="bg-white rounded-xl border border-gray-200/90 shadow-2xs p-4 flex flex-col justify-between hover:shadow-sm transition">
                                    <div>
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="font-extrabold text-base text-gray-800">{{ $namaRak }}</span>
                                            <span class="px-2 py-0.5 text-[11px] font-bold rounded border {{ $badgeColor }}">
                                                {{ $rakInfo['baris_terisi'] }}/{{ $rakInfo['max_baris'] }} Baris
                                            </span>
                                        </div>

                                        <!-- Progress Bar -->
                                        <div class="w-full bg-gray-100 rounded-full h-2 mb-3 overflow-hidden">
                                            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $rakInfo['persen'] }}%"></div>
                                        </div>

                                        <!-- Level Baris Shelf Visualizer -->
                                        <div class="space-y-1.5 my-3">
                                            @foreach($rakInfo['detail_baris'] as $nomorBaris => $barisDetail)
                                                <div class="p-2.5 rounded-lg text-xs border {{ $barisDetail['total_arsip'] > 0 ? 'bg-slate-50/90 border-slate-200 text-gray-800' : 'bg-gray-50/50 border-dashed border-gray-200 text-gray-400' }}">
                                                    <div class="flex items-center justify-between font-semibold">
                                                        <span class="flex items-center gap-1">
                                                            <span class="w-2 h-2 rounded-full {{ $barisDetail['total_arsip'] > 0 ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                                            <span>Baris {{ $nomorBaris }}</span>
                                                        </span>
                                                        @if($barisDetail['total_arsip'] > 0)
                                                             <span class="text-[11px] text-emerald-700 font-bold">{{ $barisDetail['total_box'] }} Box &middot; {{ $barisDetail['total_arsip'] }} Berkas</span>
                                                        @else
                                                            <span class="text-[10px] text-gray-400 italic">Tersedia</span>
                                                        @endif
                                                    </div>

                                                    @if($barisDetail['total_arsip'] > 0 && !empty($barisDetail['boxes']))
                                                        <div class="flex flex-wrap gap-1 mt-2 pt-2 border-t border-slate-200/70">
                                                            @foreach($barisDetail['boxes'] as $boxName)
                                                                @php
                                                                    $displayBox = preg_match('/^box\s*/i', $boxName) ? $boxName : 'Box ' . $boxName;
                                                                @endphp
                                                                <a href="{{ route('katalog.box', ['ruangan' => $namaRuang, 'rak' => $namaRak, 'baris' => $nomorBaris, 'box' => $boxName]) }}" 
                                                                   target="_blank"
                                                                   title="Klik untuk membuka daftar berkas di dalam {{ $displayBox }}" 
                                                                   class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-emerald-100 hover:text-emerald-900 border border-slate-200 text-slate-700 shadow-2xs transition">
                                                                    <svg class="w-2.5 h-2.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"></path><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                                                                    <span>{{ $displayBox }}</span>
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                        <button type="button"
                                                @click="bukaVisualRak('{{ $namaRuang }}', '{{ $namaRak }}', {{ $rakInfo['max_baris'] }}, {{ $rakInfo['total_arsip'] }}, {{ $rakInfo['total_box'] }}, {{ json_encode($rakInfo['detail_baris']) }}, {{ $rakInfo['baris_terisi'] }})"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg shadow-2xs transition cursor-pointer"
                                                title="Buka visualisasi tata letak lemari rak fisik 3D">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                            <span>Visual Rak</span>
                                        </button>

                                        <a href="{{ route('arsip.index', ['ruangan' => $namaRuang, 'search' => $namaRak]) }}" class="group text-right flex flex-col items-end text-emerald-600 hover:text-emerald-700 transition">
                                            <span class="inline-flex items-center gap-1 text-xs font-bold">
                                                <span>Lihat Berkas</span>
                                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </span>
                                            <span class="text-[11px] font-medium text-emerald-700/80">({{ $rakInfo['total_box'] }} Box)</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- MODAL INTERAKTIF: VISUAL LEMARI RAK FISIK 3D (TEMA BPJS EMERALD MODERN) -->
        <div x-show="shelfModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto p-3 sm:p-4 flex items-center justify-center bg-slate-950/70 backdrop-blur-xs transition-opacity">
            <div @click.away="shelfModal = false" class="relative bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[calc(100vh-2rem)] flex flex-col my-auto overflow-hidden border border-slate-200 transform transition-all animate-in fade-in zoom-in-95 duration-150">
                
                <!-- 1. Modal Header (Deep Emerald Gradient) -->
                <div class="px-5 py-4 bg-gradient-to-r from-emerald-950 via-emerald-800 to-teal-900 text-white flex items-center justify-between border-b border-emerald-700/40 shrink-0">
                    <div class="flex items-center gap-3.5">
                        <div class="p-2.5 bg-white/10 text-emerald-200 rounded-xl border border-white/15 backdrop-blur-md shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-lg text-white tracking-tight" x-text="selectedRak ? (selectedRak.rak + ' — ' + selectedRak.ruang) : 'Visual Lemari Rak Depo'"></h3>
                                <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 flex items-center gap-1.5 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span>Lemari Baja Fisik</span>
                                </span>
                            </div>
                            <p class="text-xs text-emerald-100/80 font-medium mt-0.5">Denah visual penempatan baris tingkat &amp; boks arsip fisik di depo kearsipan</p>
                        </div>
                    </div>
                    <button type="button" @click="shelfModal = false" class="text-emerald-100/80 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Tutup Visualizer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- 2. Quick Stats Ribbon (Ringkasan Kapasitas Rak) -->
                <div class="px-5 sm:px-6 py-2.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-700 shrink-0">
                    <div class="flex items-center gap-3 sm:gap-4 flex-wrap font-medium">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400">Muatan:</span>
                            <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 font-bold text-slate-900 shadow-2xs" x-text="(selectedRak ? selectedRak.totalBox : 0) + ' Box &bull; ' + (selectedRak ? selectedRak.totalArsip : 0) + ' Berkas'"></span>
                        </div>
                        <span class="text-slate-300 hidden sm:inline">&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400">Tinggi Rak:</span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold" x-text="(selectedRak ? selectedRak.maxBaris : 0) + ' Tingkat / Baris'"></span>
                        </div>
                        <span class="text-slate-300 hidden sm:inline">&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400">Status Baris:</span>
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-800 font-semibold" x-text="(selectedRak ? selectedRak.barisTerisi : 0) + ' dari ' + (selectedRak ? selectedRak.maxBaris : 0) + ' Baris Terisi'"></span>
                        </div>
                    </div>
                    <template x-if="selectedRak">
                        <a :href="'{{ route('arsip.index') }}?ruangan=' + encodeURIComponent(selectedRak.ruang) + '&search=' + encodeURIComponent(selectedRak.rak)" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                            <span>Buka Semua Berkas di Rak Ini</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </template>
                </div>

                <!-- 3. Visual Shelving Canvas (Interior Rak Baja Fisik) -->
                <div class="p-4 sm:p-6 bg-slate-100/90 overflow-y-auto flex-1 min-h-0">
                    <template x-if="selectedRak">
                        <!-- Struktur Rak Baja Berat (Heavy-Duty Steel Archive Rack) -->
                        <div class="relative bg-white rounded-2xl border-2 border-slate-300 shadow-xl overflow-hidden">
                            
                            <!-- Canopy / Top Header Frame of Rack -->
                            <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-slate-200 px-4 py-2 border-b-2 border-emerald-500 shadow-xs flex items-center justify-between text-[11px] font-mono tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <span class="font-bold text-white uppercase" x-text="'BAY ' + selectedRak.rak + ' &bull; ' + selectedRak.ruang"></span>
                                </div>
                                <span class="text-slate-400 text-[10px] hidden sm:inline">STANDAR ANRI &bull; RAK BAJA DEPO</span>
                            </div>

                            <!-- Interior Bays between Steel Uprights -->
                            <div class="relative p-3 sm:p-5 flex flex-col gap-4 bg-gradient-to-b from-slate-50 via-white to-slate-100">
                                
                                <!-- Left Steel Upright Column with Slots -->
                                <div class="absolute inset-y-0 left-0 w-3.5 bg-gradient-to-r from-slate-900 to-slate-800 border-r border-slate-700 flex flex-col justify-around py-4 items-center z-10 shadow-xs">
                                    <template x-for="n in 12" :key="n">
                                        <span class="w-1.5 h-2 rounded-xs bg-slate-950 border border-slate-700/60"></span>
                                    </template>
                                </div>

                                <!-- Right Steel Upright Column with Slots -->
                                <div class="absolute inset-y-0 right-0 w-3.5 bg-gradient-to-l from-slate-900 to-slate-800 border-l border-slate-700 flex flex-col justify-around py-4 items-center z-10 shadow-xs">
                                    <template x-for="n in 12" :key="n">
                                        <span class="w-1.5 h-2 rounded-xs bg-slate-950 border border-slate-700/60"></span>
                                    </template>
                                </div>

                                <!-- Shelves from Max (Top) to 1 (Bottom) -->
                                <template x-for="barisNum in Array.from({length: selectedRak.maxBaris}, (_, i) => selectedRak.maxBaris - i)" :key="barisNum">
                                    <div class="pl-3 pr-3">
                                        
                                        <!-- Level Indicator Bar -->
                                        <div class="flex items-center justify-between text-xs mb-1.5 px-1 font-semibold">
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold shadow-2xs" 
                                                      :class="barisNum === selectedRak.maxBaris ? 'bg-emerald-800 text-white' : 'bg-slate-700 text-slate-100'" 
                                                      x-text="'Tingkat ' + barisNum + (barisNum === selectedRak.maxBaris ? ' (Teratas)' : (barisNum === 1 ? ' (Dasar)' : ''))"></span>
                                                
                                                <span class="text-xs text-slate-600" 
                                                      x-text="selectedRak.detailBaris[barisNum] && selectedRak.detailBaris[barisNum].total_arsip > 0 ? (selectedRak.detailBaris[barisNum].total_box + ' Box &bull; ' + selectedRak.detailBaris[barisNum].total_arsip + ' Berkas Fisik') : 'Kapasitas Tersedia (Kosong)'"></span>
                                            </div>
                                            
                                            <span class="text-[10px] font-mono" 
                                                  :class="selectedRak.detailBaris[barisNum] && selectedRak.detailBaris[barisNum].total_arsip > 0 ? 'text-emerald-700 font-bold' : 'text-slate-400 italic'"
                                                  x-text="selectedRak.detailBaris[barisNum] && selectedRak.detailBaris[barisNum].total_arsip > 0 ? '● Terisi' : '○ Slot Kosong'"></span>
                                        </div>

                                        <!-- Shelf Storage Compartment -->
                                        <div class="min-h-[130px] bg-gradient-to-b from-slate-100/70 to-slate-200/50 rounded-t-xl border border-slate-200/90 p-3 sm:p-4 flex items-end gap-3.5 overflow-x-auto shadow-inner relative">
                                            
                                            <!-- Background subtle guideline markers for 5 standard box slots -->
                                            <div class="absolute inset-0 pointer-events-none flex justify-around px-4 opacity-15">
                                                <template x-for="s in 5" :key="s">
                                                    <div class="border-r border-dashed border-slate-600 h-full"></div>
                                                </template>
                                            </div>

                                            <!-- CASE 1: JIKA ADA BOKS ARSIP -->
                                            <template x-if="getBoxes(barisNum).length > 0">
                                                <div class="flex items-end gap-3.5 flex-wrap z-1 relative">
                                                    <template x-for="boxItem in getBoxes(barisNum)" :key="boxItem.name">
                                                        <a :href="'{{ route('katalog.box') }}?ruangan=' + encodeURIComponent(selectedRak.ruang) + '&rak=' + encodeURIComponent(selectedRak.rak) + '&baris=' + barisNum + '&box=' + encodeURIComponent(boxItem.name)"
                                                           target="_blank"
                                                           class="group relative flex flex-col justify-between w-28 sm:w-32 h-26 sm:h-28 bg-gradient-to-b from-[#e6c79c] via-[#dbae7b] to-[#c59860] border-2 border-[#a37946] rounded-t-md rounded-b-md p-2 shadow-md hover:shadow-xl hover:-translate-y-2 hover:border-emerald-600 transition-all duration-200 text-center cursor-pointer select-none">
                                                            
                                                            <!-- Lip Lipatan Boks Atas (Tutup Box) -->
                                                            <div class="h-3 bg-[#be915b] border-b border-[#966b37] -mx-2 -mt-2 px-1.5 flex items-center justify-between text-[7.5px] font-mono text-[#5a3e1b] font-bold">
                                                                <span>BPJS</span>
                                                                <span>ANRI</span>
                                                            </div>

                                                            <!-- Label Punggung Arsip Putih (Stiker Resmi BPJS) -->
                                                            <div class="bg-white rounded border border-[#a37946]/40 shadow-xs p-1.5 text-center my-auto w-full">
                                                                <div class="text-[8px] font-black tracking-widest text-emerald-800 bg-emerald-50 rounded-xs py-0.5 border border-emerald-100 uppercase">
                                                                    ARSIP RESMI
                                                                </div>
                                                                <div class="text-xs sm:text-sm font-black text-slate-900 font-mono tracking-tight my-0.5 leading-tight truncate" 
                                                                     x-text="formatBox(boxItem.name)" 
                                                                     :title="formatBox(boxItem.name)"></div>
                                                                <div class="text-[9.5px] font-bold text-emerald-700" 
                                                                     x-text="boxItem.count ? (boxItem.count + ' Berkas') : 'Lihat Isi'"></div>
                                                            </div>

                                                            <!-- Lubang Pegangan Boks (Finger Pull) -->
                                                            <div class="w-3.5 h-3.5 rounded-full bg-slate-900/85 border border-[#7c5427] shadow-inner mx-auto mb-0.5 flex items-center justify-center">
                                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-200/20"></span>
                                                            </div>

                                                            <!-- Tombol Pop Buka Isi saat Hover -->
                                                            <div class="w-full py-0.5 bg-emerald-700 group-hover:bg-emerald-800 text-white rounded text-[9px] font-bold tracking-tight shadow-xs transition">
                                                                Buka Katalog &rarr;
                                                            </div>
                                                        </a>
                                                    </template>

                                                    <!-- Phantom Slot Kosong (Menunjukkan kapasitas masih bisa ditambah) -->
                                                    <div class="w-24 h-24 border-2 border-dashed border-slate-300/80 rounded-lg flex flex-col items-center justify-center text-slate-400 p-2 text-center opacity-70 hover:opacity-100 transition select-none">
                                                        <svg class="w-5 h-5 text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                                        <span class="text-[9px] font-semibold text-slate-400 leading-tight">Slot Kosong<br>Siap Simpan</span>
                                                    </div>
                                                </div>
                                            </template>

                                            <!-- CASE 2: JIKA TINGKAT BARIS MASIH KOSONG -->
                                            <template x-if="getBoxes(barisNum).length === 0">
                                                <div class="w-full py-4 flex flex-col items-center justify-center text-center z-1 relative">
                                                    <div class="flex items-center gap-2 mb-1.5 text-slate-400">
                                                        <template x-for="i in 4" :key="i">
                                                            <div class="w-16 h-18 border-2 border-dashed border-slate-300/80 rounded-md flex flex-col items-center justify-center text-slate-300 text-[8px] font-mono">
                                                                <svg class="w-4 h-4 text-slate-300 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                                                <span x-text="'Slot ' + i"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <span class="text-xs text-slate-500 font-medium">Tingkat Ini Masih Kosong &bull; Kapasitas Tersedia untuk 4-5 Boks Baru</span>
                                                </div>
                                            </template>

                                        </div>

                                        <!-- Shelf Steel Plank (Papan Baja Tumpuan Rak 3D) -->
                                        <div class="h-4 bg-gradient-to-r from-emerald-950 via-emerald-800 to-slate-900 rounded-b-md shadow-md border-t-2 border-emerald-400 flex items-center justify-between px-3">
                                            <span class="w-2 h-2 rounded-full bg-emerald-300/50 border border-emerald-950"></span>
                                            <span class="text-[8.5px] font-mono font-bold text-emerald-200/70 tracking-widest uppercase">PAPAN RAK BAJA • BEBAN MAKS 150 KG</span>
                                            <span class="w-2 h-2 rounded-full bg-emerald-300/50 border border-emerald-950"></span>
                                        </div>

                                    </div>
                                </template>

                                <!-- Base Foundation of Rack -->
                                <div class="mx-3 mt-1 py-1.5 px-3 bg-slate-950 rounded-b-xl border-t border-slate-800 flex items-center justify-between text-[10px] font-mono text-slate-400">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>PONDASI RAK BAJA GALVANIS LANTAI DEPO</span>
                                    </div>
                                    <span class="text-slate-500">DEPO KEARSIPAN CABANG JAKARTA RAWAMANGUN</span>
                                </div>

                            </div>
                        </div>
                    </template>
                </div>

                <!-- 4. Modal Footer -->
                <div class="p-3.5 sm:p-4 bg-white border-t border-slate-200 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Klik boks mana saja untuk melihat katalog dokumen arsip fisik di dalamnya.</span>
                    </div>
                    <button type="button" @click="shelfModal = false" class="px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl transition cursor-pointer">
                        Tutup Visualizer
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Chart.js sudah dimuat lewat resources/js/app.js (npm), tidak lagi dari CDN -->
    <!-- SCRIPT RENDER GRAFIK EKSEKUTIF -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fontFamily = "'Nunito', sans-serif";

            // 1. Grafik Program BPJS (Donut)
            const ctxProgram = document.getElementById('programChart');
            if (ctxProgram) {
                new Chart(ctxProgram.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: {!! $chartProgramLabels !!},
                        datasets: [{
                            data: {!! $chartProgramData !!},
                            backgroundColor: {!! $chartProgramColors !!},
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    boxWidth: 12,
                                    font: { family: fontFamily, size: 11, weight: 'bold' },
                                    padding: 8
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        let val = context.parsed;
                                        let pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${context.label}: ${val} berkas (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Grafik Tren Aktivitas Bulanan (Bar/Line Combo)
            const ctxTrend = document.getElementById('trendChart');
            if (ctxTrend) {
                new Chart(ctxTrend.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! $trendLabels !!},
                        datasets: [
                            {
                                label: 'Peminjaman',
                                data: {!! $trendPinjam !!},
                                backgroundColor: 'rgba(5, 150, 105, 0.85)',
                                borderColor: '#059669',
                                borderRadius: 6,
                                barPercentage: 0.6,
                                categoryPercentage: 0.7
                            },
                            {
                                label: 'Pengembalian',
                                data: {!! $trendKembali !!},
                                backgroundColor: 'rgba(2, 132, 199, 0.85)',
                                borderColor: '#0284c7',
                                borderRadius: 6,
                                barPercentage: 0.6,
                                categoryPercentage: 0.7
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, font: { family: fontFamily, size: 11 } },
                                grid: { color: 'rgba(241, 245, 249, 1)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: fontFamily, size: 11, weight: '600' } }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: { boxWidth: 12, font: { family: fontFamily, weight: 'bold', size: 11 } }
                            }
                        }
                    }
                });
            }

            // 3. Render Grafik Status (Donat)
            const ctxStatus = document.getElementById('statusChart');
            if (ctxStatus) {
                new Chart(ctxStatus.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Tersedia di Rak', 'Sedang Dipinjam'],
                        datasets: [{
                            data: [{{ $tersedia }}, {{ $dipinjam }}],
                            backgroundColor: ['#10b981', '#f59e0b'], 
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { font: { family: fontFamily, weight: 'bold', size: 11 } } }
                        }
                    }
                });
            }

            // 4. Render Grafik Ruangan (Batang)
            const ctxRuangan = document.getElementById('ruanganChart');
            if (ctxRuangan) {
                new Chart(ctxRuangan.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! $labelRuangan !!},
                        datasets: [{
                            label: 'Total Arsip',
                            data: {!! $dataRuangan !!},
                            backgroundColor: '#059669', 
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, font: { family: fontFamily } }, grid: { color: '#f1f5f9' } },
                            x: { grid: { display: false }, ticks: { font: { family: fontFamily, weight: 'bold' } } }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
</x-app-layout>