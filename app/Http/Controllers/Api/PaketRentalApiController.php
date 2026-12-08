<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaketRental;
use Illuminate\Http\Request;

class PaketRentalApiController extends Controller
{
    public function index(Request $request)
    {
        $query = PaketRental::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'module' => 'paket-rental',
            'count' => $data->count(),
            'data' => $data,
        ], 200);
    }

    public function show(PaketRental $paket)
    {
        return response()->json([
            'status' => 'success',
            'data' => $paket,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:100',
            'kategori' => 'required|in:Lepas Kunci,All-in,Luar Kota',
            'durasi_jam' => 'required|integer|min:1|max:720',
            'biaya_tambahan' => 'required|integer|min:0',
            'ketentuan' => 'required|string',
            'status' => 'nullable|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_paket', 'kategori', 'durasi_jam', 'biaya_tambahan', 'ketentuan',
        ]);
        $data['status'] = $request->status ? $request->status : 'Aktif';

        $paket = PaketRental::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Paket rental berhasil ditambahkan.',
            'data' => $paket,
        ], 201);
    }

    public function update(Request $request, PaketRental $paket)
    {
        $request->validate([
            'nama_paket' => 'sometimes|required|string|max:100',
            'kategori' => 'sometimes|required|in:Lepas Kunci,All-in,Luar Kota',
            'durasi_jam' => 'sometimes|required|integer|min:1|max:720',
            'biaya_tambahan' => 'sometimes|required|integer|min:0',
            'ketentuan' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only([
            'nama_paket', 'kategori', 'durasi_jam', 'biaya_tambahan', 'ketentuan', 'status',
        ]);

        $paket->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Paket rental berhasil diperbarui.',
            'data' => $paket,
        ], 200);
    }

    public function destroy(PaketRental $paket)
    {
        $paket->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Paket rental berhasil dihapus.',
        ], 200);
    }
}
