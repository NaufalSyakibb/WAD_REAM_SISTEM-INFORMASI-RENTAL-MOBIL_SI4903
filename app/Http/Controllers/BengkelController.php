<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\BengkelBooking;
use Illuminate\Http\Request;

class BengkelController extends Controller
{
    // READ: Menampilkan daftar jaringan bengkel mitra perawatan
    public function index(Request $request)
    {
        $query = Bengkel::query();

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($q) use ($cari) {
                $q->where('nama_bengkel', 'like', '%' . $cari . '%')
                    ->orWhere('lokasi', 'like', '%' . $cari . '%')
                    ->orWhere('jenis_layanan', 'like', '%' . $cari . '%')
                    ->orWhere('kontak', 'like', '%' . $cari . '%');
            });
        }

        if ($request->filled('status_mitra')) {
            $query->where('status_mitra', $request->status_mitra);
        }

        $bengkels = $query->orderBy('id', 'asc')->get();

        $stats = [
            'total' => Bengkel::count(),
            'aktif' => Bengkel::where('status_mitra', 'Aktif')->count(),
            'nonaktif' => Bengkel::where('status_mitra', 'Nonaktif')->count(),
            'booking_total' => BengkelBooking::count(),
        ];

        return view('bengkel.index', compact('bengkels', 'stats'));
    }

    // CREATE: Menampilkan form tambah bengkel mitra
    public function create()
    {
        return view('bengkel.create');
    }

    // STORE: Menyimpan data bengkel baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_bengkel' => 'required|string|max:120',
            'lokasi' => 'required|string',
            'kontak' => 'required|string|max:30',
            'jenis_layanan' => 'required|string|max:120',
            'status_mitra' => 'required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_bengkel', 'lokasi', 'kontak', 'jenis_layanan', 'status_mitra',
        ]);

        Bengkel::create($data);

        return redirect()->route('bengkel.index')
            ->with('sukses', 'Bengkel mitra "' . $data['nama_bengkel'] . '" berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form edit bengkel
    public function edit(Bengkel $bengkel)
    {
        return view('bengkel.edit', compact('bengkel'));
    }

    // UPDATE: Memperbarui data bengkel mitra
    public function update(Request $request, Bengkel $bengkel)
    {
        $request->validate([
            'nama_bengkel' => 'required|string|max:120',
            'lokasi' => 'required|string',
            'kontak' => 'required|string|max:30',
            'jenis_layanan' => 'required|string|max:120',
            'status_mitra' => 'required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_bengkel', 'lokasi', 'kontak', 'jenis_layanan', 'status_mitra',
        ]);

        $bengkel->update($data);

        return redirect()->route('bengkel.index')
            ->with('sukses', 'Data bengkel "' . $bengkel->nama_bengkel . '" berhasil diperbarui.');
    }

    // DESTROY: Menghapus bengkel mitra
    public function destroy(Bengkel $bengkel)
    {
        $nama = $bengkel->nama_bengkel;
        $bengkel->delete();

        return redirect()->route('bengkel.index')
            ->with('sukses', 'Bengkel mitra "' . $nama . '" berhasil dihapus.');
    }
}
