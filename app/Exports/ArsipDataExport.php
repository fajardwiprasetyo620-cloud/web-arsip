<?php

namespace App\Exports;

use App\Models\Arsip;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ArsipDataExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    protected ?array $filter;

    public function __construct(?array $filter = null)
    {
        $this->filter = $filter;
    }

    public function collection(): Collection
    {
        $query = Arsip::query();
        if ($this->filter) {
            $query->filter($this->filter);
        }

        return $query->orderBy('kode_berkas')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Klasifikasi',
            'Nomor Penetapan',
            'Kode Transaksi Voucher',
            'Nomor KPJ',
            'Nama Tenaga Kerja',
            'Nama Perusahaan',
            'PPh. 21',
            'Jumlah Bayar',
            'Bank',
            'Nomor Rekening',
            'Atas Nama',
            'Jumlah Lembar',
            'Tingkat Perkembangan',
            'Ruangan',
            'Rak',
            'Baris',
            'Box',
            'Tanggal Berkas',
            'Umur Berkas (Th)',
            'Status Retensi JRA',
            'Status Peminjaman',
            'Dokumen Digital',
        ];
    }

    public function map($arsip): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $arsip->kode_berkas,
            $arsip->nomor_penetapan ?? '-',
            $arsip->kode_transaksi ?? '-',
            $arsip->nomor_kpj ?? '-',
            $arsip->nama_tenaga_kerja ?? $arsip->nama_berkas,
            $arsip->nama_perusahaan ?? '-',
            $arsip->pph_21 ?? 0,
            $arsip->jumlah_bayar ?? 0,
            $arsip->bank ?? '-',
            $arsip->nomor_rekening ?? '-',
            $arsip->atas_nama ?? '-',
            $arsip->jumlah_lembar ?? 1,
            $arsip->tingkat_perkembangan ?? 'ASLI',
            $arsip->ruangan,
            $arsip->rak,
            $arsip->baris,
            $arsip->box,
            $arsip->tanggal_berkas ? \Carbon\Carbon::parse($arsip->tanggal_berkas)->format('d/m/Y') : '-',
            $arsip->umur_tahun,
            $arsip->status_retensi,
            $arsip->status,
            $arsip->file_dokumen ? 'Tersedia' : 'Belum Ada',
        ];
    }
}
