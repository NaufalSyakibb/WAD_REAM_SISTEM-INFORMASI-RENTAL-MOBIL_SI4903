<?php

namespace Database\Seeders;

use App\Models\Sopir;
use Illuminate\Database\Seeder;

class SopirSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [
            [
                'nama' => 'Alvin Pratama',
                'nomor_sim' => '1111-8888-9298-9839',
                'kontak' => '0812-8989-3827',
                'status_sopir' => 'Aktif',
                'status_tugas' => 'Mengemudi',
                'bisa_ambil_order' => 'Tidak',
            ],
            [
                'nama' => 'Budi Santoso',
                'nomor_sim' => '1204-7741-0092-3110',
                'kontak' => '0813-2241-9088',
                'status_sopir' => 'Aktif',
                'status_tugas' => 'Mengemudi',
                'bisa_ambil_order' => 'Tidak',
            ],
            [
                'nama' => 'Dimas Nugroho',
                'nomor_sim' => '1408-5519-8832-4421',
                'kontak' => '0856-9102-7745',
                'status_sopir' => 'Aktif',
                'status_tugas' => 'Mengemudi',
                'bisa_ambil_order' => 'Tidak',
            ],
            [
                'nama' => 'Rizky Ramadhan',
                'nomor_sim' => '1302-6620-4175-8803',
                'kontak' => '0812-2094-5512',
                'status_sopir' => 'Aktif',
                'status_tugas' => 'Tersedia',
                'bisa_ambil_order' => 'Ya',
            ],
            [
                'nama' => 'Hendra Wijaya',
                'nomor_sim' => '1109-4432-7761-2904',
                'kontak' => '0821-1567-3390',
                'status_sopir' => 'Aktif',
                'status_tugas' => 'Tersedia',
                'bisa_ambil_order' => 'Ya',
            ],
            [
                'nama' => 'Fajar Hidayat',
                'nomor_sim' => '1507-3390-6124-7752',
                'kontak' => '0878-8340-1129',
                'status_sopir' => 'Aktif',
                'status_tugas' => 'Tersedia',
                'bisa_ambil_order' => 'Ya',
            ],
            [
                'nama' => 'Agus Setiawan',
                'nomor_sim' => '1011-9084-2253-6180',
                'kontak' => '0857-2190-6643',
                'status_sopir' => 'Nonaktif',
                'status_tugas' => 'Tersedia',
                'bisa_ambil_order' => 'Tidak',
            ],
            [
                'nama' => 'Taufik Kurniawan',
                'nomor_sim' => '1603-2187-5540-1398',
                'kontak' => '0819-4402-8871',
                'status_sopir' => 'Nonaktif',
                'status_tugas' => 'Tersedia',
                'bisa_ambil_order' => 'Tidak',
            ],
        ];

        foreach ($drivers as $driver) {
            Sopir::updateOrCreate(
                ['nomor_sim' => $driver['nomor_sim']],
                $driver
            );
        }
    }
}
