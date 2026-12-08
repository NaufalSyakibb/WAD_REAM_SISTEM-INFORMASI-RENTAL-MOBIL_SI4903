<?php

namespace App\Models;

<<<<<<< HEAD
=======
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
<<<<<<< HEAD
    use HasFactory, Notifiable;

    // Daftar role yang tersedia di sistem
    const ROLE_ADMIN = 'admin';
    const ROLE_PETUGAS = 'petugas';
    const ROLE_PELANGGAN = 'pelanggan';

    // Kolom yang boleh diisi lewat create() / update()
    // Kolom 'role' sengaja tidak masuk fillable agar aman dari form register
=======
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN     = 'admin';
    public const ROLE_PETUGAS   = 'petugas';
    public const ROLE_PELANGGAN = 'pelanggan';

    /**
     * Sengaja TIDAK memasukkan 'role' ke $fillable supaya role tidak bisa
     * diubah lewat request (mass assignment). Role selalu di-set eksplisit.
     *
     * @var list<string>
     */
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

<<<<<<< HEAD
=======
    /**
     * @var list<string>
     */
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
=======
    /**
     * @return array<string, string>
     */
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

<<<<<<< HEAD
    // Relasi: satu user dapat memiliki banyak pemesanan sewa
    public function bookings()
    {
        return $this->hasMany(RentalBooking::class, 'user_id');
    }

    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role == self::ROLE_ADMIN;
    }

    // Cek apakah user boleh mengelola data (admin atau petugas)
    public function bisaKelola()
    {
        if ($this->role == self::ROLE_ADMIN || $this->role == self::ROLE_PETUGAS) {
            return true;
        }

        return false;
    }

    // Label role untuk ditampilkan di tampilan
    public function roleLabel()
    {
        if ($this->role == self::ROLE_ADMIN) {
            return 'Administrator';
        } elseif ($this->role == self::ROLE_PETUGAS) {
            return 'Petugas Operasional';
        } else {
            return 'Pelanggan';
        }
    }

    // Ambil huruf pertama nama sebagai inisial avatar (seperti Modul 3)
    public function initials()
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    // Mengambil foto profil dummy dari folder public/image/avatars
    public function fotoUrl()
    {
        $nomor = (($this->id - 1) % 7) + 1;

        return asset('image/avatars/avatar-' . $nomor . '.jpg');
=======
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    public function isPelanggan(): bool
    {
        return $this->role === self::ROLE_PELANGGAN;
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    }
}
