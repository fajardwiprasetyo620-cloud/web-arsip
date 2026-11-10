<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Berita Acara Usul Musnah Arsip - BPJS Ketenagakerjaan</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            color: #1e293b;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2.5px solid #059669;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop-instansi {
            font-size: 13pt;
            font-weight: bold;
            color: #059669;
            letter-spacing: 0.5px;
            margin: 0;
            text-transform: uppercase;
        }
        .kop-cabang {
            font-size: 11pt;
            font-weight: bold;
            color: #1e293b;
            margin: 2px 0;
            text-transform: uppercase;
        }
        .kop-alamat {
            font-size: 8pt;
            color: #64748b;
            margin: 0;
        }
        .header-line-sub {
            border-bottom: 1px solid #059669;
            margin-top: 2px;
            margin-bottom: 12px;
        }

        .title-box {
            text-align: center;
            margin-bottom: 14px;
        }
        .title-box h1 {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
            margin: 0;
            text-transform: uppercase;
        }
        .title-box p {
            font-size: 9pt;
            color: #475569;
            margin: 3px 0 0;
            font-weight: 600;
        }

        .intro-text {
            font-size: 9pt;
            color: #334155;
            text-align: justify;
            margin-bottom: 12px;
            line-height: 1.45;
        }

        .legal-basis {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #059669;
            padding: 8px 12px;
            margin-bottom: 14px;
            font-size: 8.5pt;
            color: #475569;
        }
        .legal-basis ol {
            margin: 3px 0 0 16px;
            padding: 0;
        }
        .legal-basis li {
            margin-bottom: 2px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 8.5pt;
        }
        table.data-table th {
            background-color: #059669;
            color: white;
            font-weight: bold;
            padding: 6px 5px;
            text-align: left;
            border: 1px solid #047857;
            text-transform: uppercase;
            font-size: 8pt;
        }
        table.data-table td {
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: 'Courier New', Courier, monospace; }

        .summary-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 8.5pt;
            color: #166534;
        }

        /* Signatures block */
        .signature-table {
            width: 100%;
            margin-top: 18px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 33.33%;
            vertical-align: top;
            text-align: center;
            font-size: 8.5pt;
            color: #1e293b;
            padding: 0 4px;
        }
        .signature-space {
            height: 60px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .signature-nip {
            font-size: 8pt;
            color: #64748b;
        }

        .footer {
            margin-top: 20px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 6px;
            font-size: 7.5pt;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- KOP RESMI -->
    <div class="header">
        <div class="kop-instansi">BPJS KETENAGAKERJAAN</div>
        <div class="kop-cabang">KANTOR CABANG JAKARTA RAWAMANGUN</div>
        <p class="kop-alamat">Jl. Pemuda No. 71, RT.1/RW.8, Jati, Kec. Pulo Gadung, Kota Jakarta Timur, DKI Jakarta 13220 &bull; Telp: (021) 47867890</p>
    </div>
    <div class="header-line-sub"></div>

    <!-- JUDUL BERITA ACARA -->
    <div class="title-box">
        <h1>BERITA ACARA USULAN PENILAIAN &amp; PEMUSNAHAN ARSIP</h1>
        <p>Nomor: {{ $nomorBa }}</p>
    </div>

    <!-- DASAR HUKUM -->
    <div class="legal-basis">
        <strong>Dasar Pertimbangan &amp; Regulasi:</strong>
        <ol>
            <li>Undang-Undang Republik Indonesia Nomor 43 Tahun 2009 tentang Kearsipan.</li>
            <li>Peraturan Pemerintah Republik Indonesia Nomor 28 Tahun 2012 tentang Pelaksanaan UU Kearsipan.</li>
            <li>Peraturan Kepala Arsip Nasional Republik Indonesia (ANRI) tentang Pedoman Pemusnahan Arsip.</li>
            <li>Jadwal Retensi Arsip (JRA) BPJS Ketenagakerjaan (Masa retensi inaktif telah melampaui &gt; 5 tahun).</li>
        </ol>
    </div>

    <div class="intro-text">
        Pada hari ini, <strong>{{ $tanggalBa }}</strong>, bertempat di Kantor Cabang BPJS Ketenagakerjaan Jakarta Rawamangun, Tim Penilai dan Pengelola Unit Kearsipan telah melaksanakan verifikasi administratif serta pemeriksaan fisik terhadap berkas arsip yang telah habis masa retensinya (Jatuh Tempo). Berkas-berkas di bawah ini dinyatakan tidak lagi memiliki nilai guna primer maupun sekunder serta diusulkan untuk dilakukan pemusnahan secara resmi:
    </div>

    <!-- TABEL DAFTAR PERTELAAN ARSIP -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="20%">Kode Berkas &amp; Penetapan</th>
                <th width="28%">Uraian Isi Berkas &amp; Peserta</th>
                <th width="14%" class="text-right">Nilai Klaim</th>
                <th width="8%" class="text-center">Tingkat</th>
                <th width="16%">Lokasi Fisik</th>
                <th width="10%" class="text-center">Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsips as $idx => $arsip)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>
                    <strong class="font-mono">{{ $arsip->kode_berkas }}</strong>
                    @if($arsip->nomor_penetapan)
                        <br><span style="font-size: 7.5pt; color: #475569;" class="font-mono">Penetapan: {{ $arsip->nomor_penetapan }}</span>
                    @endif
                    @if($arsip->tanggal_berkas)
                        <br><span style="font-size: 7pt; color: #64748b;">Tgl: {{ \Carbon\Carbon::parse($arsip->tanggal_berkas)->format('d/m/Y') }}</span>
                    @endif
                </td>
                <td>
                    @if($arsip->nama_tenaga_kerja)
                        <strong>{{ $arsip->nama_tenaga_kerja }}</strong>
                        @if($arsip->nomor_kpj)<span style="color: #64748b; font-size: 7.5pt;"> (KPJ: {{ $arsip->nomor_kpj }})</span>@endif
                        <br><span style="font-size: 8pt; color: #475569;">{{ $arsip->nama_perusahaan ?? $arsip->nama_berkas }}</span>
                    @else
                        {{ $arsip->nama_berkas }}
                    @endif
                </td>
                <td class="text-right font-mono" style="font-size: 8pt;">
                    @if($arsip->jumlah_bayar > 0)
                        Rp {{ number_format($arsip->jumlah_bayar, 0, ',', '.') }}
                        @if($arsip->pph_21 > 0)
                            <br><span style="font-size: 7pt; color: #64748b;">PPh: Rp {{ number_format($arsip->pph_21, 0, ',', '.') }}</span>
                        @endif
                    @else
                        -
                    @endif
                </td>
                <td class="text-center" style="font-size: 8pt;">{{ $arsip->tingkat_perkembangan ?? 'ASLI' }}</td>
                <td style="font-size: 8pt;">
                    {{ $arsip->ruangan }}<br>
                    <span style="color: #64748b; font-size: 7.5pt;">{{ $arsip->rak }} &bull; B{{ $arsip->baris }} &bull; Box {{ $arsip->box }}</span>
                </td>
                <td class="text-center" style="color: #dc2626; font-weight: bold; font-size: 8pt;">Musnah Total</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 18px; color: #64748b;">
                    Tidak ada berkas arsip yang dipilih atau berstatus jatuh tempo (&gt; 5 tahun).
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- RINGKASAN REKAPITULASI -->
    <div class="summary-box">
        <strong>Rekapitulasi Berita Acara Pemusnahan Arsip:</strong><br>
        Total Berkas Diusulkan: <strong>{{ $arsips->count() }} Berkas</strong> &bull; 
        Akumulasi Nilai Jaminan: <strong>Rp {{ number_format($totalNilaiJaminanMusnah ?? 0, 0, ',', '.') }}</strong> &bull;
        Potongan PPh 21: <strong>Rp {{ number_format($totalPph21Musnah ?? 0, 0, ',', '.') }}</strong><br>
        Status Verifikasi: <strong>Memenuhi Syarat Pemusnahan ANRI (Jadwal Retensi Arsip &gt; 5 Tahun)</strong> &bull; 
        Metode Rekomendasi: <strong>Pencacahan Fisik (Cross-Cut Shredding) / Peleburan Kimia</strong>
    </div>

    <div class="intro-text" style="margin-bottom: 8px;">
        Demikian Berita Acara ini disusun dengan penuh tanggung jawab untuk dijadikan dasar pelaksanaan penilaian kearsipan dan permohonan persetujuan pemusnahan kepada Pimpinan Kantor Wilayah dan Arsip Nasional Republik Indonesia (ANRI).
    </div>

    <!-- TANDA TANGAN TRIPARTIT -->
    <table class="signature-table">
        <tr>
            <td>
                Petugas Verifikator Arsip,<br><br>
                <div class="signature-space"></div>
                <div class="signature-name">{{ Auth::user()->name ?? 'Petugas Kearsipan' }}</div>
                <div class="signature-nip">Staf Kearsipan &amp; TU</div>
            </td>
            <td>
                Penanggung Jawab Unit Kearsipan,<br><br>
                <div class="signature-space"></div>
                <div class="signature-name">Bambang Sugiarto, S.Sos</div>
                <div class="signature-nip">Pps. Penata Kearsipan Utama</div>
            </td>
            <td>
                Menyetujui,<br>
                Kepala Kantor Cabang,<br>
                <div class="signature-space"></div>
                <div class="signature-name">Dr. Hendra Gunawan, S.E., M.M.</div>
                <div class="signature-nip">NPP. 8820491823</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dicetak secara otomatis melalui Sistem E-Arsip BPJS Ketenagakerjaan Cabang Rawamangun pada {{ now()->translatedFormat('d F Y, H:i:s') }} WIB &bull; Dokumen Sah Intern
    </div>

</body>
</html>
