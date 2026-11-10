<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanda Terima Pengembalian Arsip - {{ $nomorBukti }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 12mm 14mm 12mm 14mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            line-height: 1.35;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #059669;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header .instansi {
            font-size: 11.5pt;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .header .cabang {
            font-size: 9.5pt;
            font-weight: bold;
            color: #334155;
            margin: 2px 0 0 0;
            text-transform: uppercase;
        }
        .header .alamat {
            font-size: 7.5pt;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .judul-slip {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul-slip h3 {
            font-size: 10.5pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.4px;
            color: #0f172a;
        }
        .judul-slip .nomor {
            font-size: 8.5pt;
            margin-top: 3px;
            color: #475569;
            font-family: monospace;
        }
        .identitas-table {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
            font-size: 8.5pt;
        }
        .identitas-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }
        .identitas-table td.label {
            width: 32%;
            font-weight: bold;
            color: #334155;
        }
        .identitas-table td.separator {
            width: 4%;
            text-align: center;
        }
        .box-berkas {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 4px;
            padding: 8px 10px;
            margin-bottom: 10px;
            font-size: 8.5pt;
        }
        .box-berkas .judul-berkas {
            font-weight: bold;
            color: #0f172a;
            font-size: 9pt;
            margin-bottom: 4px;
        }
        .pernyataan {
            font-size: 8pt;
            color: #334155;
            background-color: #ecfdf5;
            border-left: 3px solid #059669;
            padding: 6px 8px;
            margin-bottom: 16px;
            border-radius: 2px;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-top: 8px;
        }
        .ttd-table td {
            text-align: center;
            vertical-align: top;
            width: 50%;
        }
        .ttd-space {
            height: 48px;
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
            margin-top: 14px;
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
        <p class="alamat">Unit Pengelola Kearsipan & Dokumentasi &middot; Jl. Pemuda No. 70, Rawamangun, Jakarta Timur</p>
    </div>

    <!-- JUDUL DAN NOMOR BUKTI -->
    <div class="judul-slip">
        <h3>Bukti Tanda Terima Pengembalian Arsip</h3>
        <div class="nomor">No: {{ $nomorBukti }}</div>
    </div>

    <p style="margin: 0 0 8px 0; font-size: 8.5pt;">
        Telah diserahkan dan diterima kembali dokumen fisik kearsipan dengan rincian data sebagai berikut:
    </p>

    <!-- IDENTITAS PEMINJAM & TRANSAKSI -->
    <table class="identitas-table">
        <tr>
            <td class="label">Nama Peminjam</td>
            <td class="separator">:</td>
            <td><strong>{{ $peminjaman->nama_peminjam }}</strong></td>
        </tr>
        <tr>
            <td class="label">Unit Kerja / Divisi</td>
            <td class="separator">:</td>
            <td>{{ $peminjaman->divisi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Peminjaman</td>
            <td class="separator">:</td>
            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pengembalian</td>
            <td class="separator">:</td>
            <td><strong>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali ?? now())->translatedFormat('d F Y, H:i') }} WIB</strong></td>
        </tr>
    </table>

    <!-- DETAIL BERKAS ARSIP FISIK -->
    <div class="box-berkas">
        <div class="judul-berkas">
            {{ $peminjaman->arsip->kode_berkas ?? 'KODE TIDAK TERSEDIA' }}
        </div>
        <table style="width: 100%; font-size: 8pt; border-collapse: collapse;">
            <tr>
                <td style="width: 25%; color: #64748b; padding: 1.5px 0;">Nama Berkas</td>
                <td style="width: 3%;">:</td>
                <td style="font-weight: bold; color: #1e293b;">{{ $peminjaman->arsip->nama_berkas ?? '-' }}</td>
            </tr>
            @if(!empty($peminjaman->arsip->nomor_kpj))
            <tr>
                <td style="color: #64748b; padding: 1.5px 0;">No. KPJ / Peserta</td>
                <td>:</td>
                <td style="font-family: monospace;">{{ $peminjaman->arsip->nomor_kpj }}</td>
            </tr>
            @endif
            <tr>
                <td style="color: #64748b; padding: 1.5px 0;">Lokasi Gudang</td>
                <td>:</td>
                <td>{{ $peminjaman->arsip->ruangan ?? '-' }} &bull; {{ $peminjaman->arsip->rak ?? '-' }} &bull; Baris {{ $peminjaman->arsip->baris ?? '-' }} &bull; {{ $peminjaman->arsip->box ?? '-' }}</td>
            </tr>
            <tr>
                <td style="color: #64748b; padding: 1.5px 0;">Kondisi Fisik</td>
                <td>:</td>
                <td style="color: #047857; font-weight: bold;">Lengkap, Baik &amp; Sesuai Berita Acara Peminjaman</td>
            </tr>
        </table>
    </div>

    <!-- KLAUSUL PERNYATAAN BEBAS TANGGUNG JAWAB -->
    <div class="pernyataan">
        <strong>Pernyataan Kearsipan:</strong><br>
        Dengan diterbitkannya lembar tanda terima ini, peminjam dinyatakan telah memenuhi kewajiban pengembalian dokumen arsip fisik dan dibebaskan dari pertanggungjawaban fisik dokumen tersebut.
    </div>

    <!-- KOLOM TANDA TANGAN -->
    <table class="ttd-table">
        <tr>
            <td>
                <div>Yang Menyerahkan,</div>
                <div class="ttd-jabatan">Peminjam Berkas</div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ $peminjaman->nama_peminjam }}</div>
                <div class="ttd-jabatan">{{ $peminjaman->divisi ?? 'Peminjam' }}</div>
            </td>
            <td>
                <div>Jakarta, {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali ?? now())->translatedFormat('d F Y') }}</div>
                <div class="ttd-jabatan">Yang Menerima (Pengelola Depo)</div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ $peminjaman->disetujui_oleh ?? auth()->user()->name ?? 'Petugas Depo' }}</div>
                <div class="ttd-jabatan">Staf Kearsipan BPJS Ketenagakerjaan</div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen resmi e-Arsip BPJS Ketenagakerjaan &middot; Standar Kearsipan ANRI &middot; Dicetak otomatis oleh sistem
    </div>

</body>
</html>
