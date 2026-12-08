<?php

use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
<<<<<<< HEAD
use App\Http\Controllers\BengkelBookingController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaketRentalController;
use App\Http\Controllers\RentalBookingController;
use App\Http\Controllers\SopirController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama otomatis mengarahkan ke dashboard atau login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// ======================================================
// 1. Middleware guest (Hanya untuk tamu / belum login)
// ======================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1') // Batasi maks 20 percobaan login per menit (Modul 4)
=======
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('armada.index');
});

/*
|--------------------------------------------------------------------------
| Authentication (hanya untuk tamu / belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1') // maks. 5 percobaan login per menit
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

<<<<<<< HEAD
// ======================================================
// 2. Middleware auth (Wajib login untuk seluruh fitur)
// ======================================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Operasional Terpadu
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- MODUL 1: ARMADA KENDARAAN ---
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');
=======
/*
|--------------------------------------------------------------------------
| Area yang wajib login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Semua role (admin, petugas, pelanggan): lihat katalog armada
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');

    // Admin & petugas: tambah dan ubah armada
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/armada/create', [ArmadaController::class, 'create'])->name('armada.create');
        Route::post('/armada', [ArmadaController::class, 'store'])->name('armada.store');
        Route::get('/armada/{armada}/edit', [ArmadaController::class, 'edit'])->name('armada.edit');
        Route::put('/armada/{armada}', [ArmadaController::class, 'update'])->name('armada.update');
    });
<<<<<<< HEAD
    Route::delete('/armada/{armada}', [ArmadaController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('armada.destroy');

    // --- MODUL 2: PAKET RENTAL ---
    Route::get('/paket-rental', [PaketRentalController::class, 'index'])->name('paket.index');
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/paket-rental/create', [PaketRentalController::class, 'create'])->name('paket.create');
        Route::post('/paket-rental', [PaketRentalController::class, 'store'])->name('paket.store');
        Route::get('/paket-rental/{paket}/edit', [PaketRentalController::class, 'edit'])->name('paket.edit');
        Route::put('/paket-rental/{paket}', [PaketRentalController::class, 'update'])->name('paket.update');
    });
    Route::delete('/paket-rental/{paket}', [PaketRentalController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('paket.destroy');

    // --- MODUL 3: DRIVER / PENGEMUDI ---
    Route::get('/sopir', [SopirController::class, 'index'])->name('sopir.index');
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/sopir/create', [SopirController::class, 'create'])->name('sopir.create');
        Route::post('/sopir', [SopirController::class, 'store'])->name('sopir.store');
        Route::get('/sopir/{sopir}/edit', [SopirController::class, 'edit'])->name('sopir.edit');
        Route::put('/sopir/{sopir}', [SopirController::class, 'update'])->name('sopir.update');
    });
    Route::delete('/sopir/{sopir}', [SopirController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('sopir.destroy');

    // --- MODUL 4: BENGKEL MAINTENANCE + BOOKING SERVIS (web-bengkel) ---
    Route::get('/bengkel', [BengkelController::class, 'index'])->name('bengkel.index');
    Route::get('/bengkel-booking', [BengkelBookingController::class, 'index'])->name('bengkel.booking.index');
    Route::post('/bengkel-booking', [BengkelBookingController::class, 'store'])->name('bengkel.booking.store');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/bengkel/create', [BengkelController::class, 'create'])->name('bengkel.create');
        Route::post('/bengkel', [BengkelController::class, 'store'])->name('bengkel.store');
        Route::get('/bengkel/{bengkel}/edit', [BengkelController::class, 'edit'])->name('bengkel.edit');
        Route::put('/bengkel/{bengkel}', [BengkelController::class, 'update'])->name('bengkel.update');

        Route::get('/bengkel-booking/{bengkelBooking}/edit', [BengkelBookingController::class, 'edit'])->name('bengkel.booking.edit');
        Route::put('/bengkel-booking/{bengkelBooking}', [BengkelBookingController::class, 'update'])->name('bengkel.booking.update');
    });
    Route::delete('/bengkel/{bengkel}', [BengkelController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('bengkel.destroy');
    Route::delete('/bengkel-booking/{bengkelBooking}', [BengkelBookingController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('bengkel.booking.destroy');

    // --- TRANSAKSI PEMESANAN SEWA (Integrasi Modul Booking) ---
    Route::get('/booking', [RentalBookingController::class, 'index'])->name('booking.index');
    Route::post('/booking', [RentalBookingController::class, 'store'])->name('booking.store');
    Route::put('/booking/{booking}/status', [RentalBookingController::class, 'updateStatus'])
        ->middleware('role:admin,petugas')
        ->name('booking.status');
    Route::delete('/booking/{booking}', [RentalBookingController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('booking.destroy');

    // --- MANAJEMEN PENGGUNA (Khusus Admin) ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
=======

    // Admin saja: hapus armada
    Route::delete('/armada/{armada}', [ArmadaController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('armada.destroy');
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
});
