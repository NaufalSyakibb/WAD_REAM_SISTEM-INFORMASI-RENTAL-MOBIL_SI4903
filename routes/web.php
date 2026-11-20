<?php

use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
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
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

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
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/armada/create', [ArmadaController::class, 'create'])->name('armada.create');
        Route::post('/armada', [ArmadaController::class, 'store'])->name('armada.store');
        Route::get('/armada/{armada}/edit', [ArmadaController::class, 'edit'])->name('armada.edit');
        Route::put('/armada/{armada}', [ArmadaController::class, 'update'])->name('armada.update');
    });

    // Admin saja: hapus armada
    Route::delete('/armada/{armada}', [ArmadaController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('armada.destroy');
});
