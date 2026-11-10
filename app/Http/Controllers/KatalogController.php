<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;

/**
 * Halaman katalog PUBLIK (tanpa login) untuk karyawan mencari lokasi fisik arsip.
 */
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $arsips = Arsip::filter($request->only('search', 'ruangan', 'status'))
            ->orderBy('kode_berkas')
            ->paginate(15)
            ->withQueryString();

        $ruangans = Arsip::select('ruangan')->distinct()->pluck('ruangan');

        return view('katalog', compact('arsips', 'ruangans'));
    }

    public function show(string $id)
    {
        $arsip = Arsip::findOrFail($id);

        return view('katalog-detail', compact('arsip'));
    }

    public function scan()
    {
        return view('scan-qr');
    }

    /**
     * Endpoint API pencarian cepat untuk Mode Scanner Beruntun (Continuous Stock Opname)
     */
    public function lookup(Request $request)
    {
        $code = trim($request->input('code', ''));
        if (!$code) {
            return response()->json(['found' => false, 'message' => 'Kode kosong.'], 400);
        }

        // 1. Ekstrak ID jika merupakan URL berkas /katalog/{id}
        $id = null;
        if (preg_match('/\/katalog\/(\d+)/', $code, $m)) {
            $id = $m[1];
        }

        $arsip = null;
        if ($id) {
            $arsip = Arsip::find($id);
        }

        // 2. Cari berdasarkan kode berkas, nomor penetapan, atau kode transaksi
        if (!$arsip) {
            $cleanCode = urldecode($code);
            $arsip = Arsip::where('kode_berkas', $cleanCode)
                ->orWhere('nomor_penetapan', $cleanCode)
                ->orWhere('kode_transaksi', $cleanCode)
                ->first();
        }

        // 3. Deteksi jika kode merupakan URL Box: /box?ruangan=...&rak=...&baris=...&box=...
        $boxParams = [];
        if (str_contains($code, 'box?')) {
            $parsedUrl = parse_url($code);
            if (!empty($parsedUrl['query'])) {
                parse_str($parsedUrl['query'], $boxParams);
            }
        }

        if ($arsip) {
            return response()->json([
                'found' => true,
                'type' => 'berkas',
                'id' => $arsip->id,
                'kode_berkas' => $arsip->kode_berkas,
                'nomor_penetapan' => $arsip->nomor_penetapan ?? '-',
                'nama_tenaga_kerja' => $arsip->nama_tenaga_kerja ?? $arsip->nama_berkas,
                'nomor_kpj' => $arsip->nomor_kpj ?? '-',
                'nama_perusahaan' => $arsip->nama_perusahaan ?? '-',
                'program' => $arsip->program ?? 'JHT',
                'ruangan' => $arsip->ruangan,
                'rak' => $arsip->rak,
                'baris' => $arsip->baris,
                'box' => $arsip->box,
                'status' => $arsip->status,
                'jumlah_bayar' => $arsip->formatted_jumlah_bayar,
                'url' => route('katalog.show', $arsip->id),
            ]);
        }

        if (!empty($boxParams['box'])) {
            $ruangan = $boxParams['ruangan'] ?? '';
            $rak = $boxParams['rak'] ?? '';
            $baris = $boxParams['baris'] ?? '';
            $box = $boxParams['box'];

            $berkasDiBox = Arsip::where('ruangan', $ruangan)
                ->where('rak', $rak)
                ->where('baris', $baris)
                ->where('box', $box)
                ->get();

            return response()->json([
                'found' => true,
                'type' => 'box',
                'ruangan' => $ruangan,
                'rak' => $rak,
                'baris' => $baris,
                'box' => $box,
                'total_berkas' => $berkasDiBox->count(),
                'tersedia' => $berkasDiBox->where('status', 'Tersedia')->count(),
                'dipinjam' => $berkasDiBox->where('status', 'Dipinjam')->count(),
                'url' => route('katalog.box', $boxParams),
            ]);
        }

        return response()->json([
            'found' => false,
            'raw_code' => $code,
            'message' => 'Berkas atau Box tidak ditemukan di database.',
        ]);
    }
}
