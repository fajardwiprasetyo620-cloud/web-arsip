<?php

namespace App\Http\Controllers;

use App\Exports\ArsipDataExport;
use App\Exports\RekapProgramExport;
use App\Models\Arsip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Ekspor data arsip ke PDF & Excel: seluruh data, atau sesuai filter pencarian.
 */
class ArsipExportController extends Controller
{
    public function pdf()
    {
        $arsips = Arsip::orderBy('kode_berkas', 'asc')->get();

        $pdf = Pdf::loadView('arsip.pdf', compact('arsips'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Daftar_Arsip_LPK_Rawamangun.pdf');
    }

    public function pdfSelected(Request $request)
    {
        $ids = $request->ids ?? $request->arsip_ids;

        if (! $ids || empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu data arsip untuk dicetak!');
        }

        $arsips = Arsip::whereIn('id', $ids)->orderBy('kode_berkas', 'asc')->get();

        $pdf = Pdf::loadView('arsip.pdf', compact('arsips'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Daftar_Arsip_LPK_Terpilih.pdf');
    }

    public function excel(Request $request)
    {
        $filter = $request->only('search', 'ruangan', 'status', 'digital');
        $namaFile = 'Data_Arsip_'.now()->format('Ymd_His').'.xlsx';

        return Excel::download(new ArsipDataExport($filter), $namaFile);
    }

    /**
     * Cetak Berita Acara Usulan Penilaian & Pemusnahan Arsip Fisik (Standar ANRI / JRA BPJS)
     */
    public function usulMusnahPdf(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            if (is_string($ids)) {
                $ids = array_filter(explode(',', $ids));
            }
            $arsips = Arsip::whereIn('id', (array) $ids)
                ->orderBy('tanggal_berkas', 'asc')
                ->orderBy('kode_berkas', 'asc')
                ->get();
        } else {
            $limaTahunLalu = now()->subYears(5)->toDateString();

            // Ambil seluruh berkas yang telah melewati masa retensi inaktif (> 5 tahun)
            $query = Arsip::where('tanggal_berkas', '<', $limaTahunLalu);

            if ($request->filled('ruangan')) {
                $query->where('ruangan', $request->ruangan);
            }

            $arsips = $query->orderBy('tanggal_berkas', 'asc')
                ->orderBy('kode_berkas', 'asc')
                ->get();
        }

        $totalNilaiJaminanMusnah = (float) $arsips->sum('jumlah_bayar');
        $totalPph21Musnah = (float) $arsips->sum('pph_21');

        $nomorBa = 'BA-MUSNAH/'.now()->format('Y/m').'/'.str_pad((string) rand(1, 999), 3, '0', STR_PAD_LEFT);
        $tanggalBa = now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('arsip.usul-musnah-pdf', compact('arsips', 'nomorBa', 'tanggalBa', 'totalNilaiJaminanMusnah', 'totalPph21Musnah'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Berita_Acara_Pemusnahan_Arsip_ANRI_BPJS.pdf');
    }

    /**
     * Cetak Laporan PDF Rekapitulasi Berkas Arsip per Program Jaminan (Standar ANRI / Tanpa Rupiah)
     */
    public function rekapProgramPdf()
    {
        $arsips = Arsip::all();
        $totalSemua = $arsips->count();

        $namaProgramMap = [
            'JHT'   => 'Jaminan Hari Tua (JHT)',
            'JKK'   => 'Jaminan Kecelakaan Kerja (JKK)',
            'JKM'   => 'Jaminan Kematian (JKM)',
            'JP'    => 'Jaminan Pensiun (JP)',
            'JKP'   => 'Jaminan Kehilangan Pekerjaan (JKP)',
            'PU'    => 'Penerima Upah (PU)',
            'BPU'   => 'Bukan Penerima Upah (BPU)',
            'JAKON' => 'Jasa Konstruksi (JAKON)',
            'KPS'   => 'Kepesertaan Khusus',
            'KEU'   => 'Keuangan / Voucher',
            'UMM'   => 'Umum & SDM',
            'LAIN'  => 'Dokumen Lain-lain',
        ];

        $rekap = collect();
        foreach ($arsips->groupBy('program') as $program => $items) {
            $totalBerkas = $items->count();
            $aktif = $items->filter(fn ($a) => $a->status_retensi === 'Aktif')->count();
            $inaktif = $items->filter(fn ($a) => $a->status_retensi === 'Inaktif')->count();
            $jatuhTempo = $items->filter(fn ($a) => $a->status_retensi === 'Jatuh Tempo')->count();
            $totalBox = $items->pluck('box')->unique()->filter()->count();
            $ruangans = $items->pluck('ruangan')->unique()->filter()->implode(', ');
            $persen = $totalSemua > 0 ? round(($totalBerkas / $totalSemua) * 100, 1) : 0;

            $rekap->push([
                'program' => $program,
                'nama_lengkap' => $namaProgramMap[$program] ?? 'Program '.$program,
                'total_berkas' => $totalBerkas,
                'aktif' => $aktif,
                'inaktif' => $inaktif,
                'jatuh_tempo' => $jatuhTempo,
                'total_box' => $totalBox,
                'ruangan' => $ruangans ?: '-',
                'persen' => $persen,
            ]);
        }

        $rekap = $rekap->sortByDesc('total_berkas')->values();

        $pdf = Pdf::loadView('arsip.rekap-program-pdf', compact('rekap', 'totalSemua'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Laporan_Rekapitulasi_Program_Arsip_BPJS.pdf');
    }

    /**
     * Ekspor Excel Rekapitulasi Berkas Arsip per Program Jaminan
     */
    public function rekapProgramExcel()
    {
        $namaFile = 'Rekapitulasi_Program_Arsip_'.now()->format('Ymd_His').'.xlsx';

        return Excel::download(new RekapProgramExport(), $namaFile);
    }
}
