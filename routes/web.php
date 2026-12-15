<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\ArsipExportController;
use App\Http\Controllers\ArsipImportController;
use App\Http\Controllers\ArsipQrController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepoPerawatanController;
use App\Http\Controllers\KatalogBoxController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN PUBLIK (Tanpa Login) - Beranda web untuk pencarian karyawan
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');
Route::get('/box', [KatalogBoxController::class, 'show'])->name('katalog.box');
Route::get('/scan-qr', [KatalogController::class, 'scan'])->name('qr.scan');
Route::get('/katalog-lookup', [KatalogController::class, 'lookup'])->name('katalog.lookup');

// 2. HALAMAN ADMIN (Wajib Login)
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/executive-pdf', [DashboardController::class, 'executivePdf'])->name('dashboard.executivePdf');

    // Profil Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Kustom Arsip
    Route::get('/arsip/quick-search', [ArsipController::class, 'quickSearch'])->name('arsip.quickSearch');
    Route::post('/arsip/import', [ArsipImportController::class, 'import'])->name('arsip.import');
    Route::get('/arsip/template-excel', [ArsipImportController::class, 'template'])->name('arsip.template');
    Route::get('/arsip/riwayat/hapus', [ArsipController::class, 'history'])->name('arsip.history');
    Route::post('/arsip/riwayat/{id}/restore', [ArsipController::class, 'restore'])->name('arsip.restore');
    Route::delete('/arsip/riwayat/{id}/force', [ArsipController::class, 'forceDelete'])->name('arsip.forceDelete');

    // Rute Export PDF & Excel Arsip
    Route::get('/export/pdf-arsip', [ArsipExportController::class, 'pdf'])->name('arsip.pdf');
    Route::post('/export/pdf-arsip-selected', [ArsipExportController::class, 'pdfSelected'])->name('arsip.pdf.selected');
    Route::match(['get', 'post'], '/export/pdf-usul-musnah', [ArsipExportController::class, 'usulMusnahPdf'])->name('arsip.pdf.usulMusnah');
    Route::get('/export/excel-arsip', [ArsipExportController::class, 'excel'])->name('arsip.excel');
    Route::get('/export/rekap-program-pdf', [ArsipExportController::class, 'rekapProgramPdf'])->name('arsip.rekapProgramPdf');
    Route::get('/export/rekap-program-excel', [ArsipExportController::class, 'rekapProgramExcel'])->name('arsip.rekapProgramExcel');

    // Rute Hapus Masal
    Route::post('/arsip/bulk-delete', [ArsipController::class, 'bulkDelete'])->name('arsip.bulkDelete');

    // Rute QR Code
    Route::get('/arsip/{arsip}/qrcode', [ArsipController::class, 'printQr'])->name('arsip.qrcode');

    // Cetak banyak QR Code sekaligus (GET & POST: halaman cetak stiker massal)
    // Harus di atas Route::resource('arsip') supaya tidak dianggap arsip/{arsip}.
    Route::match(['get', 'post'], '/arsip/qrcode-massal', [ArsipQrController::class, 'bulk'])->name('arsip.qrcode.bulk');

    // Cetak QR per BOX (satu stiker = satu box, isinya semua berkas di box itu)
    Route::match(['get', 'post'], '/arsip/qrcode-box', [ArsipQrController::class, 'box'])->name('arsip.qrcode.box');

    // Rute file dokumen digital (privat, hanya untuk admin yang login)
    Route::get('/arsip/{arsip}/file', [ArsipController::class, 'file'])->name('arsip.file');
    Route::get('/arsip/{arsip}/viewer', [ArsipController::class, 'viewer'])->name('arsip.file.viewer');

    // Rute Resource Arsip Utama
    Route::resource('arsip', ArsipController::class);

    // Rute Cetak Laporan PDF Peminjaman & Berita Acara (BAP) & Tanda Terima Pengembalian
    Route::get('/peminjaman/berita-acara', [PeminjamanController::class, 'beritaAcara'])->name('peminjaman.bap');
    Route::get('/peminjaman/{peminjaman}/tanda-terima', [PeminjamanController::class, 'tandaTerima'])->name('peminjaman.tandaTerima');
    Route::get('/peminjaman-export-pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.pdf');
    Route::post('/peminjaman-export-pdf-selected', [PeminjamanController::class, 'exportPdfSelected'])->name('peminjaman.pdf.selected');

    // Rute Resource Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('arsip.logs');
    Route::get('/log-aktivitas/excel', [LogAktivitasController::class, 'excel'])->name('arsip.logs.excel');

    // Rute Pemeliharaan & Fumigasi Depo (Standar ANRI)
    Route::get('/depo-perawatan', [DepoPerawatanController::class, 'index'])->name('depo.perawatan.index');
    Route::post('/depo-perawatan', [DepoPerawatanController::class, 'store'])->name('depo.perawatan.store');
    Route::delete('/depo-perawatan/{depoPerawatan}', [DepoPerawatanController::class, 'destroy'])->name('depo.perawatan.destroy');

    // Rute Manajemen Akun Pengguna / Admin (Hanya untuk Admin Internal)
    Route::resource('pengguna', \App\Http\Controllers\UserController::class)->except(['show', 'create', 'edit']);

    // Rute Backup Database (Admin Only)
    Route::get('/database/backup', [\App\Http\Controllers\BackupController::class, 'download'])->name('database.backup');

    // Rute Buku Manual Panduan SOP Kearsipan (PDF)
    Route::get('/panduan-sop-pdf', [\App\Http\Controllers\PanduanController::class, 'sopPdf'])->name('panduan.sopPdf');
});

require __DIR__.'/auth.php';
