<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sopir;
use Illuminate\Http\Request;

class SopirApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Sopir::query();

        if ($request->filled('status_sopir')) {
            $query->where('status_sopir', $request->status_sopir);
        }

        if ($request->filled('status_tugas')) {
            $query->where('status_tugas', $request->status_tugas);
        }

        $data = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'module' => 'driver-pengemudi',
            'count' => $data->count(),
            'data' => $data,
        ], 200);
    }

    public function show(Sopir $sopir)
    {
        return response()->json([
            'status' => 'success',
            'data' => $sopir,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'status_sopir' => 'nullable|in:Aktif,Nonaktif',
            'status_tugas' => 'nullable|in:Tersedia,Mengemudi',
            'bisa_ambil_order' => 'nullable|in:Ya,Tidak',
        ]);

        $data = [
            'nama' => $request->nama,
            'nomor_sim' => $request->nomor_sim,
            'kontak' => $request->kontak,
            'status_sopir' => $request->status_sopir ? $request->status_sopir : 'Aktif',
            'status_tugas' => $request->status_tugas ? $request->status_tugas : 'Tersedia',
            'bisa_ambil_order' => $request->bisa_ambil_order ? $request->bisa_ambil_order : 'Ya',
        ];

        $sopir = Sopir::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Data driver berhasil ditambahkan.',
            'data' => $sopir,
        ], 201);
    }

    public function update(Request $request, Sopir $sopir)
    {
        $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'nomor_sim' => 'sometimes|required|string|max:255',
            'kontak' => 'sometimes|required|string|max:255',
            'status_sopir' => 'sometimes|required|in:Aktif,Nonaktif',
            'status_tugas' => 'sometimes|required|in:Tersedia,Mengemudi',
            'bisa_ambil_order' => 'sometimes|required|in:Ya,Tidak',
        ]);

        $data = $request->only([
            'nama', 'nomor_sim', 'kontak',
            'status_sopir', 'status_tugas', 'bisa_ambil_order',
        ]);

        $sopir->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Data driver berhasil diperbarui.',
            'data' => $sopir,
        ], 200);
    }

    public function destroy(Sopir $sopir)
    {
        $sopir->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data driver berhasil dihapus.',
        ], 200);
    }
}
