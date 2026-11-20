<?php

namespace Database\Seeders;

use App\Models\User;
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
    }
}
