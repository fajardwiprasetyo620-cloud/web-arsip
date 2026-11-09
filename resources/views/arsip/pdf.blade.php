<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Arsip LPK (Voucher Jaminan) - BPJS Ketenagakerjaan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm 1cm 1.2cm 1cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8pt;
            color: #1e293b;
            line-height: 1.35;
        }
        
        .header {
            text-align: center;
            border-bottom: 2.5px solid #059669;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .kop-instansi {
            font-size: 13pt;
            font-weight: 900;
            color: #059669;
            letter-spacing: 0.5px;
            margin: 0;
            text-transform: uppercase;
        }
        .kop-judul {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            margin: 2px 0;
            text-transform: uppercase;
        }
        .kop-cabang {
            font-size: 9.5pt;
            font-weight: 700;
            color: #334155;
            margin: 0;
            text-transform: uppercase;
        }
        .kop-subinfo {
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 4px;
        }

        .meta-bar {
            margin-bottom: 8px;
            font-size: 8pt;
            color: #475569;
            display: table;
            width: 100%;
        }
        .meta-left {
            display: table-cell;
            text-align: left;
        }
        .meta-right {
            display: table-cell;
            text-align: right;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
            margin-bottom: 12px;
        }
        table.data-table th {
            background-color: #059669;
            color: #ffffff;
            font-weight: bold;
            padding: 5px 4px;
            text-align: left;
            border: 1px solid #047857;
            text-transform: uppercase;
            font-size: 7pt;
            letter-spacing: 0.3px;
        }
        table.data-table td {
            padding: 4px 4px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: 'Courier New', Courier, monospace; }
        .font-bold { font-weight: bold; }
        .whitespace-nowrap { white-space: nowrap; }

        .program-badge {
            font-size: 6.5pt;
            font-weight: bold;
            padding: 1px 3px;
            border-radius: 2px;
            background-color: #e0f2fe;
            color: #0369a1;
            display: inline-block;
            margin-right: 2px;
        }

        .summary-row {
            background-color: #ecfdf5 !important;
            font-weight: bold;
            border-top: 2px solid #059669;
            color: #065f46;
        }

        .signature-table {
            width: 100%;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            font-size: 8pt;
            color: #1e293b;
            padding: 0 10px;
        }
        .signature-space {
            height: 48px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .signature-nip {
            font-size: 7.5pt;
            color: #64748b;
        }

        .footer {
            margin-top: 10px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 4px;
            font-size: 7pt;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- KOP RESMI BPJS -->
    <div class="header">
        <div class="kop-instansi">BPJS KETENAGAKERJAAN</div>
        <div class="kop-judul">DAFTAR ARSIP LPK (VOUCHER JAMINAN)</div>
        <div class="kop-cabang">KANTOR CABANG JAKARTA RAWAMANGUN</div>
        <div class="kop-subinfo">Jl. Pemuda No. 71, RT.1/RW.8, Jati, Pulo Gadung, Jakarta Timur 13220 &bull; Telp: (021) 47867890</div>
    </div>

    <!-- META BAR -->
    <div class="meta-bar">
        <div class="meta-left">
            <strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y - H:i') }} WIB &bull; 
            <strong>Dicetak Oleh:</strong> {{ Auth::user()->name ?? 'Administrator' }}
        </div>
        <div class="meta-right">
            <strong>Total Arsip:</strong> {{ $arsips->count() }} Berkas Fisik Terdata
        </div>
    </div>

    <!-- TABEL UTAMA LPK VOUCHER -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="3%" class="text-center">NO</th>
                <th width="14%">KODE KLASIFIKASI</th>
                <th width="11%">NO PENETAPAN</th>
                <th width="12%">KODE TRANSAKSI</th>
                <th width="16%">KPJ &amp; NAMA TENAGA KERJA</th>
                <th width="14%">NAMA PERUSAHAAN</th>
                <th width="9%" class="text-right">JUMLAH BAYAR</th>
                <th width="9%">BANK / REKENING</th>
                <th width="3%" class="text-center">LBR</th>
                <th width="4%" class="text-center">TINGK.</th>
                <th width="5%" class="text-center">BOKS</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalBayar = 0;
            @endphp
            @forelse($arsips as $index => $arsip)
            @php
                $totalBayar += ($arsip->jumlah_bayar ?? 0);
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-mono">
                    <span class="font-bold">{{ $arsip->kode_berkas }}</span>
                </td>
                <td class="font-mono">
                    {{ $arsip->nomor_penetapan ?? '-' }}
                </td>
                <td class="font-mono" style="font-size: 7pt;">
                    {{ $arsip->kode_transaksi ?? '-' }}
                </td>
                <td>
                    @if($arsip->nama_tenaga_kerja)
                        <strong style="color: #0f172a;">{{ $arsip->nama_tenaga_kerja }}</strong>
                        @if($arsip->nomor_kpj)
                            <br><span class="font-mono" style="font-size: 7pt; color: #059669;">KPJ: {{ $arsip->nomor_kpj }}</span>
                        @endif
                    @else
                        <strong>{{ $arsip->nama_berkas }}</strong>
                    @endif
                </td>
                <td>
                    {{ $arsip->nama_perusahaan ?? '-' }}
                </td>
                <td class="text-right font-mono font-bold" style="color: #047857;">
                    @if($arsip->jumlah_bayar > 0)
                        Rp {{ number_format($arsip->jumlah_bayar, 0, ',', '.') }}
                    @else
                        <span style="color: #94a3b8; font-style: italic; font-weight: normal;">Non-Finansial</span>
                    @endif
                </td>
                <td>
                    @if($arsip->bank)
                        <strong>{{ $arsip->bank }}</strong>
                        @if($arsip->nomor_rekening)
                            <br><span class="font-mono" style="font-size: 7pt; color: #64748b;">{{ $arsip->nomor_rekening }}</span>
                        @endif
                    @else
                        -
                    @endif
                </td>
                <td class="text-center">{{ $arsip->jumlah_lembar ?? 1 }}</td>
                <td class="text-center font-bold" style="font-size: 7pt;">
                    {{ $arsip->tingkat_perkembangan ?? 'ASLI' }}
                </td>
                <td class="text-center">
                    <strong style="color: #b45309;">Box {{ $arsip->box }}</strong>
                    <br><span style="font-size: 6.5pt; color: #64748b;">{{ $arsip->rak }} &bull; B{{ $arsip->baris }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center" style="padding: 15px; color: #64748b;">
                    Tidak ada data arsip yang tersedia.
                </td>
            </tr>
            @endforelse

            <!-- BARIS REKAPITULASI TOTAL -->
            @if($arsips->count() > 0)
            <tr class="summary-row">
                <td colspan="6" class="text-right" style="padding: 6px 8px;">
                    TOTAL PEMBAYARAN KLAIM ({{ $arsips->count() }} BERKAS):
                </td>
                <td class="text-right font-mono" style="padding: 6px 4px; font-size: 8pt;">
                    Rp {{ number_format($totalBayar, 0, ',', '.') }}
                </td>
                <td colspan="4" style="color: #065f46; font-size: 7pt;">
                    &bull; Seluruh berkas tersimpan pada fisik boks &amp; terindeks digital.
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    <!-- TANDA TANGAN RESMI UNIT KEARSIPAN -->
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Penata Madya Kearsipan</strong><br>
                BPJS Ketenagakerjaan Cabang Rawamangun
                <div class="signature-space"></div>
                <div class="signature-name">ARIF BUDIMAN, S.AP.</div>
                <div class="signature-nip">NPP. 180928374</div>
            </td>
            <td>
                Jakarta, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Pengelola Unit Kearsipan / LPK</strong><br>
                BPJS Ketenagakerjaan Cabang Rawamangun
                <div class="signature-space"></div>
                <div class="signature-name">{{ Auth::user()->name ?? 'FAJAR DWI PRASETYO' }}</div>
                <div class="signature-nip">NPP. 2026110901</div>
            </td>
        </tr>
    </table>

    <!-- FOOTER SECURITY -->
    <div class="footer">
        Dokumen ini diterbitkan secara otomatis oleh Sistem E-Arsip Digital BPJS Ketenagakerjaan Kantor Cabang Jakarta Rawamangun. Keabsahan data terverifikasi dan dilindungi oleh UU Kearsipan No. 43 Tahun 2009.
    </div>

</body>
</html>