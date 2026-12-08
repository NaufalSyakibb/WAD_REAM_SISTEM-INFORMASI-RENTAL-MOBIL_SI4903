<?php
<<<<<<< HEAD

=======
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    use HasFactory;
<<<<<<< HEAD

    protected $table = 'armadas';

    protected $fillable = [
        'unit',
        'gambar',
        'plat',
        'merk',
        'tipe',
        'tahun',
        'transmisi',
        'harga',
        'status',
        'catatan',
    ];

    // Relasi: satu unit armada dapat memiliki banyak riwayat pemesanan
    public function bookings()
    {
        return $this->hasMany(RentalBooking::class, 'armada_id');
    }

    // Mengambil URL foto mobil dari folder public/image
    public function imageUrl()
    {
        $file = $this->gambar;
        if (!empty($file) && file_exists(public_path('image/' . $file))) {
            return asset('image/' . $file);
        }

        return asset('image/mobil2.png');
    }
}
=======
    
    protected $guarded = [];
}
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
