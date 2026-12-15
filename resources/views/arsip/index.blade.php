<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 md:gap-4 w-full">
            <h2 class="font-semibold text-xl sm:text-2xl text-white leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                {{ __('Daftar Arsip Fisik') }}
            </h2>
            
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('arsip.logs') }}" class="bg-white hover:bg-emerald-50 text-emerald-700 text-sm sm:text-base font-bold py-2.5 px-4 sm:px-5 rounded-lg shadow-sm flex items-center gap-2.5 transition duration-200 border border-emerald-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Log Aktivitas</span>
                </a>

                <a href="{{ route('arsip.history') }}" class="bg-emerald-700 hover:bg-emerald-800 text-emerald-50 hover:text-white text-sm sm:text-base font-semibold py-2.5 px-4 sm:px-5 rounded-lg shadow-sm flex items-center gap-2.5 transition duration-200 border border-emerald-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>Riwayat Hapus</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $lanIp = gethostbyname(gethostname());
    @endphp

    <div class="py-10" x-data="{ showImportModal: false, previewModal: false, previewUrl: '', previewViewerUrl: '', previewTitle: '', isPdf: false, qrModal: false, qrItem: null, qrType: 'berkas', qrTarget: 'hp' }">
        <div class="max-w-7xl 2xl:max-w-[96rem] mx-auto px-4 sm:px-6 lg:px-8">

            <x-flash />

            <!-- Card Toolbar & Filter -->
            <div class="bg-white rounded-xl shadow-sm mb-6 border border-gray-200/80 divide-y divide-gray-100">
                
                <!-- Baris 1: Aksi Utama (Kiri) & Cetak / Ekspor (Kanan) -->
                <div class="p-3.5 sm:p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    
                    <!-- Sisi Kiri: Tambah Arsip & Import Excel (Selalu 1 baris sejajar) -->
                    <div class="flex items-center gap-2 shrink-0">
                        <!-- Tambah Arsip -->
                        <a href="{{ route('arsip.create') }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-3.5 text-xs xl:text-[13px] rounded-lg shadow-xs hover:shadow transition duration-200 whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <span>Tambah Arsip</span>
                        </a>
                        
                        <!-- Import Excel -->
                        <button type="button" @click="showImportModal = true" class="inline-flex items-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-semibold py-2 px-3.5 text-xs xl:text-[13px] rounded-lg shadow-2xs hover:shadow-xs transition duration-200 whitespace-nowrap cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <span>Import Excel</span>
                        </button>
                    </div>

                    <!-- Sisi Kanan: Cetak & Ekspor (Tertata rapi dalam 1 baris sejajar) -->
                    <div class="flex flex-wrap items-center lg:justify-end gap-2">
                        <!-- Cetak Terpilih -->
                        <button type="button" id="btnCetakSelected" onclick="cetakArsipTerpilih()" class="inline-flex items-center gap-1.5 bg-white hover:bg-emerald-50 text-gray-700 hover:text-emerald-700 border border-gray-300 hover:border-emerald-300 font-semibold py-2 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs hover:shadow-xs transition duration-200 whitespace-nowrap cursor-pointer" title="Cetak arsip yang diceklis">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <span>Cetak Terpilih</span>
                            <span id="selectedPrintBadge" class="hidden px-1.5 py-0.5 bg-emerald-600 text-white text-[11px] font-bold leading-none rounded-full">0</span>
                        </button>

                        <!-- Cetak Semua -->
                        <a href="{{ route('arsip.pdf') }}" target="_blank"
                           x-data="{ loading: false }"
                           @click="loading = true; setTimeout(() => loading = false, 3000)"
                           :class="loading ? 'opacity-60 pointer-events-none' : ''"
                           class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 hover:text-gray-900 border border-gray-300 font-semibold py-2 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs hover:shadow-xs transition duration-200 whitespace-nowrap" title="Cetak seluruh daftar arsip ke PDF">
                            <svg x-show="!loading" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            <svg x-show="loading" x-cloak class="w-4 h-4 text-emerald-600 animate-spin shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span x-text="loading ? 'Menyiapkan...' : 'Cetak Semua'"></span>
                        </a>

                        <!-- Export Excel -->
                        <a href="{{ route('arsip.excel', request()->query()) }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 hover:text-gray-900 border border-gray-300 font-semibold py-2 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs hover:shadow-xs transition duration-200 whitespace-nowrap" title="Export data arsip ke spreadsheet Excel sesuai filter">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>Export Excel</span>
                        </a>

                        <!-- Rekap Program PDF -->
                        <a href="{{ route('arsip.rekapProgramPdf') }}" target="_blank" class="inline-flex items-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-semibold py-2 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs hover:shadow-xs transition duration-200 whitespace-nowrap" title="Cetak Rekapitulasi Berkas per Program Jaminan (PDF)">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            <span>Rekap Program</span>
                        </a>

                        <!-- Berita Acara Usul Musnah ANRI -->
                        <a href="{{ route('arsip.pdf.usulMusnah', request()->only('ruangan')) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-300 font-semibold py-2 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs hover:shadow-xs transition duration-200 whitespace-nowrap" title="Cetak Berita Acara Usul Pemusnahan Arsip Standar ANRI (Jatuh tempo > 5 tahun)">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>Usul Musnah (ANRI)</span>
                        </a>
                    </div>
                </div>

                <!-- Baris Kontekstual: Aksi Massal (Otomatis muncul rapi saat ada berkas diceklis) -->
                <div id="bulkActionBar" class="hidden px-3.5 sm:px-4 py-2.5 bg-emerald-50/75 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5">
                        <span id="bulkSelectedTotal" class="inline-flex items-center justify-center min-w-[1.6rem] h-6 px-2 rounded-full bg-emerald-600 text-white text-xs font-bold shadow-2xs">0</span>
                        <span class="text-xs sm:text-[13px] font-semibold text-emerald-950">berkas terpilih</span>
                        <span class="text-emerald-300 select-none">|</span>
                        <button type="button" onclick="batalPilihSemua()" class="text-xs font-semibold text-slate-500 hover:text-rose-600 underline underline-offset-2 transition cursor-pointer">
                            Batal pilih
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Cetak BAP Pemusnahan Terpilih -->
                        <button type="button" id="btnBapSelected" onclick="cetakBapTerpilih()" class="hidden inline-flex items-center gap-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 font-semibold py-1.5 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs transition duration-200 whitespace-nowrap cursor-pointer" title="Cetak Berita Acara Pemusnahan ANRI untuk arsip yang diceklis">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>BAP Pemusnahan (<span id="selectedBapCount">0</span>)</span>
                        </button>

                        <!-- Cetak Stiker QR Massal Terpilih -->
                        <button type="button" id="btnQrSelected" onclick="cetakQrTerpilih()" class="hidden inline-flex items-center gap-1.5 bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-semibold py-1.5 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs transition duration-200 whitespace-nowrap cursor-pointer" title="Cetak lembar stiker barcode/QR Code untuk arsip yang diceklis">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            <span>Stiker QR (<span id="selectedQrCount">0</span>)</span>
                        </button>

                        <!-- Hapus Terpilih (Bulk Delete) -->
                        <button type="button" id="btnBulkDelete" onclick="submitBulkDelete()" class="hidden inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-300 font-semibold py-1.5 px-3 text-xs xl:text-[13px] rounded-lg shadow-2xs transition duration-200 whitespace-nowrap cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            <span>Hapus (<span id="selectedCount">0</span>)</span>
                        </button>
                    </div>
                </div>

                <!-- Baris 2: Filter Ruangan, Status, dan Pencarian -->
                <div class="p-3.5 sm:p-4 bg-slate-50/70 rounded-b-xl">
                    <form action="{{ route('arsip.index') }}" method="GET" class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
                        
                        <!-- Filter Dropdowns -->
                        <div class="flex flex-wrap items-center gap-2.5">
                            <select name="ruangan" class="border-gray-300 text-gray-700 text-xs sm:text-sm rounded-lg shadow-2xs py-2 pl-3 pr-8 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white font-medium cursor-pointer">
                                <option value="">Semua Ruangan</option>
                                @foreach ($ruangans as $ruang)
                                    <option value="{{ $ruang }}" {{ request('ruangan') == $ruang ? 'selected' : '' }}>{{ $ruang }}</option>
                                @endforeach
                            </select>

                            <select name="status" class="border-gray-300 text-gray-700 text-xs sm:text-sm rounded-lg shadow-2xs py-2 pl-3 pr-8 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white font-medium cursor-pointer">
                                <option value="">Semua Status</option>
                                <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            </select>

                            <select name="digital" class="border-gray-300 text-gray-700 text-xs sm:text-sm rounded-lg shadow-2xs py-2 pl-3 pr-8 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white font-medium cursor-pointer">
                                <option value="">Semua Dokumen</option>
                                <option value="sudah" {{ request('digital') == 'sudah' ? 'selected' : '' }}>Sudah Scan PDF</option>
                                <option value="belum" {{ request('digital') == 'belum' ? 'selected' : '' }}>Hanya Fisik</option>
                            </select>

                            <select name="retensi" class="border-gray-300 text-gray-700 text-xs sm:text-sm rounded-lg shadow-2xs py-2 pl-3 pr-8 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white font-medium cursor-pointer">
                                <option value="">Semua Retensi JRA</option>
                                <option value="aktif" {{ request('retensi') == 'aktif' ? 'selected' : '' }}>Arsip Aktif (&le; 2 Th)</option>
                                <option value="inaktif" {{ request('retensi') == 'inaktif' ? 'selected' : '' }}>Arsip Inaktif (2-5 Th)</option>
                                <option value="jatuh_tempo" {{ request('retensi') == 'jatuh_tempo' ? 'selected' : '' }}>Jatuh Tempo (&gt; 5 Th)</option>
                            </select>
                        </div>

                        <!-- Kotak Input Pencarian, Cari & Reset -->
                        <div class="flex items-center gap-2 flex-1 lg:max-w-md">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" name="search" placeholder="Cari kode berkas, nama peserta, KPJ, perusahaan..." value="{{ request('search') }}" class="pl-9 pr-3 py-2 border-gray-300 text-xs sm:text-sm text-gray-700 rounded-lg shadow-2xs focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-full bg-white">
                            </div>
                            
                            <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 text-xs sm:text-sm rounded-lg shadow-2xs transition duration-200 shrink-0">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span>Cari</span>
                            </button>
                            
                            @if(request()->anyFilled(['search', 'ruangan', 'rak', 'status', 'digital', 'retensi']))
                                <a href="{{ route('arsip.index') }}" class="inline-flex items-center justify-center bg-white hover:bg-gray-100 text-gray-600 font-semibold py-2 px-3 text-xs sm:text-sm rounded-lg border border-gray-300 shadow-2xs transition duration-200 shrink-0" title="Reset filter">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if(request('retensi') === 'jatuh_tempo')
                <!-- BANNER KHUSUS BERKAS JATUH TEMPO RETENSI ANRI -->
                <div class="mb-6 bg-gradient-to-r from-rose-50 via-red-50 to-amber-50 border border-rose-200 rounded-2xl p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-2xs">
                    <div class="flex items-start gap-3.5">
                        <div class="p-2.5 bg-rose-100 text-rose-600 rounded-xl shrink-0 mt-0.5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-gray-900 text-sm sm:text-base flex items-center gap-2">
                                <span>Filter Aktif: Berkas Jatuh Tempo Retensi (&gt; 5 Tahun)</span>
                                <span class="px-2 py-0.5 text-[11px] font-black rounded-full bg-rose-600 text-white">{{ $arsips->total() }} Berkas</span>
                            </h4>
                            <p class="text-xs sm:text-sm text-gray-600 mt-1">
                                Berkas berikut telah melampaui jangka waktu simpan inaktif berdasarkan Jadwal Retensi Arsip (JRA) BPJS Ketenagakerjaan dan memenuhi kriteria penilaian pemusnahan berstandar ANRI.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('arsip.pdf.usulMusnah', request()->only('ruangan')) }}" target="_blank" class="shrink-0 inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs sm:text-sm py-2.5 px-4 rounded-xl shadow transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Cetak Berita Acara ANRI (PDF)</span>
                    </a>
                </div>
            @endif

            <form id="bulkDeleteForm" action="{{ route('arsip.bulkDelete') }}" method="POST" class="hidden">
                @csrf
                <div id="hiddenInputsContainer"></div>
            </form>

            <form id="form-cetak-arsip" action="{{ route('arsip.pdf.selected') }}" method="POST" class="hidden">
                @csrf
                <div id="wadah-input-cetak"></div>
            </form>

            <form id="form-cetak-bap" action="{{ route('arsip.pdf.usulMusnah') }}" method="POST" target="_blank" class="hidden">
                @csrf
                <div id="wadah-input-bap"></div>
            </form>

            <form id="form-cetak-qr" action="{{ route('arsip.qrcode.bulk') }}" method="POST" target="_blank" class="hidden">
                @csrf
                <div id="wadah-input-qr"></div>
            </form>

            <div class="bg-white overflow-hidden shadow-md sm:rounded-xl border border-gray-200">
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-left border-collapse table-auto">
                        <thead>
                            <tr class="bg-slate-50 border-b border-gray-200 text-xs font-bold uppercase tracking-wider text-slate-600">
                                <th class="py-3.5 px-3 text-center w-10">
                                    <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500 cursor-pointer">
                                </th>
                                <th class="py-3.5 px-4 w-[28%] min-w-[270px]">Klasifikasi &amp; Dokumen</th>
                                <th class="py-3.5 px-4 w-[30%] min-w-[260px]">Peserta &amp; Perusahaan</th>
                                <th class="py-3.5 px-4 w-[15%] min-w-[150px]">Voucher Bayar</th>
                                <th class="py-3.5 px-4 w-[15%] min-w-[150px]">Lokasi &amp; Status</th>
                                <th class="py-3.5 px-3 text-center w-[12%] min-w-[130px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($arsips as $arsip)
                            <tr class="hover:bg-emerald-50/30 transition duration-150">
                                <td class="py-3 px-3 text-center align-middle">
                                    <input type="checkbox" value="{{ $arsip->id }}" class="arsip-checkbox rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500 cursor-pointer">
                                </td>
                                
                                <!-- Kolom 1: Klasifikasi, Program & Dokumen -->
                                <td class="py-3 px-4 text-xs text-slate-800 align-middle">
                                    @php
                                        $prog = $arsip->program ?? 'BPJS';
                                        $badgeClass = match($prog) {
                                            'JHT' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                                            'JKK' => 'bg-blue-50 text-blue-800 border-blue-300',
                                            'JKM' => 'bg-amber-50 text-amber-800 border-amber-300',
                                            'JP'  => 'bg-purple-50 text-purple-800 border-purple-300',
                                            'PU'  => 'bg-teal-50 text-teal-800 border-teal-300',
                                            'BPU' => 'bg-indigo-50 text-indigo-800 border-indigo-300',
                                            'JAKON' => 'bg-cyan-50 text-cyan-800 border-cyan-300',
                                            default => 'bg-slate-50 text-slate-700 border-slate-300'
                                        };
                                    @endphp
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider border {{ $badgeClass }} shrink-0">{{ $prog }}</span>
                                        <span class="font-bold text-slate-900 font-mono text-xs tracking-tight" title="{{ $arsip->kode_berkas }}">{{ $arsip->kode_berkas }}</span>
                                    </div>

                                    @if($arsip->kode_transaksi)
                                        <div class="text-[11px] text-slate-400 font-mono mt-0.5 truncate" title="Kode Transaksi Voucher: {{ $arsip->kode_transaksi }}">
                                            Trx: {{ $arsip->kode_transaksi }}
                                        </div>
                                    @elseif($arsip->nomor_penetapan && !str_contains($arsip->kode_berkas, $arsip->nomor_penetapan))
                                        <div class="text-[11px] text-slate-500 font-mono mt-0.5 truncate">
                                            Penetapan: {{ $arsip->nomor_penetapan }}
                                        </div>
                                    @endif

                                    <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                        @if($arsip->file_dokumen)
                                            <a href="{{ route('arsip.file', $arsip) }}" target="_blank" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition shrink-0" title="Dokumen Digital PDF">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                <span>PDF</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-50 text-slate-400 border border-slate-200 shrink-0" title="Hanya Dokumen Fisik">
                                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                <span>Fisik</span>
                                            </span>
                                        @endif

                                        @if($arsip->tingkat_perkembangan)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-300 uppercase shrink-0" title="Tingkat Perkembangan: {{ $arsip->tingkat_perkembangan }}">
                                                {{ $arsip->tingkat_perkembangan }}
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold border {{ $arsip->status_retensi_badge }} shrink-0" title="Siklus JRA: Umur {{ $arsip->umur_tahun }} Tahun">
                                            <svg class="w-2.5 h-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span>{{ $arsip->status_retensi }} ({{ $arsip->umur_tahun }} th)</span>
                                        </span>
                                    </div>
                                </td>

                                <!-- Kolom 2: Peserta & Perusahaan (Uraian Masalah) -->
                                <td class="py-3 px-4 text-sm text-slate-800 align-middle">
                                    @if($arsip->nama_tenaga_kerja)
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-extrabold text-slate-900 text-sm tracking-tight">{{ $arsip->nama_tenaga_kerja }}</span>
                                            @if($arsip->nomor_kpj)
                                                <span class="inline-flex items-center text-[11px] font-mono font-semibold bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded border border-emerald-200 whitespace-nowrap">
                                                    KPJ: {{ $arsip->nomor_kpj }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-600 mt-1 font-medium truncate max-w-lg" title="{{ $arsip->nama_perusahaan ?? $arsip->nama_berkas }}">
                                            {{ $arsip->nama_perusahaan ?? $arsip->nama_berkas }}
                                        </div>
                                    @else
                                        <div class="font-bold text-slate-900 text-sm">{{ $arsip->nama_berkas }}</div>
                                    @endif

                                    @if($arsip->keterangan)
                                        <div class="text-[11px] text-slate-400 mt-0.5 truncate max-w-lg" title="{{ $arsip->keterangan }}">
                                            {{ $arsip->keterangan }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Kolom 3: Voucher Bayar -->
                                <td class="py-3 px-4 align-middle">
                                    @if($arsip->jumlah_bayar > 0)
                                        <div class="font-black text-sm text-emerald-700 font-mono tracking-tight">{{ $arsip->formatted_jumlah_bayar }}</div>
                                    @else
                                        <div class="text-xs text-slate-400 italic">Non-Finansial</div>
                                    @endif

                                    @if($arsip->bank)
                                        <div class="text-xs text-slate-700 font-medium mt-0.5 flex items-center gap-1 truncate">
                                            <span>{{ $arsip->bank }}</span>
                                            @if($arsip->nomor_rekening)
                                                <span class="text-[11px] text-slate-500 font-mono">({{ $arsip->nomor_rekening }})</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if($arsip->atas_nama)
                                        <div class="text-[11px] text-slate-500 truncate mt-0.5 max-w-[200px]" title="Atas Nama: {{ $arsip->atas_nama }}">a.n. {{ $arsip->atas_nama }}</div>
                                    @endif
                                </td>
                                
                                <!-- Kolom 4: Lokasi Penyimpanan & Status Berkas -->
                                <td class="py-3 px-4 align-middle">
                                    <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-800 truncate" title="{{ $arsip->ruangan }}">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span class="truncate">{{ $arsip->ruangan }}</span>
                                    </div>
                                    
                                    <div class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 border border-slate-200 text-xs font-medium text-slate-700 whitespace-nowrap">
                                        <span>{{ preg_match('/^rak\b/i', trim($arsip->rak)) ? trim($arsip->rak) : 'Rak ' . trim($arsip->rak) }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span>{{ preg_match('/^baris\b/i', trim($arsip->baris)) ? trim($arsip->baris) : 'Brs ' . trim($arsip->baris) }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span class="font-bold text-amber-700">{{ preg_match('/^box\b/i', trim($arsip->box)) ? trim($arsip->box) : 'Box ' . trim($arsip->box) }}</span>
                                    </div>

                                    <div class="mt-1">
                                        @if ($arsip->status === 'Tersedia')
                                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                                Dipinjam
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Kolom 5: Aksi -->
                                <td class="py-3 px-3 text-center align-middle whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($arsip->file_dokumen)
                                            <button type="button" 
                                                    @click="previewUrl = {{ \Illuminate\Support\Js::from(route('arsip.file', $arsip->id)) }}; previewViewerUrl = {{ \Illuminate\Support\Js::from(route('arsip.file.viewer', $arsip->id)) }}; previewTitle = {{ \Illuminate\Support\Js::from($arsip->kode_berkas . ' - ' . $arsip->nama_berkas) }}; isPdf = {{ \Illuminate\Support\Js::from(\Illuminate\Support\Str::endsWith(strtolower($arsip->file_dokumen), '.pdf')) }}; previewModal = true;"
                                                    class="p-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg shadow-2xs transition border border-blue-200 cursor-pointer" 
                                                    title="Pratinjau Dokumen Digital (Watermark UU PDP)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </button>
                                        @endif

                                        @php
                                            $lanIp = gethostbyname(gethostname());
                                            
                                            // URL scannable via smartphone on same Wi-Fi
                                            $urlBerkasHp = "http://{$lanIp}/web-arsip/public/katalog/{$arsip->id}";
                                            $urlBoxHp = "http://{$lanIp}/web-arsip/public/box?" . http_build_query([
                                                'ruangan' => $arsip->ruangan,
                                                'rak' => $arsip->rak,
                                                'baris' => $arsip->baris,
                                                'box' => $arsip->box
                                            ]);

                                            // URL domain lokal
                                            $urlBerkasLocal = route('katalog.show', $arsip->id);
                                            $urlBoxLocal = route('katalog.box', [
                                                'ruangan' => $arsip->ruangan,
                                                'rak' => $arsip->rak,
                                                'baris' => $arsip->baris,
                                                'box' => $arsip->box
                                            ]);

                                            $qrSvgBerkasHp = (string) SimpleSoftwareIO\QrCode\Facades\QrCode::size(135)->margin(1)->generate($urlBerkasHp);
                                            $qrSvgBoxHp = (string) SimpleSoftwareIO\QrCode\Facades\QrCode::size(135)->margin(1)->generate($urlBoxHp);

                                            $qrSvgBerkasLocal = (string) SimpleSoftwareIO\QrCode\Facades\QrCode::size(135)->margin(1)->generate($urlBerkasLocal);
                                            $qrSvgBoxLocal = (string) SimpleSoftwareIO\QrCode\Facades\QrCode::size(135)->margin(1)->generate($urlBoxLocal);

                                            $cleanRak = preg_match('/^rak\b/i', trim($arsip->rak)) ? trim($arsip->rak) : 'Rak ' . trim($arsip->rak);
                                            $cleanBaris = preg_match('/^baris\b/i', trim($arsip->baris)) ? trim($arsip->baris) : 'Baris ' . trim($arsip->baris);
                                            $cleanBox = preg_match('/^box\b/i', trim($arsip->box)) ? trim($arsip->box) : 'Box ' . trim($arsip->box);
                                        @endphp

                                        <!-- Pratinjau Live Label QR Modal (Barcode Asli & Unik) -->
                                        <button type="button" 
                                                @click="qrItem = { 
                                                    id: {{ $arsip->id }}, 
                                                    kode: '{{ $arsip->kode_berkas }}', 
                                                    nama: {{ \Illuminate\Support\Js::from($arsip->nama_berkas) }}, 
                                                    tenagaKerja: {{ \Illuminate\Support\Js::from($arsip->nama_tenaga_kerja) }},
                                                    kpj: {{ \Illuminate\Support\Js::from($arsip->nomor_kpj) }},
                                                    perusahaan: {{ \Illuminate\Support\Js::from($arsip->nama_perusahaan ?? $arsip->nama_berkas) }},
                                                    ruangan: '{{ $arsip->ruangan }}', 
                                                    rak: '{{ $cleanRak }}', 
                                                    baris: '{{ $cleanBaris }}', 
                                                    box: '{{ $cleanBox }}', 
                                                    tanggal: '{{ $arsip->tanggal_berkas ? \Carbon\Carbon::parse($arsip->tanggal_berkas)->format('d/m/Y') : '-' }}', 
                                                    printUrl: '{{ route('arsip.qrcode', $arsip->id) }}', 
                                                    boxUrl: '{{ route('arsip.qrcode.box', ['ruangan' => $arsip->ruangan, 'rak' => $arsip->rak, 'baris' => $arsip->baris, 'box' => $arsip->box]) }}',
                                                    qrSvgBerkas: {{ \Illuminate\Support\Js::from($qrSvgBerkasHp) }},
                                                    qrSvgBox: {{ \Illuminate\Support\Js::from($qrSvgBoxHp) }},
                                                    qrSvgBerkasHp: {{ \Illuminate\Support\Js::from($qrSvgBerkasHp) }},
                                                    qrSvgBoxHp: {{ \Illuminate\Support\Js::from($qrSvgBoxHp) }},
                                                    qrSvgBerkasLocal: {{ \Illuminate\Support\Js::from($qrSvgBerkasLocal) }},
                                                    qrSvgBoxLocal: {{ \Illuminate\Support\Js::from($qrSvgBoxLocal) }},
                                                    urlHp: '{{ $urlBerkasHp }}',
                                                    urlLocal: '{{ $urlBerkasLocal }}'
                                                }; qrType = 'berkas'; qrTarget = 'hp'; qrModal = true;"
                                                class="p-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg shadow-2xs transition border border-emerald-200 cursor-pointer" 
                                                title="Pratinjau Live Stiker QR">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                        </button>

                                        <!-- Cetak Langsung Label QR -->
                                        <a href="{{ route('arsip.qrcode', $arsip->id) }}" target="_blank" class="p-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg shadow-2xs transition border border-slate-200" title="Cetak Label QR (Tab Baru)">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        </a>

                                        <a href="{{ route('arsip.edit', $arsip->id) }}" class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg shadow-2xs transition border border-amber-200" title="Edit Arsip">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>

                                        <form action="{{ route('arsip.destroy', $arsip->id) }}" method="POST" class="inline-block m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg shadow-2xs transition border border-rose-200 cursor-pointer" title="Hapus Arsip" onclick="konfirmasiHapus(event, 'Arsip {{ $arsip->kode_berkas }} akan dipindahkan ke Riwayat Terhapus.', this.closest('form'))">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path></svg>
                                        <p class="text-sm font-medium text-gray-500">Belum ada data arsip fisik yang tercatat.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $arsips->links() }}
                    </div>
            </div>
            
        </div>

        <div x-show="showImportModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs transition-opacity">
            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full max-h-[calc(100vh-2rem)] flex flex-col my-auto p-6 overflow-y-auto border border-gray-100 transform transition-all">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Import Data Arsip Masal
                    </h3>
                    <button @click="showImportModal = false" class="text-gray-400 hover:text-red-500 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="mb-6 bg-emerald-50 border border-emerald-200 p-4 rounded-lg">
                    <p class="text-sm text-emerald-800 font-medium mb-3">Gunakan template baku sistem agar data masuk dengan sempurna (kolom status otomatis "Tersedia").</p>
                    <a href="{{ route('arsip.template') }}" class="text-sm bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded shadow-sm inline-flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download Template Excel
                    </a>
                </div>

                <form action="{{ route('arsip.import') }}" method="POST" enctype="multipart/form-data" x-data="{ loading: false }" @submit="loading = true; AppDialog.loading('Mengimpor Data Excel...', 'Sedang membaca dan memvalidasi file Excel...')">
                    @csrf
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Pilih File untuk Diunggah</label>
                        <input type="file" name="file" accept=".csv, .xlsx, .xls" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-gray-300 rounded-lg p-1.5 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    </div>
                    
                    <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-gray-100">
                        <button type="button" @click="showImportModal = false" :disabled="loading" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition disabled:opacity-50">Batal</button>
                        <button type="submit" :disabled="loading" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-6 rounded-lg shadow-sm transition flex items-center gap-2 disabled:opacity-70">
                            <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span x-text="loading ? 'Memproses...' : 'Mulai Import'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Preview Dokumen Digital -->
        <div x-show="previewModal" style="display: none;" 
             class="fixed inset-0 z-50 overflow-y-auto p-3 sm:p-4 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs transition-opacity"
             @keydown.escape.window="previewModal = false">
            <div class="relative bg-white rounded-2xl shadow-2xl max-w-5xl w-full h-[88vh] max-h-[calc(100vh-2rem)] flex flex-col my-auto overflow-hidden border border-gray-200 animate-in fade-in zoom-in-95 duration-150"
                 @click.away="previewModal = false">
                <!-- Header Modal -->
                <div class="px-6 py-4 bg-slate-50 border-b border-gray-200 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div class="truncate">
                            <h3 class="font-bold text-sm sm:text-base text-gray-900 truncate" x-text="previewTitle"></h3>
                            <p class="text-xs text-gray-500">Pratinjau Dokumen Digital Arsip</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a :href="previewViewerUrl || previewUrl" target="_blank" class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-white hover:bg-gray-100 border border-gray-300 rounded-lg shadow-xs inline-flex items-center gap-1.5 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            <span>Buka di Tab Baru</span>
                        </a>
                        <button type="button" @click="previewModal = false; previewUrl = ''; previewViewerUrl = '';" class="p-1.5 text-gray-400 hover:text-gray-700 rounded-lg hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Konten Modal: PDF iframe atau Gambar -->
                <div class="flex-1 bg-slate-100 p-2 sm:p-4 flex items-center justify-center overflow-auto relative">
                    <template x-if="isPdf && previewUrl">
                        <iframe :src="previewUrl" class="w-full h-full rounded-xl border border-gray-200 bg-white shadow-inner"></iframe>
                    </template>
                    <template x-if="!isPdf && previewUrl">
                        <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-xl shadow-md border border-gray-200 bg-white" alt="Preview Dokumen">
                    </template>

                    <!-- Full Diagonal Repeating Security Watermark (Transparan & Anti-Screenshot) -->
                    <div class="pointer-events-none absolute inset-0 overflow-hidden flex flex-col justify-around select-none z-20 opacity-20">
                        @for($w = 0; $w < 6; $w++)
                            <div class="flex justify-around whitespace-nowrap transform -rotate-12 text-slate-800 font-black text-xs sm:text-sm tracking-widest uppercase">
                                <span>RAHASIA BPJS KETENAGAKERJAAN &bull; {{ Auth::user()->name }} &bull; {{ now()->translatedFormat('d/m/Y H:i') }} WIB</span>
                                <span class="hidden md:inline">RAHASIA BPJS KETENAGAKERJAAN &bull; {{ Auth::user()->name }} &bull; {{ now()->translatedFormat('d/m/Y H:i') }} WIB</span>
                            </div>
                        @endfor
                    </div>

                    <!-- Security Watermark Badge -->
                    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 pointer-events-none px-4 py-1.5 rounded-full bg-slate-900/90 text-white/95 text-[11px] font-medium backdrop-blur-md shadow-xl flex items-center gap-2 border border-white/20 select-none z-30">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>DOKUMEN RAHASIA BPJS &bull; DIAKSES OLEH {{ Auth::user()->name }} &bull; DILINDUNGI UU NO. 27/2022 (UU PDP)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL PRATINJAU LIVE STIKER QR (Map Berkas & Boks) -->
        <div x-show="qrModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto p-3 sm:p-4 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs transition-opacity">
            <div @click.away="qrModal = false" class="relative bg-white rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full max-h-[calc(100vh-2rem)] flex flex-col my-auto overflow-hidden border border-gray-100 transform transition-all animate-in fade-in zoom-in-95 duration-150">
                <!-- Header Modal (shrink-0) -->
                <div class="px-4 py-3 bg-gradient-to-r from-emerald-600 to-teal-700 text-white flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 bg-white/20 rounded-lg backdrop-blur-xs">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm leading-tight">Live Pratinjau Stiker QR</h3>
                            <p class="text-[11px] text-emerald-100 font-medium">Simulasi format stiker fisik & scan smartphone</p>
                        </div>
                    </div>
                    <button type="button" @click="qrModal = false" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Format Tab Switcher -->
                <div class="px-3 py-2 bg-slate-50 border-b border-gray-100 flex gap-2 shrink-0">
                    <button type="button" @click="qrType = 'berkas'" :class="qrType === 'berkas' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 font-semibold border border-gray-200'" class="flex-1 py-1.5 px-2 text-xs rounded-lg transition inline-flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span>Format Map Berkas</span>
                    </button>
                    <button type="button" @click="qrType = 'box'" :class="qrType === 'box' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 font-semibold border border-gray-200'" class="flex-1 py-1.5 px-2 text-xs rounded-lg transition inline-flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span>Format Boks Arsip</span>
                    </button>
                </div>

                <!-- Body / Simulated Sticker Preview -->
                <div class="p-4 bg-slate-100/90 flex-1 overflow-y-auto flex flex-col items-center justify-center min-h-0">
                    <template x-if="qrItem">
                        <!-- Kartu Stiker Simulasi Fisik (Lebar 300px rapi, tidak terpotong) -->
                        <div class="w-[300px] max-w-full bg-white rounded-xl p-4 border-2 border-dashed border-emerald-600 shadow-md text-center transition my-auto">
                            <!-- Header Stiker -->
                            <div class="bg-emerald-600 text-white py-1 px-3 rounded-md font-black text-xs tracking-wider uppercase mb-2 shadow-2xs">
                                E-ARSIP BPJS
                            </div>

                            <!-- Konten Map Berkas -->
                            <template x-if="qrType === 'berkas'">
                                <div class="space-y-1">
                                    <div class="bg-slate-50 border border-slate-200 py-1 px-2 rounded font-mono font-bold text-slate-800 text-xs tracking-tight break-all" x-text="qrItem.kode"></div>
                                    <div class="pt-1">
                                        <div class="text-xs font-bold text-slate-900 leading-tight" x-text="qrItem.tenagaKerja || qrItem.nama"></div>
                                        <template x-if="qrItem.kpj">
                                            <div class="my-1">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200" x-text="'KPJ: ' + qrItem.kpj"></span>
                                            </div>
                                        </template>
                                        <div class="text-[10.5px] text-slate-500 font-medium leading-snug line-clamp-2" x-text="qrItem.perusahaan || qrItem.nama"></div>
                                    </div>
                                </div>
                            </template>

                            <!-- Konten Boks Arsip -->
                            <template x-if="qrType === 'box'">
                                <div class="space-y-1">
                                    <div class="bg-slate-50 border border-slate-200 py-1 px-2 rounded font-mono font-bold text-slate-800 text-sm tracking-tight" x-text="'BOKS ' + qrItem.box"></div>
                                    <div class="text-xs font-bold text-emerald-700 pt-0.5" x-text="qrItem.ruangan"></div>
                                    <div class="text-[11px] text-slate-600 font-medium" x-text="qrItem.rak + ' • ' + qrItem.baris"></div>
                                </div>
                            </template>

                            <!-- Kotak Barcode Asli & Unik -->
                            <div class="my-2.5 p-2 bg-white border border-gray-200 rounded-lg flex flex-col items-center justify-center shadow-2xs">
                                <div x-html="qrTarget === 'hp' ? (qrType === 'berkas' ? qrItem.qrSvgBerkasHp : qrItem.qrSvgBoxHp) : (qrType === 'berkas' ? qrItem.qrSvgBerkasLocal : qrItem.qrSvgBoxLocal)" class="flex items-center justify-center [&>svg]:w-32 [&>svg]:h-32 [&>svg]:max-w-full [&>svg]:h-auto"></div>
                                
                                <div class="mt-1.5 flex items-center justify-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9.5px] font-bold tracking-tight" :class="qrTarget === 'hp' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200'">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="qrTarget === 'hp' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400'"></span>
                                    <span x-text="qrTarget === 'hp' ? 'Siap Scan HP (Wi-Fi: {{ $lanIp }})' : 'Mode Scan: Domain (.test)'"></span>
                                </div>
                            </div>

                            <!-- Footer Lokasi Fisik (Bebas Duplikasi Kata) -->
                            <div class="pt-2 border-t border-gray-200 text-center">
                                <div class="text-[11px] font-bold text-emerald-800" x-text="qrItem.ruangan"></div>
                                <div class="text-[10px] text-slate-600 font-medium mt-0.5" x-text="qrItem.rak + ' • ' + qrItem.baris + ' • ' + qrItem.box"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Baris Info Mode Scan & Toggle IP / Domain -->
                <div class="px-3.5 py-2 bg-slate-50 border-t border-gray-100 flex items-center justify-between gap-2 shrink-0 text-xs">
                    <div class="flex items-center gap-1.5 text-[11px] text-slate-600 truncate">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 002 2v14a2 2 0 002 2z"></path></svg>
                        <span class="truncate">
                            <strong class="text-slate-800">Target QR:</strong> 
                            <span class="font-mono text-emerald-700" x-text="qrTarget === 'hp' ? 'http://{{ $lanIp }}/...' : 'web-arsip.test/...' "></span>
                        </span>
                    </div>
                    <button type="button" @click="qrTarget = (qrTarget === 'hp' ? 'local' : 'hp')" class="shrink-0 px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 transition cursor-pointer">
                        <span x-text="qrTarget === 'hp' ? 'Ganti ke .test' : 'Ganti ke IP HP'"></span>
                    </button>
                </div>

                <!-- Footer Actions -->
                <div class="p-3 bg-white border-t border-gray-100 flex items-center justify-end gap-2 shrink-0">
                    <button type="button" @click="qrModal = false" class="px-3.5 py-1.5 text-xs font-bold text-gray-600 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 rounded-lg transition cursor-pointer">
                        Tutup
                    </button>
                    <template x-if="qrItem">
                        <a :href="qrType === 'berkas' ? qrItem.printUrl : qrItem.boxUrl" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-xs transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            <span>Buka Halaman Cetak</span>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.arsip-checkbox');
            const bulkActionBar = document.getElementById('bulkActionBar');
            const bulkSelectedTotal = document.getElementById('bulkSelectedTotal');
            const btnBulkDelete = document.getElementById('btnBulkDelete');
            const selectedCount = document.getElementById('selectedCount');
            const selectedPrintBadge = document.getElementById('selectedPrintBadge');
            const btnBapSelected = document.getElementById('btnBapSelected');
            const selectedBapCount = document.getElementById('selectedBapCount');
            const btnQrSelected = document.getElementById('btnQrSelected');
            const selectedQrCount = document.getElementById('selectedQrCount');
            
            window.updateBulkDeleteButton = function() {
                const checkedBoxes = document.querySelectorAll('.arsip-checkbox:checked');
                const count = checkedBoxes.length;

                if (count > 0) {
                    if (bulkActionBar) bulkActionBar.classList.remove('hidden');
                    if (bulkSelectedTotal) bulkSelectedTotal.innerText = count;

                    if (btnBulkDelete) {
                        btnBulkDelete.classList.remove('hidden');
                        selectedCount.innerText = count;
                    }
                    if (btnBapSelected) {
                        btnBapSelected.classList.remove('hidden');
                        selectedBapCount.innerText = count;
                    }
                    if (btnQrSelected) {
                        btnQrSelected.classList.remove('hidden');
                        selectedQrCount.innerText = count;
                    }
                    if (selectedPrintBadge) {
                        selectedPrintBadge.innerText = count;
                        selectedPrintBadge.classList.remove('hidden');
                    }
                } else {
                    if (bulkActionBar) bulkActionBar.classList.add('hidden');
                    if (btnBulkDelete) btnBulkDelete.classList.add('hidden');
                    if (btnBapSelected) btnBapSelected.classList.add('hidden');
                    if (btnQrSelected) btnQrSelected.classList.add('hidden');
                    if (selectedPrintBadge) selectedPrintBadge.classList.add('hidden');
                }
            };

            if(selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(cb => {
                        cb.checked = this.checked;
                    });
                    updateBulkDeleteButton();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    if(!this.checked && selectAll) selectAll.checked = false;
                    if(selectAll && checkboxes.length > 0 && document.querySelectorAll('.arsip-checkbox:checked').length === checkboxes.length) selectAll.checked = true;
                    updateBulkDeleteButton();
                });
            });
        });

        function batalPilihSemua() {
            const selectAll = document.getElementById('selectAll');
            if (selectAll) selectAll.checked = false;
            document.querySelectorAll('.arsip-checkbox').forEach(cb => cb.checked = false);
            if (typeof window.updateBulkDeleteButton === 'function') {
                window.updateBulkDeleteButton();
            }
        }

        function submitBulkDelete() {
            const checkedBoxes = document.querySelectorAll('.arsip-checkbox:checked');
            if(checkedBoxes.length === 0) {
                tampilkanAlert('Pilih Data Arsip', 'Silakan pilih minimal satu arsip terlebih dahulu untuk dihapus.', 'warning');
                return;
            }

            AppDialog.confirmDelete({
                title: 'Hapus Massal Arsip?',
                text: `Apakah Anda yakin ingin memindahkan ${checkedBoxes.length} arsip terpilih ke Riwayat Terhapus?`,
                confirmText: `Ya, Hapus ${checkedBoxes.length} Arsip`,
            }).then((result) => {
                if (result.isConfirmed) {
                    AppDialog.loading('Menghapus Data Massal...', 'Memindahkan arsip terpilih ke riwayat...');
                    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
                    const hiddenInputsContainer = document.getElementById('hiddenInputsContainer');
                    hiddenInputsContainer.innerHTML = ''; 
                    
                    checkedBoxes.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        hiddenInputsContainer.appendChild(input);
                    });
                    
                    bulkDeleteForm.submit();
                }
            });
        }

        function cetakArsipTerpilih() {
            const checkedBoxes = document.querySelectorAll('.arsip-checkbox:checked');
            
            if(checkedBoxes.length === 0) {
                tampilkanAlert('Pilih Data Arsip', 'Tolong ceklis minimal satu arsip terlebih dahulu!', 'warning');
                return;
            }
            
            const formCetak = document.getElementById('form-cetak-arsip');
            const wadahInputCetak = document.getElementById('wadah-input-cetak');
            wadahInputCetak.innerHTML = ''; 
            
            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                wadahInputCetak.appendChild(input);
            });
            
            formCetak.submit();
        }

        function cetakBapTerpilih() {
            const checkedBoxes = document.querySelectorAll('.arsip-checkbox:checked');
            
            if(checkedBoxes.length === 0) {
                tampilkanAlert('Pilih Data Arsip', 'Tolong ceklis minimal satu arsip terlebih dahulu untuk Berita Acara Pemusnahan!', 'warning');
                return;
            }
            
            const formBap = document.getElementById('form-cetak-bap');
            const wadahInputBap = document.getElementById('wadah-input-bap');
            wadahInputBap.innerHTML = ''; 
            
            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                wadahInputBap.appendChild(input);
            });
            
            formBap.submit();
        }

        function cetakQrTerpilih() {
            const checkedBoxes = document.querySelectorAll('.arsip-checkbox:checked');
            
            if(checkedBoxes.length === 0) {
                tampilkanAlert('Pilih Data Arsip', 'Tolong ceklis minimal satu arsip terlebih dahulu untuk mencetak stiker QR!', 'warning');
                return;
            }
            
            const formQr = document.getElementById('form-cetak-qr');
            const wadahInputQr = document.getElementById('wadah-input-qr');
            wadahInputQr.innerHTML = ''; 
            
            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                wadahInputQr.appendChild(input);
            });
            
            formQr.submit();
        }
    </script>
</x-app-layout>