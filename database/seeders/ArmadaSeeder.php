<?php

namespace Database\Seeders;

use App\Models\Armada;
use Illuminate\Database\Seeder;

class ArmadaSeeder extends Seeder
{
    public function run(): void
    {
        if (Armada::count() > 0) {
            return;
        }

        $units = [
            [
                'unit' => 'Toyota Innova Zenix HEV',
                'gambar' => 'mobil5.png',
                'plat' => 'D 1482 ZEN',
                'merk' => 'Toyota',
                'tipe' => 'MPV',
                'tahun' => 2024,
                'transmisi' => 'Otomatis (AT)',
                'harga' => 750000,
                'status' => 'Tersedia',
                'catatan' => 'Hybrid 7-seater, captain seat, kamera 360, servis rutin berkala terakhir 12 hari lalu. Ideal untuk eksekutif & perjalanan luar kota.',
            ],
            [
                'unit' => 'Honda HR-V SE CVT',
                'gambar' => 'mobil2.png',
                'plat' => 'D 1904 HRV',
                'merk' => 'Honda',
                'tipe' => 'SUV',
                'tahun' => 2024,
                'transmisi' => 'Otomatis (AT)',
                'harga' => 650000,
                'status' => 'Disewa',
                'catatan' => 'Panoramic glass roof, Honda Sensing aktif, interior kulit hitam bersih. Sedang digunakan untuk rute Bandung - Jakarta.',
            ],
            [
                'unit' => 'Mitsubishi Xpander Ultimate',
                'gambar' => 'mobil3.png',
                'plat' => 'B 2719 XPN',
                'merk' => 'Mitsubishi',
                'tipe' => 'MPV',
                'tahun' => 2023,
                'transmisi' => 'Otomatis (AT)',
                'harga' => 520000,
                'status' => 'Tersedia',
                'catatan' => 'Kabin lega 7 penumpang, suspensi empuk, dual AC dingin, cocok untuk wisata keluarga dan drop bandara.',
            ],
            [
                'unit' => 'Honda Brio RS Urbanite',
                'gambar' => 'mobil4.jpeg',
                'plat' => 'D 1128 BRI',
                'merk' => 'Honda',
                'tipe' => 'Hatchback',
                'tahun' => 2023,
                'transmisi' => 'Otomatis (AT)',
                'harga' => 360000,
                'status' => 'Tersedia',
                'catatan' => 'Irit BBM 1:18 km/L, lincah untuk mobilitas dalam kota Bandung, Apple CarPlay & kamera mundur tersedia.',
            ],
            [
                'unit' => 'Mitsubishi Xpander Sport MT',
                'gambar' => 'mobil3.png',
                'plat' => 'B 8431 KLM',
                'merk' => 'Mitsubishi',
                'tipe' => 'MPV',
                'tahun' => 2022,
                'transmisi' => 'Manual (MT)',
                'harga' => 440000,
                'status' => 'Tersedia',
                'catatan' => 'Transmisi manual responsif untuk tanjakan Lembang & Ciwidey, kampas kopling baru, bagasi luas.',
            ],
            [
                'unit' => 'Honda HR-V E CVT',
                'gambar' => 'mobil2.png',
                'plat' => 'D 1775 RNT',
                'merk' => 'Honda',
                'tipe' => 'SUV',
                'tahun' => 2023,
                'transmisi' => 'Otomatis (AT)',
                'harga' => 600000,
                'status' => 'Tersedia',
                'catatan' => 'Kondisi prima, odometer rendah 24.500 km, dilengkapi dashcam depan-belakang dan e-Toll cadangan.',
            ],
            [
                'unit' => 'Honda Brio Satya E MT',
                'gambar' => 'mobil4.jpeg',
                'plat' => 'D 1093 STY',
                'merk' => 'Honda',
                'tipe' => 'Hatchback',
                'tahun' => 2022,
                'transmisi' => 'Manual (MT)',
                'harga' => 320000,
                'status' => 'Disewa',
                'catatan' => 'Pilihan ekonomis paket lepas kunci harian, perawatan rutin terjaga, interior bebas asap rokok.',
            ],
        ];

        foreach ($units as $unit) {
            Armada::create($unit);
        }
    }
}
