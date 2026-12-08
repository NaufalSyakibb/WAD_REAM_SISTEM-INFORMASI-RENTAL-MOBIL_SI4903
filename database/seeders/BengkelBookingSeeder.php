<?php

namespace Database\Seeders;

use App\Models\BengkelBooking;
use Illuminate\Database\Seeder;

class BengkelBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (BengkelBooking::count() > 0) {
            return;
        }

        $dataBooking = [
            [
                'nama_pelanggan' => 'Petugas Armada (Toyota Innova Zenix D 1482 ZEN)',
                'telepon' => '0812-8800-1122',
                'cabang' => 'bandung-kota',
                'layanan' => 'servis-rutin',
                'tanggal' => date('Y-m-d', strtotime('+2 days')),
                'waktu' => '08:00',
                'catatan' => 'Servis berkala 20.000 km, ganti oli mesin dan filter udara.',
            ],
            [
                'nama_pelanggan' => 'Budi Santoso (Honda HR-V D 1904 HRV)',
                'telepon' => '0813-2241-9088',
                'cabang' => 'jakarta-selatan',
                'layanan' => 'sporing-balancing',
                'tanggal' => date('Y-m-d', strtotime('+3 days')),
                'waktu' => '10:00',
                'catatan' => 'Setir sedikit menarik ke kiri setelah perjalanan tol luar kota.',
            ],
            [
                'nama_pelanggan' => 'Rizky Ramadhan (Mitsubishi Xpander B 2719 XPN)',
                'telepon' => '0812-2094-5512',
                'cabang' => 'bandung-kota',
                'layanan' => 'servis-ac',
                'tanggal' => date('Y-m-d', strtotime('+4 days')),
                'waktu' => '13:00',
                'catatan' => 'Pembersihan evaporator AC double blower dan isi freon.',
            ],
            [
                'nama_pelanggan' => 'Hendra Wijaya (Honda Brio RS D 1128 BRI)',
                'telepon' => '0821-1567-3390',
                'cabang' => 'jakarta-barat',
                'layanan' => 'tune-up',
                'tanggal' => date('Y-m-d', strtotime('+5 days')),
                'waktu' => '15:00',
                'catatan' => 'Tune up berkala, cek busi dan pembersihan throttle body.',
            ],
        ];

        foreach ($dataBooking as $item) {
            BengkelBooking::create($item);
        }
    }
}
