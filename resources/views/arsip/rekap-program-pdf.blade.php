<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Berkas Arsip per Program Jaminan - BPJS Ketenagakerjaan</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            line-height: 1.35;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2.5px solid #059669;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .header .instansi {
            font-size: 13pt;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .header .cabang {
            font-size: 10.5pt;
            font-weight: bold;
            color: #1e293b;
            margin: 2px 0 0 0;
            text-transform: uppercase;
        }
        .header .alamat {
            font-size: 8pt;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .judul {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul h3 {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0;
            color: #0f172a;
        }
        .judul .periode {
            font-size: 8.5pt;
            color: #475569;
            margin-top: 3px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 14px;
        }
        .table-data th, .table-data td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
        }
        .table-data th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            text-align: center;
            font-size: 7.5pt;
            text-transform: uppercase;
        }
        .table-data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .total-row {
            background-color: #ecfdf5 !important;
            font-weight: bold;
            border-top: 2px solid #059669;
        }
        .badge-aktif {
            color: #047857;
            font-weight: bold;
        }
        .badge-inaktif {
            color: #b45309;
            font-weight: bold;
        }
        .badge-musnah {
            color: #be123c;
            font-weight: bold;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-top: 15px;
        }
        .ttd-table td {
            text-align: center;
            vertical-align: top;
            width: 50%;
        }
        .ttd-space {
            height: 50px;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .ttd-jabatan {
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 2px;
        }
        .footer-note {
            margin-top: 15px;
            padding-top: 6px;
            border-top: 1px dashed #cbd5e1;
            font-size: 7pt;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- KOP RESMI BPJS KETENAGAKERJAAN -->
    <div class="header">
        <h1 class="instansi">BPJS Ketenagakerjaan</h1>
        <h2 class="cabang">Kantor Cabang Jakarta Rawamangun</h2>
        <p class="alamat">Depo Pengelolaan Kearsipan & Dokumentasi &middot; Jl. Pemuda No. 70, Rawamangun, Pulo Gadung, Jakarta Timur</p>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul">
        <h3>Laporan Rekapitulasi Volume Berkas Arsip per Program</h3>
        <div class="periode">Posisi Per Tanggal: {{ now()->translatedFormat('d F Y') }} &bull; Standar Penataan Kearsipan ANRI</div>
    </div>

    <!-- TABEL REKAPITULASI -->
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 8%;">Kode</th>
                <th style="width: 25%; text-align: left;">Program Jaminan / Layanan</th>
                <th style="width: 10%;">Total Berkas</th>
                <th style="width: 9%;">Aktif (<=2 Th)</th>
                <th style="width: 9%;">Inaktif (2-5 Th)</th>
                <th style="width: 9%;">Jatuh Tempo (>5 Th)</th>
                <th style="width: 8%;">Total Box</th>
                <th style="width: 12%; text-align: left;">Lokasi Depo</th>
                <th style="width: 6%;">Porsi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sumBerkas = 0;
                $sumAktif = 0;
                $sumInaktif = 0;
                $sumJatuhTempo = 0;
                $sumBox = 0;
            @endphp
            @forelse($rekap as $idx => $r)
                @php
                    $sumBerkas += $r['total_berkas'];
                    $sumAktif += $r['aktif'];
                    $sumInaktif += $r['inaktif'];
                    $sumJatuhTempo += $r['jatuh_tempo'];
                    $sumBox += $r['total_box'];
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td style="text-align: center; font-weight: bold; color: #047857; font-family: monospace;">{{ $r['program'] }}</td>
                    <td><strong>{{ $r['nama_lengkap'] }}</strong></td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($r['total_berkas'], 0, ',', '.') }}</td>
                    <td style="text-align: right;" class="badge-aktif">{{ number_format($r['aktif'], 0, ',', '.') }}</td>
                    <td style="text-align: right;" class="badge-inaktif">{{ number_format($r['inaktif'], 0, ',', '.') }}</td>
                    <td style="text-align: right;" class="badge-musnah">{{ number_format($r['jatuh_tempo'], 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: bold;">{{ $r['total_box'] }} Box</td>
                    <td style="font-size: 7.5pt;">{{ $r['ruangan'] }}</td>
                    <td style="text-align: center; font-weight: bold; color: #334155;">{{ $r['persen'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 15px; color: #64748b;">Belum ada data arsip yang tercatat.</td>
                </tr>
            @endforelse
        </tbody>
        @if($rekap->isNotEmpty())
        <tfoot>
            <tr class="total-row">
                <td colspan="3" style="text-align: center; text-transform: uppercase;">Total Akumulasi Fisik</td>
                <td style="text-align: right; color: #047857;">{{ number_format($sumBerkas, 0, ',', '.') }}</td>
                <td style="text-align: right; color: #047857;">{{ number_format($sumAktif, 0, ',', '.') }}</td>
                <td style="text-align: right; color: #b45309;">{{ number_format($sumInaktif, 0, ',', '.') }}</td>
                <td style="text-align: right; color: #be123c;">{{ number_format($sumJatuhTempo, 0, ',', '.') }}</td>
                <td style="text-align: right; color: #047857;">{{ $sumBox }} Box</td>
                <td colspan="2" style="text-align: center; font-size: 7.5pt; color: #475569;">100% Terverifikasi Depo</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- TANDA TANGAN PEJABAT BERWENANG -->
    <table class="ttd-table">
        <tr>
            <td>
                <div>Mengetahui,</div>
                <div class="ttd-jabatan">Kepala Bidang Pelayanan &amp; Kepesertaan</div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">Pimpinan Bidang BPJS</div>
                <div class="ttd-jabatan">NPP. 19820715 200812 1 002</div>
            </td>
            <td>
                <div>Jakarta, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="ttd-jabatan">Staf Pengelola Kearsipan Depo</div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ auth()->user()->name ?? 'Pengelola Arsip' }}</div>
                <div class="ttd-jabatan">Unit Kearsipan BPJS Ketenagakerjaan</div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen Laporan Rekapitulasi Resmi E-Arsip BPJS Ketenagakerjaan &middot; Standar Jadwal Retensi Arsip (JRA) ANRI &middot; Dicetak {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
