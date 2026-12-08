<?php

namespace Tests\Feature;

use App\Models\Armada;
use App\Models\Bengkel;
use App\Models\BengkelBooking;
use App\Models\PaketRental;
use App\Models\RentalBooking;
use App\Models\Sopir;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_diarahkan_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/armada')->assertRedirect('/login');
        $this->get('/paket-rental')->assertRedirect('/login');
        $this->get('/sopir')->assertRedirect('/login');
        $this->get('/bengkel')->assertRedirect('/login');
        $this->get('/booking')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_seeder_mengisi_seluruh_4_modul_dan_booking(): void
    {
        $this->assertEquals(4, User::count());
        $this->assertEquals(7, Armada::count());
        $this->assertEquals(6, PaketRental::count());
        $this->assertEquals(8, Sopir::count());
        $this->assertEquals(6, Bengkel::count());
        $this->assertEquals(4, RentalBooking::count());
    }

    public function test_admin_bisa_akses_semua_halaman(): void
    {
        $admin = User::where('email', 'admin@rental.test')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Pinjamin')->assertSee('hero-showroom.jpg')->assertSee('logo-pinjamin.png');
        $this->actingAs($admin)->get('/armada')->assertOk()->assertSee('Toyota Innova Zenix HEV');
        $this->actingAs($admin)->get('/armada?view=grid')->assertOk()->assertSee('D 1482 ZEN');
        $this->actingAs($admin)->get('/paket-rental')->assertOk()->assertSee('Lepas Kunci');
        $this->actingAs($admin)->get('/sopir')->assertOk()->assertSee('Alvin Pratama');
        $this->actingAs($admin)->get('/sopir?view=list')->assertOk()->assertSee('Rizky Ramadhan');
        $this->actingAs($admin)->get('/bengkel')->assertOk()->assertSee('Auto2000 Pasteur Bandung');
        $this->actingAs($admin)->get('/booking')->assertOk()->assertSee('Pemesanan Sewa Kendaraan');
        $this->actingAs($admin)->get('/users')->assertOk()->assertSee('Manajemen Akun Pengguna');
    }

    public function test_middleware_role_membatasi_akses_pelanggan_dan_petugas(): void
    {
        $pelanggan = User::where('email', 'pelanggan@rental.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@rental.test')->firstOrFail();
        $paket = PaketRental::firstOrFail();
        $bengkel = Bengkel::firstOrFail();

        // Pelanggan boleh melihat semua katalog, tapi diblokir untuk form create & halaman users
        $this->actingAs($pelanggan)->get('/paket-rental')->assertOk();
        $this->actingAs($pelanggan)->get('/bengkel')->assertOk();
        $this->actingAs($pelanggan)->get('/paket-rental/create')->assertForbidden();
        $this->actingAs($pelanggan)->get('/bengkel/create')->assertForbidden();
        $this->actingAs($pelanggan)->get('/users')->assertForbidden();

        // Petugas boleh create/edit 4 modul, tapi diblokir hapus & manajemen users
        $this->actingAs($petugas)->get('/paket-rental/create')->assertOk();
        $this->actingAs($petugas)->get('/bengkel/create')->assertOk();
        $this->actingAs($petugas)->delete('/paket-rental/' . $paket->id)->assertForbidden();
        $this->actingAs($petugas)->delete('/bengkel/' . $bengkel->id)->assertForbidden();
        $this->actingAs($petugas)->get('/users')->assertForbidden();
    }

    public function test_crud_paket_rental_dan_bengkel_berjalan(): void
    {
        $admin = User::where('email', 'admin@rental.test')->firstOrFail();

        // Create, Update, Delete Paket Rental
        $this->actingAs($admin)->post('/paket-rental', [
            'nama_paket' => 'Paket Uji Coba',
            'kategori' => 'All-in',
            'durasi_jam' => 24,
            'biaya_tambahan' => 200000,
            'ketentuan' => 'Termasuk driver dalam kota.',
            'status' => 'Aktif',
        ])->assertRedirect('/paket-rental');

        $paket = PaketRental::where('nama_paket', 'Paket Uji Coba')->firstOrFail();
        $this->actingAs($admin)->put('/paket-rental/' . $paket->id, [
            'nama_paket' => 'Paket Uji Coba Revisi',
            'kategori' => 'Luar Kota',
            'durasi_jam' => 48,
            'biaya_tambahan' => 350000,
            'ketentuan' => 'Termasuk driver luar kota.',
            'status' => 'Aktif',
        ])->assertRedirect('/paket-rental');
        $this->assertDatabaseHas('paket_rentals', ['id' => $paket->id, 'nama_paket' => 'Paket Uji Coba Revisi']);
        $this->actingAs($admin)->delete('/paket-rental/' . $paket->id)->assertRedirect('/paket-rental');

        // Create, Update, Delete Bengkel
        $this->actingAs($admin)->post('/bengkel', [
            'nama_bengkel' => 'Bengkel Test Mandiri',
            'lokasi' => 'Jl. Merdeka No. 10 Bandung',
            'kontak' => '022-4201234',
            'jenis_layanan' => 'Servis Rutin & Ganti Oli',
            'status_mitra' => 'Aktif',
        ])->assertRedirect('/bengkel');

        $bengkel = Bengkel::where('nama_bengkel', 'Bengkel Test Mandiri')->firstOrFail();
        $this->actingAs($admin)->delete('/bengkel/' . $bengkel->id)->assertRedirect('/bengkel');
        $this->assertDatabaseMissing('bengkels', ['id' => $bengkel->id]);
    }

    public function test_pelanggan_bisa_booking_dan_bentrok_tanggal_ditolak(): void
    {
        $pelanggan = User::where('email', 'pelanggan@rental.test')->firstOrFail();
        $armada = Armada::where('status', 'Tersedia')->firstOrFail();
        $paket = PaketRental::where('status', 'Aktif')->firstOrFail();

        $mulai = date('Y-m-d', strtotime('+20 days'));
        $selesai = date('Y-m-d', strtotime('+22 days'));

        $this->actingAs($pelanggan)->post('/booking', [
            'armada_id' => $armada->id,
            'paket_rental_id' => $paket->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'catatan' => 'Booking test pelanggan',
        ])->assertRedirect('/booking');

        // Coba booking tanggal bentrok untuk mobil yang sama -> harus ditolak
        $this->actingAs($pelanggan)->post('/booking', [
            'armada_id' => $armada->id,
            'paket_rental_id' => $paket->id,
            'tanggal_mulai' => date('Y-m-d', strtotime('+21 days')),
            'tanggal_selesai' => date('Y-m-d', strtotime('+23 days')),
        ])->assertSessionHasErrors('tanggal_mulai');
    }

    public function test_semua_endpoint_restful_api_4_modul_aktif(): void
    {
        $this->getJson('/api/summary')
            ->assertOk()
            ->assertJsonPath('metrics.armada_total', 7)
            ->assertJsonPath('metrics.paket_total', 6)
            ->assertJsonPath('metrics.sopir_total', 8)
            ->assertJsonPath('metrics.bengkel_total', 6);

        $this->getJson('/api/armada')->assertOk()->assertJsonPath('count', 7);
        $this->getJson('/api/paket-rental')->assertOk()->assertJsonPath('count', 6);
        $this->getJson('/api/sopir')->assertOk()->assertJsonPath('count', 8);
        $this->getJson('/api/bengkel')->assertOk()->assertJsonPath('count', 6);
        $this->getJson('/api/bengkel-booking')->assertOk()->assertJsonPath('count', 4);
    }

    public function test_modul_booking_servis_bengkel_dari_web_bengkel_berjalan(): void
    {
        $admin = User::where('email', 'admin@rental.test')->firstOrFail();
        $pelanggan = User::where('email', 'pelanggan@rental.test')->firstOrFail();

        $this->actingAs($pelanggan)->get('/bengkel-booking')->assertOk()->assertSee('Booking Servis Bengkel')->assertSee('Mitra Aktif');

        // Pelanggan bisa submit booking servis bengkel
        $this->actingAs($pelanggan)->post('/bengkel-booking', [
            'nama_pelanggan' => 'Andi Pratama',
            'telepon' => '0812-9988-7766',
            'cabang' => 'bandung-kota',
            'layanan' => 'servis-rutin',
            'tanggal' => date('Y-m-d', strtotime('+7 days')),
            'waktu' => '10:00',
            'catatan' => 'Ganti oli dan cek rem.',
        ])->assertRedirect('/bengkel-booking');

        $bk = BengkelBooking::where('nama_pelanggan', 'Andi Pratama')->firstOrFail();

        // Pelanggan tidak boleh edit/hapus
        $this->actingAs($pelanggan)->get('/bengkel-booking/' . $bk->id . '/edit')->assertForbidden();
        $this->actingAs($pelanggan)->delete('/bengkel-booking/' . $bk->id)->assertForbidden();

        // Admin bisa edit dan hapus
        $this->actingAs($admin)->put('/bengkel-booking/' . $bk->id, [
            'nama_pelanggan' => 'Andi Pratama Revisi',
            'telepon' => '0812-9988-7766',
            'cabang' => 'jakarta-selatan',
            'layanan' => 'tune-up',
            'tanggal' => date('Y-m-d', strtotime('+8 days')),
            'waktu' => '13:00',
            'catatan' => 'Jadwal digeser.',
        ])->assertRedirect('/bengkel-booking');

        $this->assertDatabaseHas('bengkel_bookings', [
            'id' => $bk->id,
            'nama_pelanggan' => 'Andi Pratama Revisi',
            'cabang' => 'jakarta-selatan',
        ]);

        $this->actingAs($admin)->delete('/bengkel-booking/' . $bk->id)->assertRedirect('/bengkel-booking');
        $this->assertDatabaseMissing('bengkel_bookings', ['id' => $bk->id]);
    }
}
