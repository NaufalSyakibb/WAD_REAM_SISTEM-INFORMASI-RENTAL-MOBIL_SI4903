<?php

namespace Tests\Feature;

use App\Models\Armada;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesArmadaTest extends TestCase
{
    use RefreshDatabase;

    private function userDenganRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function buatArmada(): Armada
    {
        return Armada::create([
            'unit'      => 'Avanza',
            'gambar'    => 'tidak-ada.jpg',
            'plat'      => 'D 1234 ABC',
            'merk'      => 'Toyota',
            'tipe'      => 'MPV',
            'tahun'     => 2022,
            'transmisi' => 'Manual (MT)',
            'harga'     => 350000,
            'status'    => 'Tersedia',
            'catatan'   => 'Unit uji',
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/armada')->assertRedirect(route('login'));
        $this->get('/armada/create')->assertRedirect(route('login'));
    }

    public function test_pelanggan_hanya_boleh_melihat_katalog(): void
    {
        $pelanggan = $this->userDenganRole('pelanggan');
        $armada = $this->buatArmada();

        $this->actingAs($pelanggan)->get('/armada')->assertOk();
        $this->actingAs($pelanggan)->get('/armada/create')->assertForbidden();
        $this->actingAs($pelanggan)->get("/armada/{$armada->id}/edit")->assertForbidden();
        $this->actingAs($pelanggan)->delete("/armada/{$armada->id}")->assertForbidden();
    }

    public function test_petugas_boleh_tambah_dan_edit_tapi_tidak_boleh_hapus(): void
    {
        $petugas = $this->userDenganRole('petugas');
        $armada = $this->buatArmada();

        $this->actingAs($petugas)->get('/armada/create')->assertOk();
        $this->actingAs($petugas)->get("/armada/{$armada->id}/edit")->assertOk();
        $this->actingAs($petugas)->delete("/armada/{$armada->id}")->assertForbidden();

        $this->assertDatabaseHas('armadas', ['id' => $armada->id]);
    }

    public function test_admin_boleh_menghapus_armada(): void
    {
        $admin = $this->userDenganRole('admin');
        $armada = $this->buatArmada();

        $this->actingAs($admin)->delete("/armada/{$armada->id}")
            ->assertRedirect(route('armada.index'));

        $this->assertDatabaseMissing('armadas', ['id' => $armada->id]);
    }

    public function test_register_membuat_akun_pelanggan_dan_mengabaikan_input_role(): void
    {
        $this->post('/register', [
            'name'                  => 'Budi',
            'email'                 => 'budi@example.com',
            'password'              => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role'                  => 'admin', // percobaan eskalasi hak akses
        ])->assertRedirect(route('armada.index'));

        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => 'pelanggan']);
        $this->assertAuthenticated();
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com']); // password: "password"

        $this->post('/login', ['email' => 'a@example.com', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'a@example.com', 'password' => 'password'])
            ->assertRedirect(route('armada.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = $this->userDenganRole('pelanggan');

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
