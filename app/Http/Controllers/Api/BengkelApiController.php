<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bengkel;
use Illuminate\Http\Request;

class BengkelApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Bengkel::query();

        if ($request->filled('status_mitra')) {
            $query->where('status_mitra', $request->status_mitra);
        }

        $data = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'module' => 'bengkel-maintenance',
            'count' => $data->count(),
            'data' => $data,
        ], 200);
    }

    public function show(Bengkel $bengkel)
    {
        return response()->json([
            'status' => 'success',
            'data' => $bengkel,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bengkel' => 'required|string|max:120',
            'lokasi' => 'required|string',
            'kontak' => 'required|string|max:30',
            'jenis_layanan' => 'required|string|max:120',
            'status_mitra' => 'nullable|in:Aktif,Nonaktif',
        ]);

        $data = $request->only(['nama_bengkel', 'lokasi', 'kontak', 'jenis_layanan']);
        $data['status_mitra'] = $request->status_mitra ? $request->status_mitra : 'Aktif';

        $bengkel = Bengkel::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Data bengkel mitra berhasil ditambahkan.',
            'data' => $bengkel,
        ], 201);
    }

    public function update(Request $request, Bengkel $bengkel)
    {
        $request->validate([
            'nama_bengkel' => 'sometimes|required|string|max:120',
            'lokasi' => 'sometimes|required|string',
            'kontak' => 'sometimes|required|string|max:30',
            'jenis_layanan' => 'sometimes|required|string|max:120',
            'status_mitra' => 'sometimes|required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_bengkel', 'lokasi', 'kontak', 'jenis_layanan', 'status_mitra',
        ]);

        $bengkel->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Data bengkel mitra berhasil diperbarui.',
            'data' => $bengkel,
        ], 200);
    }

    public function destroy(Bengkel $bengkel)
    {
        $bengkel->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data bengkel mitra berhasil dihapus.',
        ], 200);
    }
}
