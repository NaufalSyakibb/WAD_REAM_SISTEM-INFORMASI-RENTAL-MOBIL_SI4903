<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\BengkelBooking;
use Illuminate\Http\Request;

class BengkelBookingController extends Controller
{
    // READ: Menampilkan halaman Booking Servis Bengkel (integrasi dari web-bengkel)
    public function index(Request $request)
    {
        $query = BengkelBooking::query();

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($q) use ($cari) {
                $q->where('nama_pelanggan', 'like', '%' . $cari . '%')
                    ->orWhere('cabang', 'like', '%' . $cari . '%')
                    ->orWhere('layanan', 'like', '%' . $cari . '%')
                    ->orWhere('telepon', 'like', '%' . $cari . '%');
            });
        }

        if ($request->filled('cabang')) {
            $query->where('cabang', $request->cabang);
        }

        $bookings = $query->latest()->get();

        $totalMitra = Bengkel::count();
        $totalMitraAktif = Bengkel::where('status_mitra', 'Aktif')->count();
        $totalBookingBengkel = BengkelBooking::count();

        return view('bengkel.booking_index', compact('bookings', 'totalMitra', 'totalMitraAktif', 'totalBookingBengkel'));
    }

    // STORE: Menyimpan jadwal booking servis bengkel baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'telepon' => 'required|string|max:25',
            'cabang' => 'required|string|max:60',
            'layanan' => 'required|string|max:80',
            'tanggal' => 'required|date',
            'waktu' => 'required|string|max:20',
            'catatan' => 'nullable|string',
        ]);

        $data = $request->only([
            'nama_pelanggan', 'telepon', 'cabang',
            'layanan', 'tanggal', 'waktu', 'catatan',
        ]);

        BengkelBooking::create($data);

        return redirect()->route('bengkel.booking.index')
            ->with('sukses', 'Booking servis bengkel berhasil dikonfirmasi!');
    }

    // EDIT: Menampilkan form edit booking servis bengkel
    public function edit(BengkelBooking $bengkelBooking)
    {
        return view('bengkel.booking_edit', compact('bengkelBooking'));
    }

    // UPDATE: Memperbarui data booking servis bengkel
    public function update(Request $request, BengkelBooking $bengkelBooking)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'telepon' => 'required|string|max:25',
            'cabang' => 'required|string|max:60',
            'layanan' => 'required|string|max:80',
            'tanggal' => 'required|date',
            'waktu' => 'required|string|max:20',
            'catatan' => 'nullable|string',
        ]);

        $data = $request->only([
            'nama_pelanggan', 'telepon', 'cabang',
            'layanan', 'tanggal', 'waktu', 'catatan',
        ]);

        $bengkelBooking->update($data);

        return redirect()->route('bengkel.booking.index')
            ->with('sukses', 'Data booking servis bengkel berhasil diperbarui!');
    }

    // DESTROY: Menghapus data booking servis bengkel
    public function destroy(BengkelBooking $bengkelBooking)
    {
        $bengkelBooking->delete();

        return redirect()->route('bengkel.booking.index')
            ->with('sukses', 'Data booking servis bengkel berhasil dihapus!');
    }
}
