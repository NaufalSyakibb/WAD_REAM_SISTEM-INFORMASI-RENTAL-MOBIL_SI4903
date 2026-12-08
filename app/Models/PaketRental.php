<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{
    use HasFactory;

    protected $table = 'paket_rentals';

    protected $fillable = [
        'nama_paket',
        'kategori',
        'durasi_jam',
        'biaya_tambahan',
        'ketentuan',
        'status',
    ];

    // Relasi: satu paket rental bisa dipakai di banyak pemesanan
    public function bookings()
    {
        return $this->hasMany(RentalBooking::class, 'paket_rental_id');
    }
}
