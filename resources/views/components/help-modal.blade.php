<div x-data="{
        open: false,
        activeTab: 'shortcuts'
    }"
    @open-help-modal.window="open = true"
    @keydown.window="if ($event.key === '?' && !['INPUT', 'TEXTAREA', 'SELECT'].includes($event.target.tagName)) { $event.preventDefault(); open = true; }"
    @keydown.escape.window="open = false"
    x-cloak
    class="relative z-50">

    <!-- Backdrop -->
    <div x-show="open" 
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity"
         @click="open = false"></div>

    <!-- Modal Container -->
    <div x-show="open"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden border border-slate-200 flex flex-col my-auto max-h-[calc(100vh-2rem)]">
            
            <!-- Header -->
            <div class="px-5 py-4 bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 text-white flex items-center justify-between shrink-0 shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white/15 text-white rounded-xl border border-white/20 backdrop-blur-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-white">Pusat Bantuan &amp; Panduan Cepat E-Arsip</h3>
                        <p class="text-xs text-emerald-100/90 font-medium">BPJS Ketenagakerjaan Kantor Cabang Jakarta Rawamangun</p>
                    </div>
                </div>
                <button type="button" @click="open = false" class="text-white/80 hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Tutup Bantuan (Esc)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Tab Switcher -->
            <div class="flex items-center gap-1 px-5 pt-3 border-b border-slate-200 bg-slate-50 shrink-0 text-xs">
                <button type="button" @click="activeTab = 'shortcuts'" 
                        :class="activeTab === 'shortcuts' ? 'border-emerald-600 text-emerald-800 font-bold bg-white -mb-px' : 'border-transparent text-slate-500 hover:text-slate-800 font-semibold'"
                        class="px-3.5 py-2.5 border-b-2 rounded-t-lg transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    <span>Pintasan Keyboard</span>
                </button>
                <button type="button" @click="activeTab = 'workflow'" 
                        :class="activeTab === 'workflow' ? 'border-emerald-600 text-emerald-800 font-bold bg-white -mb-px' : 'border-transparent text-slate-500 hover:text-slate-800 font-semibold'"
                        class="px-3.5 py-2.5 border-b-2 rounded-t-lg transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span>Alur Kerja Depo (SOP)</span>
                </button>
                <button type="button" @click="activeTab = 'mobile'" 
                        :class="activeTab === 'mobile' ? 'border-emerald-600 text-emerald-800 font-bold bg-white -mb-px' : 'border-transparent text-slate-500 hover:text-slate-800 font-semibold'"
                        class="px-3.5 py-2.5 border-b-2 rounded-t-lg transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    <span>Scan Kamera HP</span>
                </button>
            </div>

            <!-- Tab Content -->
            <div class="p-5 overflow-y-auto space-y-4 text-slate-700 text-xs flex-1">
                
                <!-- TAB 1: PINTASAN KEYBOARD -->
                <div x-show="activeTab === 'shortcuts'" class="space-y-3">
                    <p class="text-slate-500 text-xs">Gunakan tombol pintas keyboard berikut untuk mempercepat pencarian dan pengoperasian kearsipan:</p>
                    
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                        <div class="p-3 bg-white flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="font-bold text-slate-900 block">Pencarian Cepat (Command Palette)</span>
                                <span class="text-[11px] text-slate-500">Cari nomor berkas, peserta, atau buka menu pintas instan.</span>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 font-mono">
                                <kbd class="px-2 py-1 bg-slate-100 border border-slate-300 rounded font-bold text-slate-700 shadow-2xs">Ctrl</kbd>
                                <span class="text-slate-400">+</span>
                                <kbd class="px-2 py-1 bg-slate-100 border border-slate-300 rounded font-bold text-slate-700 shadow-2xs">K</kbd>
                            </div>
                        </div>

                        <div class="p-3 bg-white flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="font-bold text-slate-900 block">Buka Pusat Bantuan &amp; Panduan Ini</span>
                                <span class="text-[11px] text-slate-500">Menampilkan jendela pintasan dan petunjuk SOP kearsipan.</span>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 font-mono">
                                <kbd class="px-2 py-1 bg-slate-100 border border-slate-300 rounded font-bold text-slate-700 shadow-2xs">?</kbd>
                            </div>
                        </div>

                        <div class="p-3 bg-white flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="font-bold text-slate-900 block">Tutup Modal / Popup Aktif</span>
                                <span class="text-[11px] text-slate-500">Menutup visual lemari 3D, scanner, atau jendela bantuan.</span>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 font-mono">
                                <kbd class="px-2 py-1 bg-slate-100 border border-slate-300 rounded font-bold text-slate-700 shadow-2xs">Esc</kbd>
                            </div>
                        </div>

                        <div class="p-3 bg-white flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="font-bold text-slate-900 block">Cetak Dokumen / Halaman Stiker</span>
                                <span class="text-[11px] text-slate-500">Pintasan standar cetak browser ke printer fisik atau PDF.</span>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 font-mono">
                                <kbd class="px-2 py-1 bg-slate-100 border border-slate-300 rounded font-bold text-slate-700 shadow-2xs">Ctrl</kbd>
                                <span class="text-slate-400">+</span>
                                <kbd class="px-2 py-1 bg-slate-100 border border-slate-300 rounded font-bold text-slate-700 shadow-2xs">P</kbd>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: ALUR KERJA DEPO (SOP) -->
                <div x-show="activeTab === 'workflow'" class="space-y-3">
                    <p class="text-slate-500 text-xs">Ringkasan 4 langkah utama siklus hidup berkas fisik sesuai standar Jadwal Retensi Arsip (JRA) BPJS Ketenagakerjaan &amp; ANRI:</p>

                    <div class="space-y-2.5">
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center shrink-0 text-xs">1</span>
                            <div>
                                <h4 class="font-bold text-slate-900">Registrasi Berkas &amp; Cetak Label Stiker QR</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Input data penetapan klaim / kepesertaan. Tempelkan stiker QR berkas di punggung map dan stiker QR Box di sisi depan box arsip.</p>
                            </div>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center shrink-0 text-xs">2</span>
                            <div>
                                <h4 class="font-bold text-slate-900">Penataan di Depo (Ruang, Rak, Baris &amp; Box)</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Simpan berkas pada baris rak yang ditentukan. Gunakan fitur <strong>Denah Depo (2D)</strong> dan <strong>Visual Lemari 3D</strong> untuk memantau kapasitas ruangan.</p>
                            </div>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center shrink-0 text-xs">3</span>
                            <div>
                                <h4 class="font-bold text-slate-900">Sirkulasi Peminjaman &amp; Bukti Tanda Terima</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Cetak <strong>Berita Acara (BAP)</strong> saat berkas dipinjam. Ketika berkas dikembalikan, cetak <strong>Bukti Tanda Terima Pengembalian</strong> untuk pembebasan tanggung jawab.</p>
                            </div>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-700 text-white font-bold flex items-center justify-center shrink-0 text-xs">4</span>
                            <div>
                                <h4 class="font-bold text-slate-900">Pemantauan Retensi &amp; Berita Acara Usul Musnah ANRI</h4>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Berkas yang berumur &gt; 5 tahun otomatis ditandai <em>Jatuh Tempo</em>. Gunakan tombol <strong>Usul Musnah (ANRI)</strong> untuk mencetak BAP resmi pemusnahan berkas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: SCAN KAMERA HP -->
                <div x-show="activeTab === 'mobile'" class="space-y-3">
                    <div class="p-3.5 bg-emerald-50 rounded-xl border border-emerald-200 text-emerald-900">
                        <div class="font-bold text-xs flex items-center gap-1.5 mb-1">
                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Panduan Scan Cepat via Kamera HP / Google Lens</span>
                        </div>
                        <p class="text-[11px] leading-relaxed">Staf gudang dapat menggunakan kamera HP pribadi tanpa perlu scanner laser mahal. Pastikan HP dan laptop terhubung ke jaringan Wi-Fi kantor yang sama.</p>
                    </div>

                    <ol class="space-y-2 list-decimal list-inside text-slate-700 text-xs">
                        <li>Buka menu <strong>Scan QR</strong> pada bilah navigasi atau tombol <strong>Ubah QR ke IP Laptop</strong> di halaman stiker.</li>
                        <li>Arahkan kamera smartphone atau Google Lens ke stiker QR barcode pada box / berkas.</li>
                        <li>Ketuk link yang muncul di layar HP untuk membuka <strong>Katalog Berkas Box</strong> secara instan.</li>
                        <li>Gunakan <strong>Mode Scanner Beruntun</strong> jika ingin memeriksa banyak berkas sekaligus secara cepat.</li>
                    </ol>
                </div>

            </div>

            <!-- Footer Action: Download Manual PDF SOP -->
            <div class="p-3.5 sm:p-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
                <a href="{{ route('panduan.sopPdf') }}" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Unduh Buku Manual SOP Kearsipan (PDF)</span>
                </a>

                <button type="button" @click="open = false" class="w-full sm:w-auto px-4 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-xl transition cursor-pointer">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
