<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
            <div>
                <h2 class="font-black text-xl text-white leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span>Pemeliharaan &amp; Fumigasi Depo (Standar ANRI)</span>
                </h2>
                <p class="text-xs text-emerald-100/90 mt-1">Jadwal perawatan berkala fisik arsip: fumigasi anti-rayap, vacuum cleaning berkas, dan kalibrasi sensor lingkungan depo.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="px-3.5 py-2 text-xs font-bold text-white bg-emerald-700/80 hover:bg-emerald-800 rounded-xl transition shadow-2xs inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8" x-data="{ showModal: false }">
        <div class="max-w-7xl 2xl:max-w-[96rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash />

            <!-- 1. STATS BANNER: STATUS PEMELIHARAAN DEPO -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Card 1: Jadwal Berikutnya -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Perawatan Terdekat</span>
                        @if($terdekat)
                            <div class="font-extrabold text-sm text-slate-900 leading-snug truncate max-w-[220px]" title="{{ $terdekat->jenis_perawatan }}">
                                {{ $terdekat->jenis_perawatan }}
                            </div>
                            <div class="mt-2 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold border {{ $terdekat->status_jadwal_badge }}">
                                    {{ $terdekat->status_jadwal_label }}
                                </span>
                                <span class="text-xs text-slate-500 font-mono">{{ \Carbon\Carbon::parse($terdekat->jadwal_berikutnya)->format('d M Y') }}</span>
                            </div>
                        @else
                            <div class="text-sm font-semibold text-slate-400">Belum ada jadwal</div>
                        @endif
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>

                <!-- Card 2: Standar Mikroklimat ANRI -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Standar Lingkungan ANRI</span>
                        <div class="flex items-center gap-3 mt-1">
                            <div>
                                <span class="text-[10px] text-slate-400 block font-mono">SUHU</span>
                                <span class="font-black text-base text-emerald-700">20°C &plusmn; 2°C</span>
                            </div>
                            <span class="text-slate-300 font-light">&bull;</span>
                            <div>
                                <span class="text-[10px] text-slate-400 block font-mono">KELEMBABAN</span>
                                <span class="font-black text-base text-emerald-700">50% &plusmn; 5% RH</span>
                            </div>
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">AC Precision &bull; Dehumidifier Aktif</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 border border-teal-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                </div>

                <!-- Card 3: Total Log Pemeliharaan -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Total Pemeliharaan Tercatat</span>
                        <div class="font-black text-2xl text-slate-900">{{ $perawatans->count() }} Kegiatan</div>
                        <span class="text-[11px] text-emerald-700 font-semibold mt-1 block">Tersertifikasi &bull; Berita Acara Tersimpan</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                </div>

            </div>

            <!-- 2. TABEL LOG PEMELIHARAAN FISIK ARSIP -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span>Riwayat &amp; Jadwal Berkala Pemeliharaan Depo</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Pemantauan siklus fumigasi anti-hama dan preservasi fisik kertas dokumen di depo kearsipan.</p>
                    </div>

                    <button type="button" @click="showModal = true" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Catat Perawatan Baru</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Jenis Pemeliharaan</th>
                                <th class="py-3.5 px-4 font-bold">Ruangan Depo</th>
                                <th class="py-3.5 px-4 font-bold">Tgl Pelaksanaan</th>
                                <th class="py-3.5 px-4 font-bold">Jadwal Berikutnya</th>
                                <th class="py-3.5 px-4 font-bold">Pelaksana / Vendor</th>
                                <th class="py-3.5 px-4 font-bold">Pengawas</th>
                                <th class="py-3.5 px-4 font-bold text-center">Status</th>
                                <th class="py-3.5 px-4 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($perawatans as $item)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4 font-semibold text-slate-900">
                                        <div>{{ $item->jenis_perawatan }}</div>
                                        @if($item->catatan)
                                            <div class="text-[11px] font-normal text-slate-500 mt-0.5 max-w-xs leading-relaxed">{{ $item->catatan }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-medium text-slate-700">
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-slate-800 border border-slate-200">
                                            {{ $item->ruangan }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-mono text-xs whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-mono text-xs font-bold text-slate-800">{{ \Carbon\Carbon::parse($item->jadwal_berikutnya)->format('d M Y') }}</div>
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold border {{ $item->status_jadwal_badge }}">
                                            {{ $item->status_jadwal_label }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs">
                                        {{ $item->pelaksana }}
                                    </td>
                                    <td class="py-3.5 px-4 text-xs font-medium text-slate-600">
                                        {{ $item->petugas_pengawas ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <form action="{{ route('depo.perawatan.destroy', $item->id) }}" method="POST" class="inline m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="konfirmasiAksi(event, 'Hapus catatan perawatan ini dari riwayat?', this.closest('form'))" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus catatan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat pemeliharaan depo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL: CATAT PERAWATAN BARU -->
            <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs">
                <div @click.away="showModal = false" class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200">
                    
                    <div class="px-5 py-4 bg-gradient-to-r from-emerald-800 to-teal-800 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <h3 class="font-bold text-base text-white">Catat Pemeliharaan Depo</h3>
                        </div>
                        <button type="button" @click="showModal = false" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form action="{{ route('depo.perawatan.store') }}" method="POST" class="p-5 space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Ruangan Depo</label>
                            <select name="ruangan" required class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="Ruang Arsip Kecil">Ruang Arsip Kecil</option>
                                <option value="Ruang Arsip Kepesertaan">Ruang Arsip Kepesertaan</option>
                                <option value="Semua Ruangan Depo">Semua Ruangan Depo</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Pemeliharaan</label>
                            <input type="text" name="jenis_perawatan" required placeholder="Contoh: Fumigasi Anti-Rayap & Kutu Buku ANRI" class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tgl Pelaksanaan</label>
                                <input type="date" name="tanggal_pelaksanaan" required value="{{ date('Y-m-d') }}" class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500 font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jadwal Berikutnya</label>
                                <input type="date" name="jadwal_berikutnya" required value="{{ date('Y-m-d', strtotime('+6 months')) }}" class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500 font-mono">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pelaksana / Vendor</label>
                                <input type="text" name="pelaksana" required placeholder="Nama Vendor / Tim Internal" class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Petugas Pengawas</label>
                                <input type="text" name="petugas_pengawas" value="{{ auth()->user()->name }}" class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status Kegiatan</label>
                            <select name="status" required class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="Selesai">Selesai</option>
                                <option value="Terjadwal">Terjadwal</option>
                                <option value="Menunggu">Menunggu Vendor</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan &amp; Hasil Preservasi</label>
                            <textarea name="catatan" rows="2" placeholder="Catatan kondisi fisik berkas, pemakaian obat anti-rayap, dll." class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button" @click="showModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-xs">
                                Simpan Catatan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
