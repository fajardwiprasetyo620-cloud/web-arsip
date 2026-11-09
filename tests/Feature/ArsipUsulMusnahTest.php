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
}
