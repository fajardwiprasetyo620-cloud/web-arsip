<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArsipUsulMusnahTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_tamu_diarahkan_ke_login_saat_akses_usul_musnah_pdf(): void
    {
        $response = $this->get(route('arsip.pdf.usulMusnah'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_bisa_mengunduh_berita_acara_usul_musnah_pdf(): void
    {
        // Buat arsip lebih dari 5 tahun lalu (jatuh tempo)
        Arsip::create([
            'kode_berkas' => 'JHT-2018-001',
            'nama_berkas' => 'Klaim JHT Arsip Lama 2018',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak A',
            'baris' => 1,
            'box' => '01',
            'tanggal_berkas' => '2018-03-15',
            'status' => 'Tersedia',
        ]);

        $response = $this->actingAs($this->admin)->get(route('arsip.pdf.usulMusnah'));

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_admin_bisa_mengunduh_bap_pemusnahan_berdasarkan_id_terpilih(): void
    {
        $arsip1 = Arsip::create([
            'kode_berkas' => 'JHT-2017-001',
            'nama_berkas' => 'Klaim JHT 2017',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak A',
            'baris' => 1,
            'box' => '01',
            'tanggal_berkas' => '2017-05-10',
            'jumlah_bayar' => 15000000,
            'status' => 'Tersedia',
        ]);

        $arsip2 = Arsip::create([
            'kode_berkas' => 'JKK-2016-002',
            'nama_berkas' => 'Klaim JKK 2016',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak B',
            'baris' => 2,
            'box' => '02',
            'tanggal_berkas' => '2016-08-20',
            'jumlah_bayar' => 25000000,
            'status' => 'Tersedia',
        ]);

        $response = $this->actingAs($this->admin)->post(route('arsip.pdf.usulMusnah'), [
            'ids' => [$arsip1->id, $arsip2->id],
        ]);

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_lookup_katalog_mengembalikan_detail_berkas(): void
    {
        $arsip = Arsip::create([
            'kode_berkas' => 'BPU/01/TEST/2026',
            'nomor_penetapan' => 'KL20260101001',
            'nama_berkas' => 'Klaim BPU 2026',
            'nama_tenaga_kerja' => 'BUDI SANTOSO',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak A',
            'baris' => 1,
            'box' => '01',
            'jumlah_bayar' => 5000000,
            'status' => 'Tersedia',
        ]);

        // Lookup berdasarkan kode berkas
        $res = $this->get(route('katalog.lookup', ['code' => 'BPU/01/TEST/2026']));
        $res->assertOk()
            ->assertJson([
                'found' => true,
                'type' => 'berkas',
                'kode_berkas' => 'BPU/01/TEST/2026',
                'nama_tenaga_kerja' => 'BUDI SANTOSO',
            ]);

        // Lookup berdasarkan nomor penetapan
        $resPenetapan = $this->get(route('katalog.lookup', ['code' => 'KL20260101001']));
        $resPenetapan->assertOk()
            ->assertJson([
                'found' => true,
                'kode_berkas' => 'BPU/01/TEST/2026',
            ]);
    }

    public function test_viewer_dokumen_menampilkan_watermark_uu_pdp(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $namaFile = 'berkas-test_watermark.pdf';
        \Illuminate\Support\Facades\Storage::disk('local')->put('arsip_digital/'.$namaFile, 'pdf content');

        $arsip = Arsip::create([
            'kode_berkas' => 'JHT-TEST-WATERMARK',
            'nama_berkas' => 'Klaim Watermark',
            'ruangan' => 'Ruang Arsip Kecil',
            'rak' => 'Rak A',
            'baris' => 1,
            'box' => '01',
            'file_dokumen' => $namaFile,
            'status' => 'Tersedia',
        ]);

        $res = $this->actingAs($this->admin)->get(route('arsip.file.viewer', $arsip));
        $res->assertOk()
            ->assertSee('UU PDP Terproteksi')
            ->assertSee('RAHASIA BPJS KETENAGAKERJAAN')
            ->assertSee($this->admin->name);
    }
}
