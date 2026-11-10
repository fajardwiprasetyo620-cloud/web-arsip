<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Panduan SOP Kearsipan - BPJS Ketenagakerjaan Rawamangun</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 18mm 18mm 18mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            line-height: 1.45;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2.5px solid #047857;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header .instansi {
            font-size: 14pt;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .header .cabang {
            font-size: 11pt;
            font-weight: bold;
            color: #1e293b;
            margin: 2px 0 0 0;
            text-transform: uppercase;
        }
        .header .alamat {
            font-size: 8pt;
            color: #64748b;
            margin: 3px 0 0 0;
        }
        .cover-box {
            border: 2px solid #059669;
            background-color: #f0fdf4;
            border-radius: 6px;
            padding: 16px 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .cover-box h2 {
            font-size: 13pt;
            font-weight: bold;
            color: #065f46;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .cover-box .sub {
            font-size: 9pt;
            color: #047857;
            font-weight: 600;
        }
        .cover-box .nomor-dokumen {
            font-size: 8pt;
            font-family: monospace;
            color: #475569;
            margin-top: 6px;
        }
        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 1.5px solid #cbd5e1;
            padding-bottom: 4px;
            margin-top: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .section-title span {
            background-color: #047857;
            color: white;
            padding: 2px 7px;
            border-radius: 3px;
            font-size: 8.5pt;
            margin-right: 6px;
        }
        p {
            margin: 0 0 6px 0;
            text-align: justify;
        }
        ol, ul {
            margin: 0 0 8px 0;
            padding-left: 20px;
        }
        li {
            margin-bottom: 3px;
        }
        .info-card {
            background-color: #f8fafc;
            border-left: 3px solid #047857;
            padding: 7px 10px;
            margin: 6px 0 10px 0;
            font-size: 8.5pt;
            border-radius: 2px;
        }
        .info-card strong {
            color: #047857;
        }
        .table-sop {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin: 8px 0 12px 0;
        }
        .table-sop th, .table-sop td {
            border: 1px solid #cbd5e1;
            padding: 5px 8px;
        }
        .table-sop th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            font-size: 8pt;
            text-transform: uppercase;
        }
        .page-break {
            page-break-before: always;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-top: 20px;
        }
        .ttd-table td {
            text-align: center;
            vertical-align: top;
            width: 50%;
        }
        .ttd-space {
            height: 52px;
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
            margin-top: 16px;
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

    <!-- COVER RINGKAS -->
    <div class="cover-box">
        <h2>STANDAR OPERASIONAL PROSEDUR (SOP)</h2>
        <div class="sub">TATA KELOLA KEARSIPAN ELEKTRONIK &amp; FISIK DEPO ARSIP BPJS KETENAGAKERJAAN</div>
        <div class="nomor-dokumen">DOKUMEN KONTROL: SOP/ARSIP/RAWAMANGUN/{{ date('Y') }} &bull; EDISI TERPADU</div>
    </div>

    <!-- BAB 1 -->
    <div class="section-title">
        <span>BAB I</span> Prinsip Dasar &amp; Keamanan Data (UU PDP)
    </div>
    <p>
        Sistem Informasi E-Arsip BPJS Ketenagakerjaan Cabang Rawamangun dirancang sebagai instrumen tata kelola arsip dinamis dan statis sesuai amanat <strong>UU No. 43 Tahun 2009 tentang Kearsipan</strong> serta memenuhi kaidah perlindungan data pribadi sesuai <strong>UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)</strong>.
    </p>
    <div class="info-card">
        <strong>Aturan Kunci Keamanan:</strong> Akses dokumen digital dibatasi hanya bagi akun staf yang terverifikasi. Setiap berkas digital yang dibuka melalui <em>Secure Document Viewer</em> wajib memuat <em>Watermark Dinamis</em> berisi nama admin pengakses, waktu akses, dan NIK/KPJ berstatus rahasia.
    </div>

    <!-- BAB 2 -->
    <div class="section-title">
        <span>BAB II</span> Registrasi Berkas &amp; Standarisasi Label QR Code
    </div>
    <ol>
        <li><strong>Pendaftaran Berkas:</strong> Berkas penetapan klaim (JHT, JKK, JKM, JP, JKP) atau kepesertaan (PU, BPU, JAKON) didaftarkan melalui form Tambah Arsip atau Impor Excel.</li>
        <li><strong>Cetak Label Berkas Fisik:</strong>
            <ul>
                <li>Setiap berkas wajib memiliki stiker label QR berukuran 7 &times; 6.5 cm yang ditempel pada punggung map gantung/folder fisik.</li>
                <li>Stiker memuat logo BPJS, kode berkas, nama peserta, nama perusahaan, nomor KPJ, dan tanggal berkas.</li>
            </ul>
        </li>
        <li><strong>Cetak Stiker Box Arsip:</strong>
            <ul>
                <li>Setiap box arsip fisik wajib ditempel stiker box berukuran 8.5 &times; 8.5 cm.</li>
                <li>QR Code box menghubungkan petugas langsung ke halaman <em>Katalog Box Publik</em> untuk memeriksa daftar berkas di dalam box tanpa harus membongkar fisik box.</li>
            </ul>
        </li>
    </ol>

    <!-- BAB 3 -->
    <div class="section-title">
        <span>BAB III</span> Tata Ruang Depo (Denah 2D) &amp; Penataan Lemari Baja (3D)
    </div>
    <p>
        Depo Kearsipan Cabang Rawamangun mengadopsi standar arsitektural tata ruang ANRI dengan denah 2D dan lemari rak baja 3D:
    </p>
    <table class="table-sop">
        <thead>
            <tr>
                <th style="width: 25%;">Ruangan Depo</th>
                <th style="width: 25%;">Kapasitas Rak</th>
                <th style="width: 25%;">Standar Muatan Box</th>
                <th style="width: 25%;">Standar Lingkungan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Ruang Arsip Kecil</strong></td>
                <td>Rak A, B, C, D (Maks 4 Baris)</td>
                <td>4 - 5 Box per Baris Rak</td>
                <td rowspan="2" style="vertical-align: middle; text-align: center;">
                    Suhu: <strong>20&deg;C &plusmn; 2&deg;C</strong><br>
                    Kelembaban: <strong>50% &plusmn; 5% RH</strong><br>
                    APAR CO2 &bull; CCTV Aktif
                </td>
            </tr>
            <tr>
                <td><strong>Ruang Arsip Kepesertaan</strong></td>
                <td>Rak A, B, C (Maks 6 Baris)</td>
                <td>4 - 6 Box per Baris Rak</td>
            </tr>
        </tbody>
    </table>

    <div class="page-break"></div>

    <!-- BAB 4 -->
    <div class="section-title">
        <span>BAB IV</span> Sirkulasi Peminjaman &amp; Bukti Tanda Terima Pengembalian
    </div>
    <ol>
        <li><strong>Alur Permohonan Peminjaman:</strong>
            <ul>
                <li>Unit kerja pemohon (Pelayanan, Kepesertaan, atau Keuangan) mengajukan peminjaman berkas fisik.</li>
                <li>Petugas depo mencatat nama peminjam, unit kerja, tanggal pinjam, dan tenggat waktu pengembalian (maksimal 7 - 14 hari kerja).</li>
                <li>Sistem mencetak <strong>Berita Acara Serah Terima Peminjaman (BAP)</strong> rangkap 2 yang ditandatangani peminjam dan staf depo.</li>
            </ul>
        </li>
        <li><strong>Pemantauan Keterlambatan:</strong>
            <ul>
                <li>Berkas yang melewati tenggat waktu otomatis masuk ke kategori <em>Peminjaman Terlambat</em> dan memicu indikator merah pada bilah navigasi.</li>
                <li>Petugas depo dapat mengirimkan pengingat WhatsApp resmi melalui tombol <strong>WA</strong> atau fitur <strong>Broadcast Terlambat</strong>.</li>
            </ul>
        </li>
        <li><strong>Pengembalian &amp; Penerbitan Tanda Terima:</strong>
            <ul>
                <li>Petugas depo memeriksa keutuhan fisik dokumen yang dikembalikan.</li>
                <li>Sistem memproses pengembalian dan menerbitkan <strong>Bukti Tanda Terima Pengembalian Arsip</strong> berformat A5 resmi sebagai bukti pembebasan tanggung jawab fisik peminjam.</li>
            </ul>
        </li>
    </ol>

    <!-- BAB 5 -->
    <div class="section-title">
        <span>BAB V</span> Jadwal Retensi Arsip (JRA) &amp; Berita Acara Pemusnahan ANRI
    </div>
    <p>
        Berdasarkan Jadwal Retensi Arsip (JRA) BPJS Ketenagakerjaan:
    </p>
    <ul>
        <li><strong>Arsip Aktif (0 - 2 Tahun):</strong> Disimpan di depo unit kerja untuk kebutuhan verifikasi klaim harian.</li>
        <li><strong>Arsip Inaktif (2 - 5 Tahun):</strong> Dipindahkan ke penataan statis depo dengan pemantauan mikroklimat berkala.</li>
        <li><strong>Jatuh Tempo Retensi (&gt; 5 Tahun):</strong> Memasuki masa telaah usul musnah sesuai pedoman ANRI. Petugas depo mencetak <strong>Berita Acara Usul Pemusnahan Arsip Fisik</strong> yang ditandatangani Panitia Penilai Arsip dan saksi sebelum pemusnahan massal dilakukan.</li>
    </ul>

    <!-- BAB 6 -->
    <div class="section-title">
        <span>BAB VI</span> Pemeliharaan Fisik Depo, Fumigasi &amp; Pencadangan Data
    </div>
    <ul>
        <li><strong>Fumigasi Depo:</strong> Wajib dilakukan minimal 1 kali setiap 6 bulan bekerja sama dengan vendor berizin ANRI untuk pencegahan hama rayap dan kutu kertas.</li>
        <li><strong>Deep Vacuum Cleaning:</strong> Pembersihan debu fisik berkas dan box arsip dilakukan setiap 3 bulan sekali.</li>
        <li><strong>Pencadangan Basis Data (*Database Backup*):</strong> Petugas IT wajib mengunduh cadangan database `.sql` minimal 1 kali setiap minggu melalui menu <em>Backup Database</em>.</li>
    </ul>

    <!-- LEMBAR PENGESAHAN -->
    <div style="margin-top: 24px;">
        <table class="ttd-table">
            <tr>
                <td>
                    <div>Disusun Oleh,</div>
                    <div class="ttd-jabatan">Tim IT &amp; Pengelola Depo Kearsipan</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-nama">Fajar Dwi Prasetyo</div>
                    <div class="ttd-jabatan">Pengelola Sistem Informasi Kearsipan</div>
                </td>
                <td>
                    <div>Ditetapkan &amp; Disahkan Oleh,</div>
                    <div class="ttd-jabatan">Kepala Kantor Cabang Jakarta Rawamangun</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-nama">Pimpinan Kantor Cabang</div>
                    <div class="ttd-jabatan">BPJS Ketenagakerjaan</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        Buku Panduan Standar Operasional Prosedur (SOP) e-Arsip BPJS Ketenagakerjaan Cabang Jakarta Rawamangun &middot; Berlaku Efektif {{ date('Y') }}
    </div>

</body>
</html>
