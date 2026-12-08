<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BengkelBooking extends Model
{
    use HasFactory;

    protected $table = 'bengkel_bookings';

    protected $fillable = [
        'nama_pelanggan',
        'telepon',
        'cabang',
        'layanan',
        'tanggal',
        'waktu',
        'catatan',
    ];

    // Mengubah kode cabang menjadi label kota yang rapi
    public function labelCabang()
    {
        $daftar = [
            'bandung-kota' => 'Bandung Kota',
            'jakarta-selatan' => 'Jakarta Selatan',
            'jakarta-barat' => 'Jakarta Barat',
            'surabaya-timur' => 'Surabaya Timur',
            'medan-kota' => 'Medan Kota',
        ];

        if (isset($daftar[$this->cabang])) {
            return $daftar[$this->cabang];
        }

        return $this->cabang;
    }

    // Mengubah kode layanan menjadi nama layanan yang mudah dibaca
    public function labelLayanan()
    {
        $daftar = [
            'servis-rutin' => 'Servis Rutin / Ganti Oli',
            'tune-up' => 'Tune Up & Diagnostic Engine',
            'sporing-balancing' => 'Spooring & Balancing',
            'servis-ac' => 'Perawatan AC',
            'overhaul' => 'General Overhaul',
        ];

        if (isset($daftar[$this->layanan])) {
            return $daftar[$this->layanan];
        }

        return $this->layanan;
    }
}
