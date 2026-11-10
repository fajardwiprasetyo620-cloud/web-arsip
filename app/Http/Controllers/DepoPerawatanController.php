<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DepoPerawatan;
use Illuminate\Http\Request;

class DepoPerawatanController extends Controller
{
    public function index()
    {
        $perawatans = DepoPerawatan::orderBy('jadwal_berikutnya', 'asc')->get();

        $terdekat = $perawatans->sortBy('jadwal_berikutnya')->first();

        return view('depo.perawatan', compact('perawatans', 'terdekat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ruangan' => 'required|string|max:100',
            'jenis_perawatan' => 'required|string|max:255',
            'tanggal_pelaksanaan' => 'required|date',
            'jadwal_berikutnya' => 'required|date|after_or_equal:tanggal_pelaksanaan',
            'pelaksana' => 'required|string|max:255',
            'petugas_pengawas' => 'nullable|string|max:255',
            'status' => 'required|string|in:Selesai,Terjadwal,Menunggu',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $data['petugas_pengawas'] = $data['petugas_pengawas'] ?: auth()->user()->name;

        DepoPerawatan::create($data);

        ActivityLog::catat(
            'PERAWATAN DEPO',
            'mencatat perawatan kearsipan: ' . $data['jenis_perawatan'] . ' di ' . $data['ruangan'] . '.'
        );

        return redirect()->route('depo.perawatan.index')->with('success', 'Catatan pemeliharaan depo berhasil ditambahkan!');
    }

    public function destroy(DepoPerawatan $depoPerawatan)
    {
        $jenis = $depoPerawatan->jenis_perawatan;
        $ruang = $depoPerawatan->ruangan;

        $depoPerawatan->delete();

        ActivityLog::catat(
            'HAPUS PERAWATAN DEPO',
            'menghapus log pemeliharaan depo: ' . $jenis . ' (' . $ruang . ').'
        );

        return redirect()->route('depo.perawatan.index')->with('success', 'Catatan pemeliharaan berhasil dihapus!');
    }
}
