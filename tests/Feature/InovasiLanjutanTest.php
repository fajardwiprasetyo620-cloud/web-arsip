<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\DepoPerawatan;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InovasiLanjutanTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'email_verified_at' => now(),
        ]);
    }

    public function test_tanda_terima_pengembalian_pdf_berhasil()
    {
        $arsip = Arsip::create([
            'kode_berkas' => 'JHT/TEST/001',
            'nama_berkas' => 'Klaim JHT Budi Santoso',
            'nomor_kpj' => '12345678901',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak A',
            'baris' => 1,
            'box' => 'Box 01',
            'status' => 'Tersedia',
        ]);

        $peminjaman = Peminjaman::create([
            'arsip_id' => $arsip->id,
            'nama_peminjam' => 'Ahmad Fauzi',
            'divisi' => 'Pelayanan',
            'tanggal_pinjam' => now()->subDays(5)->toDateString(),
            'tenggat_waktu' => now()->addDays(2)->toDateString(),
            'tanggal_kembali' => now()->toDateString(),
            'disetujui_oleh' => $this->admin->name,
            'status' => 'Dikembalikan',
        ]);

        $response = $this->actingAs($this->admin)->get(route('peminjaman.tandaTerima', $peminjaman->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_depo_perawatan_dapat_diakses_dan_dicatat()
    {
        // 1. Akses halaman index pemeliharaan depo
        $response = $this->actingAs($this->admin)->get(route('depo.perawatan.index'));
        $response->assertStatus(200);
        $response->assertSee('Pemeliharaan &amp; Fumigasi Depo', false);

        // 2. Simpan catatan pemeliharaan baru
        $postData = [
            'ruangan' => 'Ruang Arsip Kecil',
            'jenis_perawatan' => 'Fumigasi Gas Phosphine Anti Rayap ANRI',
            'tanggal_pelaksanaan' => now()->toDateString(),
            'jadwal_berikutnya' => now()->addMonths(6)->toDateString(),
            'pelaksana' => 'PT Rentokil Initial Indonesia',
            'petugas_pengawas' => 'Staf Kearsipan',
            'status' => 'Selesai',
            'catatan' => 'Preservasi berkas fisik berjalan lancar tanpa residu berbahaya.',
        ];

        $postResponse = $this->actingAs($this->admin)->post(route('depo.perawatan.store'), $postData);
        $postResponse->assertRedirect(route('depo.perawatan.index'));

        $this->assertDatabaseHas('depo_perawatans', [
            'jenis_perawatan' => 'Fumigasi Gas Phosphine Anti Rayap ANRI',
            'ruangan' => 'Ruang Arsip Kecil',
        ]);

        // 3. Hapus catatan pemeliharaan
        $item = DepoPerawatan::first();
        $delResponse = $this->actingAs($this->admin)->delete(route('depo.perawatan.destroy', $item->id));
        $delResponse->assertRedirect(route('depo.perawatan.index'));
        $this->assertDatabaseMissing('depo_perawatans', ['id' => $item->id]);
    }

    public function test_rekap_program_pdf_dan_excel_berhasil()
    {
        Arsip::create([
            'kode_berkas' => 'JHT/01/2026',
            'nama_berkas' => 'Berkas JHT Peserta 1',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak A',
            'baris' => 1,
            'box' => 'Box 01',
            'tanggal_berkas' => now()->subYear()->toDateString(),
            'status' => 'Tersedia',
        ]);

        Arsip::create([
            'kode_berkas' => 'JKK/02/2026',
            'nama_berkas' => 'Berkas JKK Peserta 2',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak B',
            'baris' => 2,
            'box' => 'Box 02',
            'tanggal_berkas' => now()->subYears(6)->toDateString(),
            'status' => 'Tersedia',
        ]);

        // 1. Download Rekap PDF
        $resPdf = $this->actingAs($this->admin)->get(route('arsip.rekapProgramPdf'));
        $resPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $resPdf->headers->get('Content-Type'));

        // 2. Download Rekap Excel
        $resExcel = $this->actingAs($this->admin)->get(route('arsip.rekapProgramExcel'));
        $resExcel->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml', $resExcel->headers->get('Content-Type'));
    }

    public function test_buku_panduan_sop_pdf_berhasil()
    {
        $response = $this->actingAs($this->admin)->get(route('panduan.sopPdf'));
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
