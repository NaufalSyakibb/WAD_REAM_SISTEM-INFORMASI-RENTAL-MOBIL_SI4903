<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bengkel extends Model
{
    use HasFactory;

    protected $table = 'bengkels';

    protected $fillable = [
        'nama_bengkel',
        'lokasi',
        'kontak',
        'jenis_layanan',
        'status_mitra',
    ];
}
