<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Armada::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('transmisi')) {
            $query->where('transmisi', $request->transmisi);
        }

        $data = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'module' => 'armada-kendaraan',
            'count' => $data->count(),
            'data' => $data,
        ], 200);
    }

    public function show(Armada $armada)
    {
        return response()->json([
            'status' => 'success',
            'data' => $armada,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit' => 'required|string|max:100',
            'plat' => 'required|string|max:15|unique:armadas,plat',
            'merk' => 'required|string|max:30',
            'tipe' => 'required|string|max:20',
            'tahun' => 'required|integer|min:1995|max:2030',
            'transmisi' => 'required|in:Manual (MT),Otomatis (AT)',
            'harga' => 'required|integer|min:50000',
            'status' => 'nullable|in:Tersedia,Disewa',
            'catatan' => 'required|string',
        ]);

        $data = $request->only([
            'unit', 'plat', 'merk', 'tipe', 'tahun',
            'transmisi', 'harga', 'status', 'catatan',
        ]);
        $data['plat'] = strtoupper(trim($data['plat']));
        $data['status'] = $request->status ? $request->status : 'Tersedia';
        $data['gambar'] = $request->gambar ? $request->gambar : 'mobil2.png';

        $armada = Armada::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Data armada berhasil ditambahkan.',
            'data' => $armada,
        ], 201);
    }

    public function update(Request $request, Armada $armada)
    {
        $request->validate([
            'unit' => 'sometimes|required|string|max:100',
            'plat' => 'sometimes|required|string|max:15|unique:armadas,plat,' . $armada->id,
            'merk' => 'sometimes|required|string|max:30',
            'tipe' => 'sometimes|required|string|max:20',
            'tahun' => 'sometimes|required|integer|min:1995|max:2030',
            'transmisi' => 'sometimes|required|in:Manual (MT),Otomatis (AT)',
            'harga' => 'sometimes|required|integer|min:50000',
            'status' => 'sometimes|required|in:Tersedia,Disewa',
            'catatan' => 'sometimes|required|string',
        ]);

        $data = $request->only([
            'unit', 'plat', 'merk', 'tipe', 'tahun',
            'transmisi', 'harga', 'status', 'catatan',
        ]);

        if (isset($data['plat'])) {
            $data['plat'] = strtoupper(trim($data['plat']));
        }

        $armada->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Data armada berhasil diperbarui.',
            'data' => $armada,
        ], 200);
    }

    public function destroy(Armada $armada)
    {
        $armada->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data armada berhasil dihapus.',
        ], 200);
    }
}
