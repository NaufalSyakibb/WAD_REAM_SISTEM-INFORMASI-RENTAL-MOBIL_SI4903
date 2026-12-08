<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sopir extends Model
{
    use HasFactory;

    protected $table = 'sopirs';

    protected $fillable = [
        'nama',
        'nomor_sim',
        'kontak',
        'status_sopir',
        'status_tugas',
        'bisa_ambil_order',
    ];

    // Mengambil huruf pertama nama driver untuk avatar
    public function initials()
    {
        return strtoupper(substr($this->nama, 0, 1));
    }

    // Mengambil foto profil dummy driver dari folder public/image/avatars
    public function fotoUrl()
    {
        $nomor = (($this->id - 1) % 7) + 1;

        return asset('image/avatars/avatar-' . $nomor . '.jpg');
    }
}
