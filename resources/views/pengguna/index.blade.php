<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
            <div>
                <h2 class="font-black text-xl text-white leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span>Kelola Rekan Tim Kearsipan</span>
                </h2>
                <p class="text-xs text-emerald-100/90 mt-1">Daftar rekan kerja pengelola depo kearsipan Kantor Cabang Jakarta Rawamangun. Seluruh anggota tim bekerja setara dengan akses penuh.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="px-3.5 py-2 text-xs font-bold text-white bg-emerald-700/80 hover:bg-emerald-800 rounded-xl transition shadow-2xs inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8" x-data="{
        showCreateModal: false,
        showEditModal: false,
        editUser: { id: null, name: '', email: '' },
        openEdit(user) {
            this.editUser = { id: user.id, name: user.name, email: user.email };
            this.showEditModal = true;
        }
    }">
        <div class="max-w-7xl 2xl:max-w-[96rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash />

            <!-- 1. STATS BANNER: TIM KEARSIPAN -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Card 1: Total Rekan Tim -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Total Rekan Tim</span>
                        <div class="font-black text-2xl text-slate-900">{{ $users->total() }} Orang</div>
                        <span class="text-[11px] text-emerald-700 font-semibold mt-1 block">Akses &amp; Tugas Depo Setara</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>

                <!-- Card 2: Akun Anda Saat Ini -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Sesi Akun Anda</span>
                        <div class="font-black text-base text-slate-900 leading-snug truncate max-w-[220px]">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-500 font-mono mt-0.5 truncate max-w-[220px]">{{ auth()->user()->email }}</div>
                        
                        @if(auth()->user()->isAdminUtama())
                            <span class="inline-flex items-center gap-1 mt-2 px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                <span>Admin Utama (Otoritas Penuh)</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 mt-2 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Rekan Tim Kearsipan</span>
                            </span>
                        @endif
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 border border-teal-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Card 3: Proteksi Hak Hapus Terkendali -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Keamanan Akun</span>
                        <div class="font-extrabold text-sm text-slate-900 leading-snug">Proteksi Hapus Terkendali</div>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Hak menghapus akun dibatasi khusus hanya untuk Admin Utama agar tidak terjadi salah klik atau saling hapus akun.</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>

            </div>

            <!-- 2. TABEL DAFTAR REKAN TIM KEARSIPAN -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span>Daftar Rekan Tim Kearsipan</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Nama rekan tim di bawah ini yang akan otomatis muncul pada saat peng-ACC-an dan pengelolaan berkas.</p>
                    </div>

                    <button type="button" @click="showCreateModal = true" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        <span>+ Tambah Rekan Tim Baru</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Nama Rekan Tim (Identitas ACC)</th>
                                <th class="py-3.5 px-4 font-bold">Email Login Dinas</th>
                                <th class="py-3.5 px-4 font-bold">Terdaftar Sejak</th>
                                <th class="py-3.5 px-4 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                                @php
                                    $isMe = $user->id === auth()->id();
                                    $isPrimaryAdmin = $user->isAdminUtama();
                                    $canIEdit = auth()->user()->isAdminUtama() || $isMe;
                                    $canIDelete = auth()->user()->isAdminUtama() && ! $isMe && ! $isPrimaryAdmin;
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors {{ $isMe ? 'bg-emerald-50/30' : '' }}">
                                    <!-- Nama Rekan Tim -->
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full {{ $isPrimaryAdmin ? 'bg-purple-600 text-white' : 'bg-emerald-600 text-white' }} font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="font-extrabold text-slate-900 flex items-center gap-1.5">
                                                    <span>{{ $user->name }}</span>
                                                    @if($isMe)
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">Anda</span>
                                                    @endif
                                                    @if($isPrimaryAdmin)
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-200">Admin Utama</span>
                                                    @endif
                                                </div>
                                                <span class="text-[11px] text-slate-400 font-medium">Tim Kearsipan Rawamangun</span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Email Dinas -->
                                    <td class="py-3.5 px-4 font-mono text-slate-600">
                                        {{ $user->email }}
                                    </td>

                                    <!-- Tanggal Terdaftar -->
                                    <td class="py-3.5 px-4 text-slate-500 text-xs">
                                        {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                                    </td>

                                    <!-- Aksi -->
                                    <td class="py-3.5 px-4 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            
                                            <!-- Tombol Edit / Reset Password -->
                                            @if($canIEdit)
                                                <button type="button"
                                                        @click="openEdit({{ json_encode(['id' => $user->id, 'name' => $user->name, 'email' => $user->email]) }})"
                                                        title="{{ $isMe ? 'Ubah profil / kata sandi Anda' : 'Ubah data / Reset kata sandi rekan tim' }}"
                                                        class="p-1.5 text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition border border-slate-200 cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </button>
                                            @else
                                                <span class="p-1.5 text-slate-300 cursor-not-allowed" title="Hanya pemilik akun atau Admin Utama yang dapat mengubah profil ini">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                </span>
                                            @endif

                                            <!-- Tombol Hapus Akun (Khusus Admin Utama) -->
                                            @if(auth()->user()->isAdminUtama())
                                                @if($canIDelete)
                                                    <form action="{{ route('pengguna.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun rekan tim {{ addslashes($user->name) }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                title="Hapus akun dari tim kearsipan"
                                                                class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition border border-rose-200 cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="p-1.5 text-slate-300 cursor-not-allowed" title="{{ $isMe ? 'Anda tidak dapat menghapus akun Anda sendiri' : 'Akun Admin Utama dilindungi' }}">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </span>
                                                @endif
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400 text-xs">
                                        Belum ada akun rekan tim terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- 3. MODAL TAMBAH REKAN TIM BARU -->
        <div x-show="showCreateModal" 
             x-cloak 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
             @keydown.escape.window="showCreateModal = false">
            
            <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden border border-slate-200"
                 @click.outside="showCreateModal = false">
                
                <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-800 text-white flex items-center justify-between">
                    <h3 class="font-bold text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        <span>Daftarkan Rekan Tim Baru</span>
                    </h3>
                    <button type="button" @click="showCreateModal = false" class="text-emerald-100 hover:text-white text-lg font-bold">&times;</button>
                </div>

                <form action="{{ route('pengguna.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Rekan Tim <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="Contoh: Fajar Dwi Prasetyo" value="{{ old('name') }}"
                               class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                        <p class="text-[11px] text-slate-400 mt-1">Nama ini yang akan tercatat di sistem saat rekan menyetujui / meng-ACC berkas.</p>
                    </div>

                    <!-- Email Dinas BPJS -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Dinas Login <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" required placeholder="Contoh: nama.staf@bpjsketenagakerjaan.go.id" value="{{ old('email') }}"
                               class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- Kata Sandi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Awal <span class="text-rose-500">*</span></label>
                            <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                            <input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi kata sandi"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-[11px] text-emerald-800 flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Setelah disimpan, rekan baru dapat langsung login menggunakan email &amp; sandi di atas. Seluruh anggota tim memiliki akses penuh dan setara dalam mengelola depo.</span>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-xs">
                            Simpan &amp; Aktifkan Akun
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- 4. MODAL EDIT / RESET KATA SANDI -->
        <div x-show="showEditModal" 
             x-cloak 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
             @keydown.escape.window="showEditModal = false">
            
            <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden border border-slate-200"
                 @click.outside="showEditModal = false">
                
                <div class="px-6 py-4 bg-gradient-to-r from-emerald-700 to-teal-800 text-white flex items-center justify-between">
                    <h3 class="font-bold text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        <span>Ubah Data / Reset Sandi Rekan Tim</span>
                    </h3>
                    <button type="button" @click="showEditModal = false" class="text-emerald-100 hover:text-white text-lg font-bold">&times;</button>
                </div>

                <form :action="'{{ url('pengguna') }}/' + editUser.id" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Rekan Tim <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" x-model="editUser.name" required
                               class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- Email Dinas -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Dinas Login <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" x-model="editUser.email" required
                               class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- Reset Kata Sandi (Opsional) -->
                    <div class="pt-2 border-t border-slate-100">
                        <span class="block text-xs font-bold text-slate-700 mb-1">Reset Kata Sandi (Opsional)</span>
                        <p class="text-[11px] text-slate-400 mb-3">Kosongkan jika tidak ingin mengubah kata sandi.</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kata Sandi Baru</label>
                                <input type="password" name="password" minlength="8" placeholder="Kosongkan jika tetap"
                                       class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ulangi Sandi Baru</label>
                                <input type="password" name="password_confirmation" minlength="8" placeholder="Ulangi jika diisi"
                                       class="w-full text-xs rounded-xl border-slate-300 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-xs">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</x-app-layout>
