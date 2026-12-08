<?php

namespace Database\Seeders;

use App\Models\User;
<<<<<<< HEAD
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya dijalankan di lingkungan local / testing (sesuai Modul 4)
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        // Daftar akun demo untuk pengujian tiap role
        $daftarAkun = [
            [
                'name' => 'Admin Operasional',
                'email' => 'admin@rental.test',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Petugas Armada',
                'email' => 'petugas@rental.test',
                'password' => 'password123',
                'role' => User::ROLE_PETUGAS,
            ],
            [
                'name' => 'Pelanggan Demo',
                'email' => 'pelanggan@rental.test',
                'password' => 'password123',
                'role' => User::ROLE_PELANGGAN,
            ],
            [
                'name' => 'Admin SopirKu',
                'email' => 'admin@sopirku.test',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
            ],
        ];

        foreach ($daftarAkun as $akun) {
            $user = User::firstOrNew(['email' => $akun['email']]);
            $user->name = $akun['name'];
            $user->password = Hash::make($akun['password']);
            $user->role = $akun['role'];
            $user->email_verified_at = now();
            $user->save();
        }

        // Memanggil seeder seluruh 4 modul utama + data transaksi booking
        $this->call([
            ArmadaSeeder::class,
            SopirSeeder::class,
            PaketRentalSeeder::class,
            BengkelSeeder::class,
            BengkelBookingSeeder::class,
            RentalBookingSeeder::class,
        ]);
=======
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Akun demo (password semuanya: password123)
     */
    public function run(): void
    {
        $akun = [
            ['name' => 'Admin Rental',    'email' => 'admin@rental.test',     'role' => User::ROLE_ADMIN],
            ['name' => 'Petugas Rental',  'email' => 'petugas@rental.test',   'role' => User::ROLE_PETUGAS],
            ['name' => 'Pelanggan Demo',  'email' => 'pelanggan@rental.test', 'role' => User::ROLE_PELANGGAN],
        ];

        foreach ($akun as $a) {
            $user = User::firstOrNew(['email' => $a['email']]);
            $user->name = $a['name'];
            $user->password = 'password123'; // otomatis di-hash oleh cast 'hashed'
            $user->role = $a['role'];
            $user->save();
        }
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    }
}
