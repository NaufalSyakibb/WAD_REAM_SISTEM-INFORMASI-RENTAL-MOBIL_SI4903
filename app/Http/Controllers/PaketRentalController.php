<?php

namespace App\Http\Controllers;

use App\Models\PaketRental;
use Illuminate\Http\Request;

class PaketRentalController extends Controller
{
    // READ: Menampilkan daftar paket rental (Lepas Kunci, All-in, Luar Kota)
    public function index(Request $request)
    {
        $query = PaketRental::query();

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($q) use ($cari) {
                $q->where('nama_paket', 'like', '%' . $cari . '%')
                    ->orWhere('kategori', 'like', '%' . $cari . '%')
                    ->orWhere('ketentuan', 'like', '%' . $cari . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pakets = $query->orderBy('id', 'asc')->get();

        $stats = [
            'total' => PaketRental::count(),
            'aktif' => PaketRental::where('status', 'Aktif')->count(),
            'lepas_kunci' => PaketRental::where('kategori', 'Lepas Kunci')->count(),
            'all_in' => PaketRental::where('kategori', 'All-in')->count(),
            'luar_kota' => PaketRental::where('kategori', 'Luar Kota')->count(),
        ];

        return view('paket.index', compact('pakets', 'stats'));
    }

    // CREATE: Menampilkan form tambah paket rental
    public function create()
    {
        return view('paket.create');
    }

    // STORE: Menyimpan paket rental baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:100',
            'kategori' => 'required|in:Lepas Kunci,All-in,Luar Kota',
            'durasi_jam' => 'required|integer|min:1|max:720',
            'biaya_tambahan' => 'required|integer|min:0',
            'ketentuan' => 'required|string',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_paket', 'kategori', 'durasi_jam',
            'biaya_tambahan', 'ketentuan', 'status',
        ]);

        PaketRental::create($data);

        return redirect()->route('paket.index')
            ->with('sukses', 'Paket rental "' . $data['nama_paket'] . '" berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form edit paket rental
    public function edit(PaketRental $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    // UPDATE: Memperbarui data paket rental
    public function update(Request $request, PaketRental $paket)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:100',
            'kategori' => 'required|in:Lepas Kunci,All-in,Luar Kota',
            'durasi_jam' => 'required|integer|min:1|max:720',
            'biaya_tambahan' => 'required|integer|min:0',
            'ketentuan' => 'required|string',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_paket', 'kategori', 'durasi_jam',
            'biaya_tambahan', 'ketentuan', 'status',
        ]);

        $paket->update($data);

        return redirect()->route('paket.index')
            ->with('sukses', 'Paket rental "' . $paket->nama_paket . '" berhasil diperbarui.');
    }

    // DESTROY: Menghapus paket rental
    public function destroy(PaketRental $paket)
    {
        $nama = $paket->nama_paket;
        $paket->delete();

        return redirect()->route('paket.index')
            ->with('sukses', 'Paket rental "' . $nama . '" berhasil dihapus.');
    }
}
