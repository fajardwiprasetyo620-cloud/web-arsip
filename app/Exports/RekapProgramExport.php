<?php

namespace App\Exports;

use App\Models\Arsip;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapProgramExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    protected static array $namaProgramMap = [
        'JHT'   => 'Jaminan Hari Tua (JHT)',
        'JKK'   => 'Jaminan Kecelakaan Kerja (JKK)',
        'JKM'   => 'Jaminan Kematian (JKM)',
        'JP'    => 'Jaminan Pensiun (JP)',
        'JKP'   => 'Jaminan Kehilangan Pekerjaan (JKP)',
        'PU'    => 'Penerima Upah (PU)',
        'BPU'   => 'Bukan Penerima Upah (BPU)',
        'JAKON' => 'Jasa Konstruksi (JAKON)',
        'KPS'   => 'Kepesertaan Khusus',
        'KEU'   => 'Keuangan / Voucher Operasional',
        'UMM'   => 'Umum & SDM',
        'LAIN'  => 'Dokumen Lain-lain',
    ];

    protected int $index = 0;

    public function collection(): Collection
    {
        $arsips = Arsip::all();
        $totalSemua = $arsips->count();

        $grouped = $arsips->groupBy('program');

        $rekap = collect();

        foreach ($grouped as $program => $items) {
            $totalBerkas = $items->count();
            $aktif = $items->filter(fn ($a) => $a->status_retensi === 'Aktif')->count();
            $inaktif = $items->filter(fn ($a) => $a->status_retensi === 'Inaktif')->count();
            $jatuhTempo = $items->filter(fn ($a) => $a->status_retensi === 'Jatuh Tempo')->count();
            $totalBox = $items->pluck('box')->unique()->filter()->count();
            $ruangans = $items->pluck('ruangan')->unique()->filter()->implode(', ');
            $persen = $totalSemua > 0 ? round(($totalBerkas / $totalSemua) * 100, 1) : 0;

            $rekap->push([
                'program' => $program,
                'nama_lengkap' => self::$namaProgramMap[$program] ?? 'Program '.$program,
                'total_berkas' => $totalBerkas,
                'aktif' => $aktif,
                'inaktif' => $inaktif,
                'jatuh_tempo' => $jatuhTempo,
                'total_box' => $totalBox,
                'ruangan' => $ruangans ?: '-',
                'persen' => $persen.'%',
            ]);
        }

        return $rekap->sortByDesc('total_berkas')->values();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Program',
            'Nama Program Jaminan',
            'Total Volume Berkas',
            'Berkas Aktif (<= 2 Th)',
            'Berkas Inaktif (2 - 5 Th)',
            'Jatuh Tempo Retensi (> 5 Th)',
            'Total Box Fisik',
            'Lokasi Ruangan',
            'Proporsi Kearsipan',
        ];
    }

    public function map($row): array
    {
        $this->index++;

        return [
            $this->index,
            $row['program'],
            $row['nama_lengkap'],
            $row['total_berkas'],
            $row['aktif'],
            $row['inaktif'],
            $row['jatuh_tempo'],
            $row['total_box'],
            $row['ruangan'],
            $row['persen'],
        ];
    }
}
