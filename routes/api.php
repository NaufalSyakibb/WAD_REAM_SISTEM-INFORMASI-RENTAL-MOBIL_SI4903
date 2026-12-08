<?php

use App\Http\Controllers\Api\ArmadaApiController;
use App\Http\Controllers\Api\BengkelApiController;
use App\Http\Controllers\Api\BengkelBookingApiController;
use App\Http\Controllers\Api\PaketRentalApiController;
use App\Http\Controllers\Api\SopirApiController;
use App\Models\Armada;
use App\Models\Bengkel;
use App\Models\BengkelBooking;
use App\Models\PaketRental;
use App\Models\RentalBooking;
use App\Models\Sopir;
use Illuminate\Support\Facades\Route;

// Ringkasan telemetri seluruh 4 modul (JSON)
Route::get('/summary', function () {
    $totalArmada = Armada::count();
    $armadaDisewa = Armada::where('status', 'Disewa')->count();
    $utilisasi = 0;
    if ($totalArmada > 0) {
        $utilisasi = round(($armadaDisewa / $totalArmada) * 100);
    }

    return response()->json([
        'status' => 'success',
        'system' => 'Pinjamin — Sistem Informasi Rental Mobil',
        'active_modules' => [
            'armada-kendaraan',
            'paket-rental',
            'driver-pengemudi',
            'bengkel-maintenance',
        ],
        'metrics' => [
            'armada_total' => $totalArmada,
            'armada_tersedia' => $totalArmada - $armadaDisewa,
            'armada_disewa' => $armadaDisewa,
            'utilisasi_persen' => $utilisasi,
            'paket_total' => PaketRental::count(),
            'sopir_total' => Sopir::count(),
            'sopir_aktif' => Sopir::where('status_sopir', 'Aktif')->count(),
            'bengkel_total' => Bengkel::count(),
            'bengkel_booking_total' => BengkelBooking::count(),
            'booking_total' => RentalBooking::count(),
            'booking_pending' => RentalBooking::where('status', 'pending')->count(),
        ],
    ], 200);
});

// Endpoint RESTful API untuk seluruh 4 modul utama (prefix nama 'api.' agar tidak bentrok dengan web)
Route::name('api.')->group(function () {
    Route::apiResource('armada', ArmadaApiController::class);
    Route::apiResource('paket-rental', PaketRentalApiController::class)->parameters([
        'paket-rental' => 'paket',
    ]);
    Route::apiResource('sopir', SopirApiController::class);
    Route::apiResource('bengkel', BengkelApiController::class);
    Route::apiResource('bengkel-booking', BengkelBookingApiController::class)->parameters([
        'bengkel-booking' => 'bengkelBooking',
    ]);
});
