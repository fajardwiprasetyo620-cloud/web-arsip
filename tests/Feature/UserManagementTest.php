<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUtama;
    protected User $rekanBiasa;

    protected function setUp(): void
    {
        parent::setUp();
        // Akun pertama (ID 1) otomatis menjadi Admin Utama
        $this->adminUtama = User::factory()->create([
            'name' => 'Fajar Dwi Prasetyo',
            'email' => 'fajardwiprasetyo620@gmail.com',
            'email_verified_at' => now(),
        ]);

        // Akun kedua sebagai rekan tim biasa
        $this->rekanBiasa = User::factory()->create([
            'name' => 'Firman',
            'email' => 'firmanhatta@gmail.com',
            'email_verified_at' => now(),
        ]);
    }

    public function test_halaman_kelola_tim_hanya_bisa_diakses_setelah_login(): void
    {
        // 1. Guest ditolak & diarahkan ke login
        $guestResponse = $this->get(route('pengguna.index'));
        $guestResponse->assertRedirect(route('login'));

        // 2. Anggota tim login bisa mengakses
        $authResponse = $this->actingAs($this->adminUtama)->get(route('pengguna.index'));
        $authResponse->assertOk();
        $authResponse->assertSee('Kelola Rekan Tim Kearsipan', false);
    }

    public function test_siapa_pun_anggota_tim_dapat_mendaftarkan_rekan_baru(): void
    {
        $payload = [
            'name' => 'Budi Pratama',
            'email' => 'budi.pratama@bpjsketenagakerjaan.go.id',
            'password' => 'SandiRahasia123',
            'password_confirmation' => 'SandiRahasia123',
        ];

        // Rekan biasa juga bisa mendaftarkan orang baru saat bergabung ke tim
        $response = $this->actingAs($this->rekanBiasa)
            ->post(route('pengguna.store'), $payload);

        $response->assertRedirect(route('pengguna.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Budi Pratama',
            'email' => 'budi.pratama@bpjsketenagakerjaan.go.id',
        ]);

        $newUser = User::where('email', 'budi.pratama@bpjsketenagakerjaan.go.id')->first();
        $this->assertTrue(Hash::check('SandiRahasia123', $newUser->password));
    }

    public function test_admin_utama_dapat_mengubah_data_dan_reset_password_rekan(): void
    {
        $updatePayload = [
            'name' => 'Firman Diperbarui',
            'email' => 'firman.baru@gmail.com',
            'password' => 'PasswordBaru456',
            'password_confirmation' => 'PasswordBaru456',
        ];

        $response = $this->actingAs($this->adminUtama)
            ->put(route('pengguna.update', $this->rekanBiasa->id), $updatePayload);

        $response->assertRedirect(route('pengguna.index'));
        $response->assertSessionHas('success');

        $this->rekanBiasa->refresh();
        $this->assertEquals('Firman Diperbarui', $this->rekanBiasa->name);
        $this->assertEquals('firman.baru@gmail.com', $this->rekanBiasa->email);
        $this->assertTrue(Hash::check('PasswordBaru456', $this->rekanBiasa->password));
    }

    public function test_rekan_biasa_tidak_bisa_mengubah_akun_orang_lain(): void
    {
        $updatePayload = [
            'name' => 'Fajar Dibajak',
            'email' => 'fajar.hacked@gmail.com',
        ];

        $response = $this->actingAs($this->rekanBiasa)
            ->put(route('pengguna.update', $this->adminUtama->id), $updatePayload);

        $response->assertRedirect(route('pengguna.index'));
        $response->assertSessionHas('error');

        $this->adminUtama->refresh();
        $this->assertEquals('Fajar Dwi Prasetyo', $this->adminUtama->name);
    }

    public function test_rekan_biasa_dilarang_menghapus_akun_rekan_lain(): void
    {
        $rekanKetiga = User::factory()->create([
            'name' => 'Rekan Ketiga',
            'email' => 'ketiga@gmail.com',
        ]);

        $response = $this->actingAs($this->rekanBiasa)
            ->delete(route('pengguna.destroy', $rekanKetiga->id));

        $response->assertRedirect(route('pengguna.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $rekanKetiga->id,
        ]);
    }

    public function test_admin_utama_dapat_menghapus_akun_rekan_lain(): void
    {
        $rekanMutasi = User::factory()->create([
            'name' => 'Rekan Mutasi',
            'email' => 'mutasi@gmail.com',
        ]);

        $response = $this->actingAs($this->adminUtama)
            ->delete(route('pengguna.destroy', $rekanMutasi->id));

        $response->assertRedirect(route('pengguna.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id' => $rekanMutasi->id,
        ]);
    }

    public function test_admin_utama_tidak_dapat_menghapus_akunnya_sendiri(): void
    {
        $response = $this->actingAs($this->adminUtama)
            ->delete(route('pengguna.destroy', $this->adminUtama->id));

        $response->assertRedirect(route('pengguna.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $this->adminUtama->id,
        ]);
    }
}
