<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl sm:text-2xl text-white leading-tight flex items-center gap-2.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            {{ __('Edit Data Arsip (Format LPK Voucher BPJS)') }}
        </h2>
    </x-slot>

    <div class="py-10" x-data="{
        tgl: '{{ old('tanggal_berkas', $arsip->tanggal_berkas ? \Carbon\Carbon::parse($arsip->tanggal_berkas)->format('Y-m-d') : '') }}',
        nomorKpj: '{{ old('nomor_kpj', $arsip->nomor_kpj) }}',
        namaTk: '{{ old('nama_tenaga_kerja', $arsip->nama_tenaga_kerja) }}',
        namaPt: '{{ old('nama_perusahaan', $arsip->nama_perusahaan) }}',
        namaBerkas: '{{ old('nama_berkas', $arsip->nama_berkas) }}',
        updateNamaBerkas() {
            if (this.namaTk || this.namaPt) {
                const kpjStr = this.nomorKpj ? `[${this.nomorKpj}] ` : '';
                const ptStr = this.namaPt ? ` - ${this.namaPt}` : '';
                this.namaBerkas = `${kpjStr}${this.namaTk}${ptStr}`.trim();
            }
        },
        infoUmur() {
            if (!this.tgl) return null;
            const d = new Date(this.tgl);
            if (isNaN(d.getTime())) return null;
            const now = new Date();
            const diffMs = now - d;
            const diffYears = Math.max(0, (diffMs / (1000 * 60 * 60 * 24 * 365.25))).toFixed(1);
            let retensi = 'Aktif (Berkas Operasional Cabang)';
            let badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
            let dot = 'bg-emerald-500';
            if (diffYears > 5.0) {
                retensi = 'Jatuh Tempo Retensi ANRI (Memenuhi Syarat Usul Musnah)';
                badge = 'bg-rose-50 text-rose-700 border-rose-200';
                dot = 'bg-rose-500';
            } else if (diffYears > 2.0) {
                retensi = 'Inaktif (Penyimpanan Fisik di Gudang Arsip)';
                badge = 'bg-amber-50 text-amber-700 border-amber-200';
                dot = 'bg-amber-500';
            }
            return { years: diffYears, retensi: retensi, badge: badge, dot: dot };
        }
    }">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-xl border border-gray-200">
                <div class="p-8 text-gray-900">
                    
                    <x-flash />

                    <form action="{{ route('arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data" onsubmit="AppDialog.loading('Memperbarui Data Arsip...', 'Sedang menyimpan perubahan data arsip...')">
                        @csrf
                        @method('PUT')
                        
                        <!-- BAGIAN 1: IDENTITAS BERKAS & VOUCHER LPK -->
                        <div class="mb-8">
                            <h3 class="text-base font-extrabold text-emerald-800 pb-2 border-b border-emerald-100 flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span>1. Identitas Berkas &amp; Voucher LPK</span>
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Kode Klasifikasi <span class="text-rose-500">*</span></label>
                                    <input type="text" name="kode_berkas" value="{{ old('kode_berkas', $arsip->kode_berkas) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" required>
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nomor Penetapan</label>
                                    <input type="text" name="nomor_penetapan" value="{{ old('nomor_penetapan', $arsip->nomor_penetapan) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" placeholder="Contoh: KL26010202701757">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Kode Transaksi Voucher</label>
                                    <input type="text" name="kode_transaksi" value="{{ old('kode_transaksi', $arsip->kode_transaksi) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" placeholder="Contoh: 06-01-2026 00303 000281001">
                                </div>
                            </div>

                            <!-- Input Tanggal Berkas & Kalkulator Umur Otomatis -->
                            <div class="mt-4 p-4 bg-emerald-50/50 rounded-xl border border-emerald-100">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-1">Tanggal Berkas / Penetapan (Penentu Umur Arsip)</label>
                                        <input type="date" name="tanggal_berkas" x-model="tgl" max="{{ now()->toDateString() }}" class="border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm">
                                        <p class="text-[11px] text-gray-500 mt-1">Tanggal ini dipakai sistem untuk menghitung umur berkas dan siklus retensi ANRI secara otomatis.</p>
                                    </div>

                                    <div>
                                        <label class="block text-gray-600 text-xs font-bold mb-1">Hasil Perhitungan Umur &amp; Jadwal Retensi (JRA):</label>
                                        <template x-if="infoUmur()">
                                            <div class="p-2.5 rounded-lg border text-xs flex items-center justify-between" :class="infoUmur().badge">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-2 h-2 rounded-full" :class="infoUmur().dot"></span>
                                                    <span class="font-extrabold" x-text="'Umur: ' + infoUmur().years + ' Tahun'"></span>
                                                </div>
                                                <span class="font-semibold" x-text="infoUmur().retensi"></span>
                                            </div>
                                        </template>
                                        <template x-if="!infoUmur()">
                                            <div class="p-2.5 rounded-lg border border-dashed border-gray-200 text-xs text-gray-400 bg-white italic">
                                                Pilih tanggal di sebelah kiri untuk melihat estimasi umur berkas dan siklus retensi.
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BAGIAN 2: URAIAN TENAGA KERJA & PERUSAHAAN -->
                        <div class="mb-8">
                            <h3 class="text-base font-extrabold text-emerald-800 pb-2 border-b border-emerald-100 flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>2. Uraian Tenaga Kerja &amp; Perusahaan</span>
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nomor KPJ (Kartu Peserta Jamsostek)</label>
                                    <input type="text" name="nomor_kpj" x-model="nomorKpj" @input="updateNamaBerkas()" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" placeholder="Contoh: 24108186470">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nama Tenaga Kerja</label>
                                    <input type="text" name="nama_tenaga_kerja" x-model="namaTk" @input="updateNamaBerkas()" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" placeholder="Contoh: FERRY">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nama Perusahaan / Pemberi Kerja</label>
                                    <input type="text" name="nama_perusahaan" x-model="namaPt" @input="updateNamaBerkas()" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" placeholder="Contoh: KWK JAKARTA TIMUR 2">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Judul / Uraian Berkas Lengkap <span class="text-rose-500">*</span></label>
                                    <input type="text" name="nama_berkas" x-model="namaBerkas" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" required>
                                </div>
                            </div>
                        </div>

                        <!-- BAGIAN 3: RINCIAN PEMBAYARAN & FINANSIAL -->
                        <div class="mb-8">
                            <h3 class="text-base font-extrabold text-emerald-800 pb-2 border-b border-emerald-100 flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span>3. Rincian Pembayaran (Voucher Finansial)</span>
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Jumlah Bayar (Rp)</label>
                                    <input type="number" step="0.01" name="jumlah_bayar" value="{{ old('jumlah_bayar', $arsip->jumlah_bayar) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" placeholder="0">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">PPh. 21 (Rp)</label>
                                    <input type="number" step="0.01" name="pph_21" value="{{ old('pph_21', $arsip->pph_21) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" placeholder="0">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Bank Penerima</label>
                                    <input type="text" name="bank" value="{{ old('bank', $arsip->bank) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" placeholder="Contoh: BANK BCA">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nomor Rekening Penerima</label>
                                    <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening', $arsip->nomor_rekening) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition font-mono text-sm" placeholder="Contoh: 5820645283">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Atas Nama Rekening</label>
                                    <input type="text" name="atas_nama" value="{{ old('atas_nama', $arsip->atas_nama) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" placeholder="Contoh: FERRY">
                                </div>
                            </div>
                        </div>

                        <!-- BAGIAN 4: FISIK & LOKASI PENYIMPANAN DI GUDANG -->
                        <div class="mb-8">
                            <h3 class="text-base font-extrabold text-emerald-800 pb-2 border-b border-emerald-100 flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span>4. Lokasi Penyimpanan Fisik &amp; Keterangan</span>
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Ruangan <span class="text-rose-500">*</span></label>
                                    <select id="ruangan-select" name="ruangan" required class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm">
                                        <option value="">-- Pilih Ruangan --</option>
                                        <option value="Ruang Arsip Kecil" {{ old('ruangan', $arsip->ruangan) == 'Ruang Arsip Kecil' ? 'selected' : '' }}>Ruang Arsip Kecil</option>
                                        <option value="Ruang Arsip Kepesertaan" {{ old('ruangan', $arsip->ruangan) == 'Ruang Arsip Kepesertaan' ? 'selected' : '' }}>Ruang Arsip Kepesertaan</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Rak <span class="text-rose-500">*</span></label>
                                    <input type="text" name="rak" value="{{ old('rak', $arsip->rak) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" required>
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Baris <span class="text-rose-500">*</span></label>
                                    <select id="baris-select" name="baris" data-selected="{{ old('baris', $arsip->baris) }}" required class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm">
                                        <option value="">Pilih Ruangan...</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nomor Box <span class="text-rose-500">*</span></label>
                                    <input type="text" name="box" value="{{ old('box', $arsip->box) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Tingkat Perkembangan</label>
                                    <select name="tingkat_perkembangan" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm">
                                        <option value="ASLI" {{ old('tingkat_perkembangan', $arsip->tingkat_perkembangan) == 'ASLI' ? 'selected' : '' }}>ASLI</option>
                                        <option value="SALINAN" {{ old('tingkat_perkembangan', $arsip->tingkat_perkembangan) == 'SALINAN' ? 'selected' : '' }}>SALINAN</option>
                                        <option value="TEMBUSAN" {{ old('tingkat_perkembangan', $arsip->tingkat_perkembangan) == 'TEMBUSAN' ? 'selected' : '' }}>TEMBUSAN</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Jumlah Lembar / Berkas</label>
                                    <input type="number" min="1" name="jumlah_lembar" value="{{ old('jumlah_lembar', $arsip->jumlah_lembar ?? 1) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm">
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Keterangan Tambahan</label>
                                    <input type="text" name="keterangan" value="{{ old('keterangan', $arsip->keterangan) }}" class="border-gray-300 rounded-lg w-full py-2.5 px-4 text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition text-sm" placeholder="Catatan berkas...">
                                </div>
                            </div>
                        </div>

                        <!-- BAGIAN 5: UPLOAD SOFTCOPY DIGITAL -->
                        <div class="mb-8 bg-slate-50 p-5 rounded-xl border border-slate-200">
                            <label class="block text-slate-700 text-sm font-bold mb-2">Softcopy / Dokumen Scan Digital</label>
                            @if($arsip->file_dokumen)
                                <div class="mb-3 space-y-2">
                                    <p class="text-sm text-slate-600">
                                        File saat ini:
                                        <a href="{{ route('arsip.file', $arsip->id) }}" target="_blank" class="text-emerald-700 hover:underline font-bold inline-flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            <span>Lihat Dokumen Digital</span>
                                        </a>
                                        <span class="text-slate-400">&middot; unggah file baru di bawah untuk menggantinya</span>
                                    </p>
                                    <label class="inline-flex items-center gap-2 text-sm text-rose-600 cursor-pointer">
                                        <input type="checkbox" name="hapus_file" value="1" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                                        <span>Hapus file dokumen digital ini</span>
                                    </label>
                                </div>
                            @endif
                            <input type="file" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-300 rounded-lg p-1.5 focus:ring-emerald-500 focus:border-emerald-500 transition bg-white cursor-pointer">
                            <p class="text-xs text-slate-500 mt-2">Format yang didukung: PDF, JPG, PNG. Ukuran maksimal: 10MB.</p>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('arsip.index') }}" class="text-gray-500 hover:text-gray-700 font-semibold px-4 py-2 transition text-sm">Batal</a>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm flex items-center gap-2 transition duration-200 text-sm cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                <span>Perbarui Data Arsip LPK</span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script JavaScript untuk form edit -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ruanganSelect = document.getElementById('ruangan-select');
            const barisSelect = document.getElementById('baris-select');
            const selectedBaris = barisSelect.getAttribute('data-selected');

            const kapasitasRuangan = {
                'Ruang Arsip Kecil': 4,
                'Ruang Arsip Kepesertaan': 6
            };

            function updateBaris() {
                const ruanganTerpilih = ruanganSelect.value;
                const maksimalBaris = kapasitasRuangan[ruanganTerpilih] || 0;

                barisSelect.innerHTML = '';
                barisSelect.classList.remove('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');

                if (maksimalBaris > 0) {
                    barisSelect.disabled = false;
                    barisSelect.appendChild(new Option('-- Pilih Baris --', ''));

                    for (let i = 1; i <= maksimalBaris; i++) {
                        const option = new Option(`Baris ${i}`, i);
                        if (i == selectedBaris) {
                            option.selected = true;
                        }
                        barisSelect.appendChild(option);
                    }
                } else {
                    barisSelect.disabled = true;
                    barisSelect.classList.add('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
                    barisSelect.appendChild(new Option('Pilih Ruangan...', ''));
                }
            }

            ruanganSelect.addEventListener('change', updateBaris);
            
            if(ruanganSelect.value) {
                updateBaris();
            }
        });
    </script>
</x-app-layout>
