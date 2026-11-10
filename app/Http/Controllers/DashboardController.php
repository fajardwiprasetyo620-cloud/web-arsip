<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return $this->index();
    }

    public function index()
    {
        // Satu query untuk tiga angka ringkasan
        $stat = Arsip::selectRaw("COUNT(*) AS total,
            COALESCE(SUM(status = 'Tersedia'), 0) AS tersedia,
            COALESCE(SUM(status = 'Dipinjam'), 0) AS dipinjam")->first();

        $arsipPerRuangan = Arsip::select('ruangan', DB::raw('COUNT(*) AS total'))
            ->groupBy('ruangan')
            ->get();

        // Data kapasitas ruang & rak fisik (1 query in-memory collection)
        $kapasitasRuang = [];
        $semuaArsip = Arsip::all();

        foreach (Arsip::KAPASITAS_BARIS as $ruang => $maxBaris) {
            $arsipRuang = $semuaArsip->where('ruangan', $ruang);
            $raks = ['Rak A', 'Rak B', 'Rak C', 'Rak D'];
            $rakData = [];

            foreach ($raks as $rak) {
                $arsipRak = $arsipRuang->where('rak', $rak);
                $barisList = [];

                for ($b = 1; $b <= $maxBaris; $b++) {
                    $inBaris = $arsipRak->where('baris', $b);
                    $boxes = $inBaris->pluck('box')->unique()->values()->all();
                    $boxDetails = [];
                    foreach ($boxes as $boxName) {
                        $boxDetails[] = [
                            'name' => $boxName,
                            'count' => $inBaris->where('box', $boxName)->count(),
                        ];
                    }
                    $barisList[$b] = [
                        'total_arsip' => $inBaris->count(),
                        'total_box' => count($boxes),
                        'boxes' => $boxes,
                        'box_details' => $boxDetails,
                    ];
                }

                $barisTerisi = count(array_filter($barisList, fn ($item) => $item['total_arsip'] > 0));
                $persenTerisi = round(($barisTerisi / $maxBaris) * 100);

                $rakData[$rak] = [
                    'total_arsip' => $arsipRak->count(),
                    'total_box' => $arsipRak->pluck('box')->unique()->count(),
                    'baris_terisi' => $barisTerisi,
                    'max_baris' => $maxBaris,
                    'persen' => $persenTerisi,
                    'detail_baris' => $barisList,
                ];
            }

            $kapasitasRuang[$ruang] = [
                'max_baris' => $maxBaris,
                'total_arsip' => $arsipRuang->count(),
                'total_box' => $arsipRuang->pluck('box')->unique()->count(),
                'raks' => $rakData,
            ];
        }

        // 1. Eksekutif Analytics: Komposisi Program BPJS Ketenagakerjaan
        $programMap = [
            'JHT'   => ['label' => 'JHT (Hari Tua)', 'color' => '#059669'],
            'JKK'   => ['label' => 'JKK (Kecelakaan)', 'color' => '#0284c7'],
            'JKM'   => ['label' => 'JKM (Kematian)', 'color' => '#7c3aed'],
            'JP'    => ['label' => 'JP (Pensiun)', 'color' => '#d97706'],
            'JKP'   => ['label' => 'JKP (Kehilangan Kerja)', 'color' => '#2563eb'],
            'PU'    => ['label' => 'PU (Penerima Upah)', 'color' => '#0d9488'],
            'BPU'   => ['label' => 'BPU (Bukan Penerima Upah)', 'color' => '#ea580c'],
            'JAKON' => ['label' => 'Jasa Konstruksi (Jakon)', 'color' => '#0891b2'],
            'KPS'   => ['label' => 'Kepesertaan', 'color' => '#10b981'],
            'KEU'   => ['label' => 'Keuangan', 'color' => '#e11d48'],
            'UMM'   => ['label' => 'Umum / SDM', 'color' => '#475569'],
        ];

        $programCounts = array_fill_keys(array_keys($programMap), 0);
        $programCounts['LAIN'] = 0;

        foreach ($semuaArsip as $a) {
            if (preg_match('/^([A-Za-z]+)/', (string) $a->kode_berkas, $m)) {
                $code = strtoupper($m[1]);
                if (isset($programCounts[$code])) {
                    $programCounts[$code]++;
                } else {
                    $programCounts['LAIN']++;
                }
            } else {
                $programCounts['LAIN']++;
            }
        }

        $chartProgramLabels = [];
        $chartProgramData = [];
        $chartProgramColors = [];

        foreach ($programCounts as $pCode => $count) {
            if ($count > 0) {
                $chartProgramLabels[] = $programMap[$pCode]['label'] ?? 'Lainnya';
                $chartProgramData[] = $count;
                $chartProgramColors[] = $programMap[$pCode]['color'] ?? '#94a3b8';
            }
        }

        // 2. Eksekutif Analytics: Tren Peminjaman & Pengembalian Bulanan (6 Bulan Terakhir)
        $trendLabels = [];
        $trendPinjam = [];
        $trendKembali = [];

        for ($i = 5; $i >= 0; $i--) {
            $d = now()->subMonths($i);
            $trendLabels[] = $d->translatedFormat('M Y');
            $startOfMonth = $d->copy()->startOfMonth()->toDateString();
            $endOfMonth = $d->copy()->endOfMonth()->toDateString();

            $trendPinjam[] = Peminjaman::whereBetween('tanggal_pinjam', [$startOfMonth, $endOfMonth])->count();
            $trendKembali[] = Peminjaman::whereNotNull('tanggal_kembali')
                ->whereBetween('tanggal_kembali', [$startOfMonth, $endOfMonth])
                ->count();
        }

        // 3. Statistik Siklus Retensi JRA ANRI
        $retensiCounts = [
            'aktif' => $semuaArsip->where('status_retensi', 'Aktif')->count(),
            'inaktif' => $semuaArsip->where('status_retensi', 'Inaktif')->count(),
            'jatuh_tempo' => $semuaArsip->where('status_retensi', 'Jatuh Tempo')->count(),
        ];

        // 4. Portofolio Nilai Finansial Voucher Jaminan Terarsip
        $totalNilaiJaminan = (float) $semuaArsip->sum('jumlah_bayar');
        $totalPph21 = (float) $semuaArsip->sum('pph_21');
        $totalVoucher = $semuaArsip->where('jumlah_bayar', '>', 0)->count();

        $portofolioProgram = [];
        foreach ($programMap as $pCode => $pInfo) {
            $berkasP = $semuaArsip->filter(fn ($a) => $a->program === $pCode);
            $totalBayarP = (float) $berkasP->sum('jumlah_bayar');
            $countP = $berkasP->count();

            if ($totalBayarP > 0 || $countP > 0) {
                $portofolioProgram[$pCode] = [
                    'label' => $pInfo['label'],
                    'color' => $pInfo['color'],
                    'total_bayar' => $totalBayarP,
                    'count' => $countP,
                ];
            }
        }

        return view('dashboard', [
            'totalArsip' => (int) $stat->total,
            'tersedia' => (int) $stat->tersedia,
            'dipinjam' => (int) $stat->dipinjam,
            'labelRuangan' => $arsipPerRuangan->pluck('ruangan')->toJson(),
            'dataRuangan' => $arsipPerRuangan->pluck('total')->toJson(),
            'chartProgramLabels' => json_encode($chartProgramLabels),
            'chartProgramData' => json_encode($chartProgramData),
            'chartProgramColors' => json_encode($chartProgramColors),
            'trendLabels' => json_encode($trendLabels),
            'trendPinjam' => json_encode($trendPinjam),
            'trendKembali' => json_encode($trendKembali),
            'retensiCounts' => $retensiCounts,
            'totalNilaiJaminan' => $totalNilaiJaminan,
            'totalPph21' => $totalPph21,
            'totalVoucher' => $totalVoucher,
            'portofolioProgram' => $portofolioProgram,
            'peminjamanTerbaru' => Peminjaman::with('arsip')->latest()->take(5)->get(),
            'jumlahTerlambat' => Peminjaman::terlambat()->count(),
            'peminjamanTerlambat' => Peminjaman::with('arsip')->terlambat()->orderBy('tenggat_waktu')->take(5)->get(),
            'kapasitasRuang' => $kapasitasRuang,
        ]);
    }

    /**
     * Cetak Laporan Eksekutif Kearsipan (Executive Summary PDF) Landscape A4
     */
    public function executivePdf()
    {
        $totalArsip = Arsip::count();
        $arsipTersedia = Arsip::where('status', 'Tersedia')->count();
        $arsipDipinjam = Arsip::where('status', 'Dipinjam')->count();
        $arsipDigital = Arsip::whereNotNull('file_dokumen')->count();
        $persenDigital = $totalArsip > 0 ? round(($arsipDigital / $totalArsip) * 100, 1) : 0;

        $jumlahTerlambat = Peminjaman::terlambat()->count();
        $terlambatList = Peminjaman::with('arsip')->terlambat()->orderBy('tenggat_waktu')->take(8)->get();

        $peminjamanPerDivisi = Peminjaman::select('divisi', DB::raw('COUNT(*) as total'))
            ->whereNotNull('divisi')
            ->groupBy('divisi')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $kapasitasRuang = [];
        $semuaArsip = Arsip::select('ruangan', 'rak', 'baris', 'box')->get();

        foreach (Arsip::KAPASITAS_BARIS as $ruang => $maxBaris) {
            $arsipRuang = $semuaArsip->where('ruangan', $ruang);
            $raks = ['Rak A', 'Rak B', 'Rak C', 'Rak D'];
            $rakList = [];

            foreach ($raks as $rak) {
                $arsipRak = $arsipRuang->where('rak', $rak);
                $barisTerisi = $arsipRak->pluck('baris')->unique()->count();
                $rakList[] = [
                    'nama' => $rak,
                    'total_arsip' => $arsipRak->count(),
                    'total_box' => $arsipRak->pluck('box')->unique()->count(),
                    'baris_terisi' => $barisTerisi,
                    'max_baris' => $maxBaris,
                    'persen' => round(($barisTerisi / $maxBaris) * 100),
                ];
            }

            $kapasitasRuang[] = [
                'ruangan' => $ruang,
                'total_arsip' => $arsipRuang->count(),
                'total_box' => $arsipRuang->pluck('box')->unique()->count(),
                'raks' => $rakList,
            ];
        }

        $pdf = Pdf::loadView('dashboard.executive-pdf', [
            'totalArsip' => $totalArsip,
            'arsipTersedia' => $arsipTersedia,
            'arsipDipinjam' => $arsipDipinjam,
            'arsipDigital' => $arsipDigital,
            'persenDigital' => $persenDigital,
            'jumlahTerlambat' => $jumlahTerlambat,
            'terlambatList' => $terlambatList,
            'peminjamanPerDivisi' => $peminjamanPerDivisi,
            'kapasitasRuang' => $kapasitasRuang,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan-Eksekutif-E-Arsip-'.now()->format('Ymd_His').'.pdf');
    }
}
