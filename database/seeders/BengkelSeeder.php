<?php

namespace Database\Seeders;

use App\Models\Bengkel;
use Illuminate\Database\Seeder;

class BengkelSeeder extends Seeder
{
    public function run(): void
    {
        if (Bengkel::count() > 0) {
            return;
        }

        $dataBengkel = [
            [
                'nama_bengkel' => 'Auto2000 Pasteur Bandung',
                'lokasi' => 'Jl. Dr. Djunjunan No. 192, Sukajadi, Kota Bandung',
                'kontak' => '022-6002000',
                'jenis_layanan' => 'Servis Berkala, Mesin & Hybrid',
                'status_mitra' => 'Aktif',
            ],
            [
                'nama_bengkel' => 'Honda Autobest Soekarno-Hatta',
                'lokasi' => 'Jl. Soekarno-Hatta No. 517, Buahbatu, Kota Bandung',
                'kontak' => '022-7303888',
                'jenis_layanan' => 'Servis Berkala, Transmisi CVT & Rem',
                'status_mitra' => 'Aktif',
            ],
            [
                'nama_bengkel' => 'Mitsubishi Srikandi Cibeureum',
                'lokasi' => 'Jl. Raya Cibeureum No. 48, Andir, Kota Bandung',
                'kontak' => '022-6031900',
                'jenis_layanan' => 'Servis Berkala, Kaki-Kaki & Kopling',
                'status_mitra' => 'Aktif',
            ],
            [
                'nama_bengkel' => 'Bengkel AC & Kelistrikan Prima Jaya',
                'lokasi' => 'Jl. BKR No. 88, Regol, Kota Bandung',
                'kontak' => '0812-2310-4455',
                'jenis_layanan' => 'AC Mobil, Aki & Kelistrikan',
                'status_mitra' => 'Aktif',
            ],
            [
                'nama_bengkel' => 'OtoBan Spooring & Balancing Dago',
                'lokasi' => 'Jl. Ir. H. Juanda No. 214, Coblong, Kota Bandung',
                'kontak' => '0813-9400-7712',
                'jenis_layanan' => 'Ban, Spooring 3D & Balancing',
                'status_mitra' => 'Aktif',
            ],
            [
                'nama_bengkel' => 'Putra Mandiri Body Repair',
                'lokasi' => 'Jl. Terusan Buahbatu No. 115, Bojongsoang, Kab. Bandung',
                'kontak' => '0857-2009-3318',
                'jenis_layanan' => 'Body Repair & Cat Oven',
                'status_mitra' => 'Nonaktif',
            ],
        ];

        foreach ($dataBengkel as $bengkel) {
            Bengkel::create($bengkel);
        }
    }
}
