<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh rekan tim kearsipan.
     */
    public function index()
    {
        $users = User::orderBy('id', 'asc')->paginate(15);

        return view('pengguna.index', compact('users'));
    }

    /**
     * Daftarkan rekan tim kearsipan baru ke dalam sistem.
     * Siapa pun rekan tim yang sedang login dapat mendaftarkan orang baru saat bergabung ke depo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        ActivityLog::catat(
            'TAMBAH ANGGOTA TIM',
            'mendaftarkan rekan tim kearsipan baru: ' . $user->name . ' (' . $user->email . ').'
        );

        return redirect()->route('pengguna.index')->with('success', 'Akun rekan tim baru (' . $user->name . ') berhasil dibuat! Rekan dapat langsung login.');
    }

    /**
     * Perbarui data rekan tim / reset kata sandi.
     * Admin Utama bisa mengedit siapa saja; Rekan biasa hanya bisa mengedit akunnya sendiri.
     */
    public function update(Request $request, User $pengguna)
    {
        if (! auth()->user()->isAdminUtama() && auth()->id() !== $pengguna->id) {
            return redirect()->route('pengguna.index')->with('error', 'Anda hanya memiliki izin untuk memperbarui profil dan kata sandi akun Anda sendiri.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($pengguna->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $pengguna->name = $validated['name'];
        $pengguna->email = $validated['email'];

        if (! empty($validated['password'])) {
            $pengguna->password = Hash::make($validated['password']);
        }

        $pengguna->save();

        ActivityLog::catat(
            'UBAH DATA REKAN TIM',
            'memperbarui data akun: ' . $pengguna->name . ' (' . $pengguna->email . ').'
        );

        return redirect()->route('pengguna.index')->with('success', 'Data akun ' . $pengguna->name . ' berhasil diperbarui!');
    }

    /**
     * Hapus akun rekan tim kearsipan.
     * KHUSUS: Hanya Admin Utama (Fajar) yang berwenang menghapus akun.
     */
    public function destroy(User $pengguna)
    {
        // 1. Validasi otoritas: hanya Admin Utama yang boleh menghapus
        if (! auth()->user()->isAdminUtama()) {
            return redirect()->route('pengguna.index')->with('error', 'Akses ditolak: Hanya Admin Utama yang memiliki hak otoritas untuk menghapus akun anggota tim kearsipan.');
        }

        // 2. Mencegah menghapus akun sendiri agar tidak terkunci
        if ($pengguna->id === auth()->id()) {
            return redirect()->route('pengguna.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif login.');
        }

        // 3. Mencegah menghapus akun Admin Utama
        if ($pengguna->isAdminUtama()) {
            return redirect()->route('pengguna.index')->with('error', 'Akun Admin Utama tidak dapat dihapus demi keamanan dan keutuhan sistem.');
        }

        // 4. Mencegah menghapus jika tersisa hanya 1 orang di tim
        if (User::count() <= 1) {
            return redirect()->route('pengguna.index')->with('error', 'Tidak dapat menghapus akun ini karena merupakan satu-satunya anggota tim kearsipan yang tersisa.');
        }

        $nama = $pengguna->name;
        $email = $pengguna->email;

        $pengguna->delete();

        ActivityLog::catat(
            'HAPUS ANGGOTA TIM',
            'menghapus akun rekan tim kearsipan: ' . $nama . ' (' . $email . ').'
        );

        return redirect()->route('pengguna.index')->with('success', 'Akun rekan tim (' . $nama . ') berhasil dihapus dari sistem!');
    }
}
