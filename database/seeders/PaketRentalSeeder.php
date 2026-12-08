<?php

namespace Database\Seeders;

use App\Models\PaketRental;
use Illuminate\Database\Seeder;

class PaketRentalSeeder extends Seeder
{
    public function run(): void
    {
        if (PaketRental::count() > 0) {
            return;
        }

        $dataPaket = [
            [
                'nama_paket' => 'Lepas Kunci Harian (12 Jam)',
                'kategori' => 'Lepas Kunci',
                'durasi_jam' => 12,
                'biaya_tambahan' => 0,
                'ketentuan' => 'Wajib menunjukkan KTP & SIM A aktif. BBM dikembalikan sesuai posisi awal. Overtime Rp 35.000/jam.',
                'status' => 'Aktif',
            ],
            [
                'nama_paket' => 'Lepas Kunci Full Day (24 Jam)',
                'kategori' => 'Lepas Kunci',
                'durasi_jam' => 24,
                'biaya_tambahan' => 0,
                'ketentuan' => 'Penggunaan area dalam kota Bandung Raya. Wajib verifikasi identitas & deposit keamanan Rp 300.000.',
                'status' => 'Aktif',
            ],
            [
                'nama_paket' => 'Paket All-in Dalam Kota + Driver',
                'kategori' => 'All-in',
                'durasi_jam' => 12,
                'biaya_tambahan' => 250000,
                'ketentuan' => 'Sudah termasuk jasa driver profesional dan BBM dalam kota. Belum termasuk biaya parkir dan tiket wisata.',
                'status' => 'Aktif',
            ],
            [
                'nama_paket' => 'Paket All-in Wisata & Bandara',
                'kategori' => 'All-in',
                'durasi_jam' => 16,
                'biaya_tambahan' => 350000,
                'ketentuan' => 'Termasuk driver, BBM, tol dalam kota, serta antar-jemput Bandara Kertajati / Soekarno-Hatta.',
                'status' => 'Aktif',
            ],
            [
                'nama_paket' => 'Paket Luar Kota Jawa Barat',
                'kategori' => 'Luar Kota',
                'durasi_jam' => 24,
                'biaya_tambahan' => 300000,
                'ketentuan' => 'Berlaku rute Bandung - Jabodetabek - Cirebon - Garut - Pangandaran. Termasuk driver, belum termasuk tol & makan driver.',
                'status' => 'Aktif',
            ],
            [
                'nama_paket' => 'Paket Luar Kota Antar Provinsi',
                'kategori' => 'Luar Kota',
                'durasi_jam' => 48,
                'biaya_tambahan' => 550000,
                'ketentuan' => 'Untuk perjalanan lintas provinsi (Jawa Tengah / Yogyakarta / Jawa Timur). Minimal durasi 2 hari sewa.',
                'status' => 'Nonaktif',
            ],
        ];

        foreach ($dataPaket as $paket) {
            PaketRental::create($paket);
        }
    }
}
