<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom-kolom standar formulir LPK (Voucher Jaminan) BPJS Ketenagakerjaan:
     * - nomor_penetapan
     * - kode_transaksi
     * - nomor_kpj
     * - nama_tenaga_kerja
     * - nama_perusahaan
     * - pph_21
     * - jumlah_bayar
     * - bank
     * - nomor_rekening
     * - atas_nama
     * - jumlah_lembar
     * - tingkat_perkembangan
     * - keterangan
     */
    public function up(): void
    {
        Schema::table('arsips', function (Blueprint $table) {
            $table->string('nomor_penetapan')->nullable()->after('kode_berkas');
            $table->string('kode_transaksi')->nullable()->after('nomor_penetapan');
            $table->string('nomor_kpj', 50)->nullable()->after('nama_berkas');
            $table->string('nama_tenaga_kerja')->nullable()->after('nomor_kpj');
            $table->string('nama_perusahaan')->nullable()->after('nama_tenaga_kerja');
            $table->decimal('pph_21', 15, 2)->default(0)->after('nama_perusahaan');
            $table->decimal('jumlah_bayar', 15, 2)->default(0)->after('pph_21');
            $table->string('bank', 50)->nullable()->after('jumlah_bayar');
            $table->string('nomor_rekening', 50)->nullable()->after('bank');
            $table->string('atas_nama')->nullable()->after('nomor_rekening');
            $table->unsignedInteger('jumlah_lembar')->default(1)->after('atas_nama');
            $table->string('tingkat_perkembangan', 50)->default('Asli')->after('jumlah_lembar');
            $table->text('keterangan')->nullable()->after('tingkat_perkembangan');

            $table->index(['nomor_kpj']);
            $table->index(['nama_tenaga_kerja']);
            $table->index(['nama_perusahaan']);
            $table->index(['nomor_penetapan']);
        });
    }

    public function down(): void
    {
        Schema::table('arsips', function (Blueprint $table) {
            $table->dropIndex(['nomor_kpj']);
            $table->dropIndex(['nama_tenaga_kerja']);
            $table->dropIndex(['nama_perusahaan']);
            $table->dropIndex(['nomor_penetapan']);

            $table->dropColumn([
                'nomor_penetapan',
                'kode_transaksi',
                'nomor_kpj',
                'nama_tenaga_kerja',
                'nama_perusahaan',
                'pph_21',
                'jumlah_bayar',
                'bank',
                'nomor_rekening',
                'atas_nama',
                'jumlah_lembar',
                'tingkat_perkembangan',
                'keterangan',
            ]);
        });
    }
};
