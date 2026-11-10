<?php

namespace Database\Seeders;

use App\Models\DepoPerawatan;
use Illuminate\Database\Seeder;

class DepoPerawatanSeeder extends Seeder
{
    public function run(): void
    {
        if (DepoPerawatan::count() === 0) {
            DepoPerawatan::create([
                'ruangan' => 'Ruang Arsip Kecil',
                'jenis_perawatan' => 'Fumigasi Anti-Rayap & Pengendalian Hama Arsip (Standar ANRI)',
                'tanggal_pelaksanaan' => now()->subMonths(2)->toDateString(),
                'jadwal_berikutnya' => now()->addMonths(4)->toDateString(),
                'pelaksana' => 'PT Rentokil Initial Indonesia (Vendor Tersertifikasi ANRI)',
                'petugas_pengawas' => 'Fajar Dwi Prasetyo / Tim Kearsipan',
                'status' => 'Selesai',
                'catatan' => 'Penyemprotan gas phosphine aman arsip, sanitasi sela-sela lemari baja rak A - D, bebas rayap dan kutu buku.',
            ]);

            DepoPerawatan::create([
                'ruangan' => 'Ruang Arsip Kepesertaan',
                'jenis_perawatan' => 'Deep Vacuum Cleaning & Pembersihan Debu Kotak Arsip',
                'tanggal_pelaksanaan' => now()->subWeeks(3)->toDateString(),
                'jadwal_berikutnya' => now()->addWeeks(9)->toDateString(),
                'pelaksana' => 'Tim Internal Depo Kearsipan Cabang Rawamangun',
                'petugas_pengawas' => 'Pengelola Arsip Depo',
                'status' => 'Selesai',
                'catatan' => 'Vakum filter HEPA untuk 54 box fisik, pembersihan rak A s/d C, penyedotan debu lorong 1.5M.',
            ]);

            DepoPerawatan::create([
                'ruangan' => 'Semua Ruangan Depo',
                'jenis_perawatan' => 'Kalibrasi AC Precision & Sensor Suhu/Kelembaban (RH 50%)',
                'tanggal_pelaksanaan' => now()->subMonth()->toDateString(),
                'jadwal_berikutnya' => now()->addMonths(5)->toDateString(),
                'pelaksana' => 'Teknisi HVAC Gedung BPJS Ketenagakerjaan',
                'petugas_pengawas' => 'Staf Sarana & Prasarana',
                'status' => 'Selesai',
                'catatan' => 'Suhu ruang stabil pada 20°C, kelembaban terjaga pada 50% RH sesuai standar ANRI.',
            ]);
        }
    }
}
