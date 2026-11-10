<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depo_perawatans', function (Blueprint $table) {
            $table->id();
            $table->string('ruangan');
            $table->string('jenis_perawatan');
            $table->date('tanggal_pelaksanaan');
            $table->date('jadwal_berikutnya');
            $table->string('pelaksana')->default('Vendor Pemeliharaan');
            $table->string('petugas_pengawas')->nullable();
            $table->string('status')->default('Selesai');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depo_perawatans');
    }
};
