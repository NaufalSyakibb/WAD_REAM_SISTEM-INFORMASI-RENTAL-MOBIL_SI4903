<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\PaketRental;
use App\Models\RentalBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalBookingController extends Controller
{
    // READ: Menampilkan daftar pemesanan sewa (integrasi dari modul Wafii)
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = RentalBooking::with(['user', 'armada', 'paket'])->latest();

        // Jika login sebagai pelanggan, hanya tampilkan riwayat pesanan miliknya sendiri
        if (!$user->bisaKelola()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();
        $armadaTersedia = Armada::where('status', 'Tersedia')->orderBy('unit', 'asc')->get();
        $paketAktif = PaketRental::where('status', 'Aktif')->orderBy('nama_paket', 'asc')->get();

        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
        ];

        return view('booking.index', compact('bookings', 'armadaTersedia', 'paketAktif', 'stats'));
    }

    // STORE: Membuat pemesanan sewa baru dengan pengecekan bentrok tanggal
    public function store(Request $request)
    {
        $request->validate([
            'armada_id' => 'required|exists:armadas,id',
            'paket_rental_id' => 'nullable|exists:paket_rentals,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'catatan' => 'nullable|string|max:500',
        ]);

        $armada = Armada::findOrFail($request->armada_id);

        if ($armada->status != 'Tersedia') {
            return back()
                ->withErrors(['armada_id' => 'Unit armada ini sedang tidak tersedia untuk dipesan.'])
                ->withInput();
        }

        // Cek apakah ada pemesanan aktif lain yang tanggalnya bentrok untuk unit ini
        $bentrok = RentalBooking::where('armada_id', $armada->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('tanggal_mulai', '<', $request->tanggal_selesai)
            ->where('tanggal_selesai', '>', $request->tanggal_mulai)
            ->exists();

        if ($bentrok) {
            return back()
                ->withErrors(['tanggal_mulai' => 'Mobil sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal lain.'])
                ->withInput();
        }

        // Hitung jumlah hari sewa dengan fungsi strtotime() dasar PHP
        $selisihDetik = strtotime($request->tanggal_selesai) - strtotime($request->tanggal_mulai);
        $jumlahHari = (int) round($selisihDetik / 86400);
        if ($jumlahHari < 1) {
            $jumlahHari = 1;
        }

        $biayaPaket = 0;
        if ($request->filled('paket_rental_id')) {
            $paket = PaketRental::find($request->paket_rental_id);
            if ($paket) {
                $biayaPaket = $paket->biaya_tambahan;
            }
        }

        $totalHarga = ($armada->harga * $jumlahHari) + $biayaPaket;

        RentalBooking::create([
            'user_id' => Auth::id(),
            'armada_id' => $armada->id,
            'paket_rental_id' => $request->paket_rental_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'harga_per_hari' => $armada->harga,
            'biaya_paket' => $biayaPaket,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('booking.index')
            ->with('sukses', 'Permintaan sewa untuk ' . $armada->unit . ' berhasil dikirim (' . $jumlahHari . ' hari).');
    }

    // UPDATE STATUS: Admin / Petugas menyetujui, menolak, atau membatalkan pemesanan
    public function updateStatus(Request $request, RentalBooking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,cancelled',
        ]);

        // Jika akan disetujui/pending, pastikan tidak bentrok dengan pesanan lain
        if ($request->status == 'pending' || $request->status == 'approved') {
            $bentrok = RentalBooking::where('armada_id', $booking->armada_id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', ['pending', 'approved'])
                ->where('tanggal_mulai', '<', $booking->tanggal_selesai)
                ->where('tanggal_selesai', '>', $booking->tanggal_mulai)
                ->exists();

            if ($bentrok) {
                return back()->withErrors([
                    'status' => 'Ada pemesanan lain yang tanggalnya bentrok. Tolak atau batalkan pesanan tersebut terlebih dahulu.',
                ]);
            }
        }

        $booking->status = $request->status;
        $booking->save();

        return redirect()->route('booking.index')
            ->with('sukses', 'Status pemesanan #' . $booking->id . ' berhasil diperbarui menjadi ' . strtoupper($booking->status) . '.');
    }

    // DESTROY: Admin menghapus data riwayat pemesanan
    public function destroy(RentalBooking $booking)
    {
        $id = $booking->id;
        $booking->delete();

        return redirect()->route('booking.index')
            ->with('sukses', 'Data pemesanan #' . $id . ' berhasil dihapus.');
    }
}
