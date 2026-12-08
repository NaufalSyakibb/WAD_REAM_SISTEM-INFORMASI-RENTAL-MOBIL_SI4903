<?php

namespace Database\Seeders;

use App\Models\Armada;
use App\Models\PaketRental;
use App\Models\RentalBooking;
use App\Models\User;
use Illuminate\Database\Seeder;

class RentalBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (RentalBooking::count() > 0) {
            return;
        }

        $pelanggan = User::where('email', 'pelanggan@rental.test')->first();
        $armada1 = Armada::where('plat', 'D 1482 ZEN')->first();
        $armada2 = Armada::where('plat', 'D 1904 HRV')->first();
        $armada3 = Armada::where('plat', 'B 2719 XPN')->first();
        $armada4 = Armada::where('plat', 'D 1128 BRI')->first();

        $paketAllIn = PaketRental::where('kategori', 'All-in')->first();
        $paketLepas = PaketRental::where('kategori', 'Lepas Kunci')->first();
        $paketLuar = PaketRental::where('kategori', 'Luar Kota')->first();

        if (!$pelanggan || !$armada1 || !$armada2 || !$armada3 || !$armada4) {
            return;
        }

        $bookings = [
            [
                'user_id' => $pelanggan->id,
                'armada_id' => $armada2->id,
                'paket_rental_id' => $paketAllIn ? $paketAllIn->id : null,
                'tanggal_mulai' => date('Y-m-d', strtotime('+1 day')),
                'tanggal_selesai' => date('Y-m-d', strtotime('+3 days')),
                'harga_per_hari' => $armada2->harga,
                'biaya_paket' => $paketAllIn ? $paketAllIn->biaya_tambahan : 0,
                'total_harga' => ($armada2->harga * 2) + ($paketAllIn ? $paketAllIn->biaya_tambahan : 0),
                'status' => 'approved',
                'catatan' => 'Jemput di Stasiun Bandung pukul 08.00 WIB.',
            ],
            [
                'user_id' => $pelanggan->id,
                'armada_id' => $armada1->id,
                'paket_rental_id' => $paketLuar ? $paketLuar->id : null,
                'tanggal_mulai' => date('Y-m-d', strtotime('+4 days')),
                'tanggal_selesai' => date('Y-m-d', strtotime('+6 days')),
                'harga_per_hari' => $armada1->harga,
                'biaya_paket' => $paketLuar ? $paketLuar->biaya_tambahan : 0,
                'total_harga' => ($armada1->harga * 2) + ($paketLuar ? $paketLuar->biaya_tambahan : 0),
                'status' => 'pending',
                'catatan' => 'Perjalanan dinas Bandung - Jakarta, butuh driver berpengalaman.',
            ],
            [
                'user_id' => $pelanggan->id,
                'armada_id' => $armada4->id,
                'paket_rental_id' => $paketLepas ? $paketLepas->id : null,
                'tanggal_mulai' => date('Y-m-d', strtotime('+2 days')),
                'tanggal_selesai' => date('Y-m-d', strtotime('+3 days')),
                'harga_per_hari' => $armada4->harga,
                'biaya_paket' => 0,
                'total_harga' => $armada4->harga,
                'status' => 'pending',
                'catatan' => 'Lepas kunci dalam kota, ambil unit di kantor.',
            ],
            [
                'user_id' => $pelanggan->id,
                'armada_id' => $armada3->id,
                'paket_rental_id' => $paketLepas ? $paketLepas->id : null,
                'tanggal_mulai' => date('Y-m-d', strtotime('-5 days')),
                'tanggal_selesai' => date('Y-m-d', strtotime('-3 days')),
                'harga_per_hari' => $armada3->harga,
                'biaya_paket' => 0,
                'total_harga' => $armada3->harga * 2,
                'status' => 'rejected',
                'catatan' => 'Jadwal bentrok dengan perawatan rutin berkala.',
            ],
        ];

        foreach ($bookings as $item) {
            RentalBooking::create($item);
        }
    }
}
