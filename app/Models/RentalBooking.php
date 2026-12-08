<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalBooking extends Model
{
    use HasFactory;

    protected $table = 'rental_bookings';

    protected $fillable = [
        'user_id',
        'armada_id',
        'paket_rental_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'harga_per_hari',
        'biaya_paket',
        'total_harga',
        'status',
        'catatan',
    ];

    // Relasi: pemesanan ini dimiliki oleh satu user (pelanggan)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: pemesanan ini menyewa satu unit armada
    public function armada()
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    // Relasi: pemesanan ini memilih satu paket rental
    public function paket()
    {
        return $this->belongsTo(PaketRental::class, 'paket_rental_id');
    }
}
