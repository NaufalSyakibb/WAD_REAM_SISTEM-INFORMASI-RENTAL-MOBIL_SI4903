<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Bengkel;
use App\Models\PaketRental;
use App\Models\RentalBooking;
use App\Models\Sopir;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Menentukan ucapan salam berdasarkan jam saat ini (sesuai Modul 3)
        $jam = (int) date('H');
        if ($jam >= 5 && $jam < 12) {
            $salam = 'Selamat Pagi';
        } elseif ($jam >= 12 && $jam < 15) {
            $salam = 'Selamat Siang';
        } elseif ($jam >= 15 && $jam < 18) {
            $salam = 'Selamat Sore';
        } else {
            $salam = 'Selamat Malam';
        }
        $waktuAkses = date('H:i:s');

        // Mengambil data dari 4 modul utama + pemesanan sewa
        $armadas = Armada::latest()->get();
        $sopirs = Sopir::latest()->get();
        $pakets = PaketRental::latest()->get();
        $bengkels = Bengkel::latest()->get();
        $bookings = RentalBooking::with(['user', 'armada', 'paket'])->latest()->get();

        // Hitung ringkasan statistik Armada
        $totalArmada = $armadas->count();
        $armadaTersedia = $armadas->where('status', 'Tersedia')->count();
        $armadaDisewa = $armadas->where('status', 'Disewa')->count();
        $utilisasiPersen = 0;
        if ($totalArmada > 0) {
            $utilisasiPersen = round(($armadaDisewa / $totalArmada) * 100);
        }
        $estimasiPendapatanHarian = $armadas->where('status', 'Disewa')->sum('harga');

        // Hitung ringkasan statistik Driver
        $totalSopir = $sopirs->count();
        $sopirAktif = $sopirs->where('status_sopir', 'Aktif')->count();
        $sopirMengemudi = $sopirs->where('status_sopir', 'Aktif')->where('status_tugas', 'Mengemudi')->count();
        $sopirSiaga = $sopirs->where('status_sopir', 'Aktif')->where('status_tugas', 'Tersedia')->count();
        $sopirNonaktif = $sopirs->where('status_sopir', 'Nonaktif')->count();

        // Hitung ringkasan Paket Rental, Bengkel, dan Booking
        $totalPaket = $pakets->count();
        $paketAktif = $pakets->where('status', 'Aktif')->count();
        $totalBengkel = $bengkels->count();
        $bengkelAktif = $bengkels->where('status_mitra', 'Aktif')->count();
        $totalBooking = $bookings->count();
        $bookingPending = $bookings->where('status', 'pending')->count();

        // Komposisi armada berdasarkan tipe dan merk
        $armadaByTipe = Armada::select('tipe', DB::raw('COUNT(*) as total'))
            ->groupBy('tipe')
            ->get();

        $armadaByMerk = Armada::select('merk', DB::raw('COUNT(*) as total'))
            ->groupBy('merk')
            ->get();

        // Antrean status prioritas operasional (headline singkat + detail saat hover)
        $alerts = [];

        foreach ($bookings->where('status', 'pending')->take(2) as $bk) {
            $namaUnit = $bk->armada ? $bk->armada->unit : 'Unit';
            $namaUser = $bk->user ? $bk->user->name : 'Pelanggan';
            $fotoUser = $bk->user ? $bk->user->fotoUrl() : asset('image/avatars/avatar-1.jpg');
            $alerts[] = [
                'level' => 'info',
                'tag' => 'Booking Pending',
                'title' => $namaUnit,
                'foto' => $fotoUser,
                'detail' => 'Pemesan: ' . $namaUser . ' • Periode ' . $bk->tanggal_mulai . ' s/d ' . $bk->tanggal_selesai . ' • Total Rp ' . number_format($bk->total_harga, 0, ',', '.'),
                'url' => route('booking.index'),
            ];
        }

        foreach ($sopirs->where('status_sopir', 'Nonaktif')->take(2) as $driver) {
            $alerts[] = [
                'level' => 'warning',
                'tag' => 'Driver Nonaktif',
                'title' => $driver->nama,
                'foto' => $driver->fotoUrl(),
                'detail' => 'SIM ' . $driver->nomor_sim . ' • Kontak ' . $driver->kontak . ' • Sementara tidak menerima order.',
                'url' => route('sopir.index', ['q' => $driver->nama]),
            ];
        }

        $recentArmada = $armadas->take(4);
        $recentBookings = $bookings->take(4);

        return view('dashboard.index', compact(
            'salam',
            'waktuAkses',
            'totalArmada',
            'armadaTersedia',
            'armadaDisewa',
            'utilisasiPersen',
            'estimasiPendapatanHarian',
            'totalSopir',
            'sopirAktif',
            'sopirMengemudi',
            'sopirSiaga',
            'sopirNonaktif',
            'totalPaket',
            'paketAktif',
            'totalBengkel',
            'bengkelAktif',
            'totalBooking',
            'bookingPending',
            'armadaByTipe',
            'armadaByMerk',
            'alerts',
            'recentArmada',
            'recentBookings'
        ));
    }
}
