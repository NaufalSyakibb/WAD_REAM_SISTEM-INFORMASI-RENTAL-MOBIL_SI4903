<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use Illuminate\Http\Request;

class SopirController extends Controller
{
    // READ: Menampilkan daftar driver (tampilan Board Status & Daftar Tabel)
    public function index(Request $request)
    {
        $query = Sopir::query();

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('nomor_sim', 'like', '%' . $cari . '%')
                    ->orWhere('kontak', 'like', '%' . $cari . '%');
            });
        }

        if ($request->filled('status_sopir')) {
            $query->where('status_sopir', $request->status_sopir);
        }

        if ($request->filled('status_tugas')) {
            $query->where('status_tugas', $request->status_tugas);
        }

        $sopir = $query->orderBy('id', 'asc')->get();

        // Pengelompokan sederhana untuk 3 kolom Board Status
        $boardMengemudi = [];
        $boardTersedia = [];
        $boardNonaktif = [];

        foreach ($sopir as $s) {
            if ($s->status_sopir == 'Nonaktif') {
                $boardNonaktif[] = $s;
            } elseif ($s->status_tugas == 'Mengemudi') {
                $boardMengemudi[] = $s;
            } else {
                $boardTersedia[] = $s;
            }
        }

        $stats = [
            'total' => Sopir::count(),
            'aktif' => Sopir::where('status_sopir', 'Aktif')->count(),
            'mengemudi' => Sopir::where('status_sopir', 'Aktif')->where('status_tugas', 'Mengemudi')->count(),
            'siaga' => Sopir::where('status_sopir', 'Aktif')->where('status_tugas', 'Tersedia')->count(),
            'nonaktif' => Sopir::where('status_sopir', 'Nonaktif')->count(),
        ];

        $viewMode = 'board';
        if ($request->query('view') == 'list') {
            $viewMode = 'list';
        }

        return view('sopir.index', compact(
            'sopir',
            'boardMengemudi',
            'boardTersedia',
            'boardNonaktif',
            'stats',
            'viewMode'
        ));
    }

    // CREATE: Menampilkan form tambah driver
    public function create()
    {
        return view('sopir.create');
    }

    // STORE: Menyimpan data driver baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'status_sopir' => 'required|in:Aktif,Nonaktif',
            'status_tugas' => 'required|in:Tersedia,Mengemudi',
            'bisa_ambil_order' => 'required|in:Ya,Tidak',
        ]);

        $data = $request->only([
            'nama', 'nomor_sim', 'kontak',
            'status_sopir', 'status_tugas', 'bisa_ambil_order',
        ]);

        Sopir::create($data);

        return redirect()->route('sopir.index')
            ->with('sukses', 'Data driver "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form edit driver
    public function edit(Sopir $sopir)
    {
        return view('sopir.edit', compact('sopir'));
    }

    // UPDATE: Memperbarui data driver
    public function update(Request $request, Sopir $sopir)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'status_sopir' => 'required|in:Aktif,Nonaktif',
            'status_tugas' => 'required|in:Tersedia,Mengemudi',
            'bisa_ambil_order' => 'required|in:Ya,Tidak',
        ]);

        $data = $request->only([
            'nama', 'nomor_sim', 'kontak',
            'status_sopir', 'status_tugas', 'bisa_ambil_order',
        ]);

        $sopir->update($data);

        return redirect()->route('sopir.index')
            ->with('sukses', 'Profil driver "' . $sopir->nama . '" berhasil diperbarui.');
    }

    // DESTROY: Menghapus data driver
    public function destroy(Sopir $sopir)
    {
        $nama = $sopir->nama;
        $sopir->delete();

        return redirect()->route('sopir.index')
            ->with('sukses', 'Data driver "' . $nama . '" berhasil dihapus.');
    }
}
