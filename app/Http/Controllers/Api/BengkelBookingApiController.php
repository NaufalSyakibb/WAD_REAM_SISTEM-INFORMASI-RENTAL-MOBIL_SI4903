<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BengkelBooking;
use Illuminate\Http\Request;

class BengkelBookingApiController extends Controller
{
    public function index(Request $request)
    {
        $query = BengkelBooking::query();

        if ($request->filled('cabang')) {
            $query->where('cabang', $request->cabang);
        }

        if ($request->filled('layanan')) {
            $query->where('layanan', $request->layanan);
        }

        $data = $query->latest()->get();

        return response()->json([
            'status' => 'success',
            'module' => 'booking-bengkel',
            'count' => $data->count(),
            'data' => $data,
        ], 200);
    }

    public function show(BengkelBooking $bengkelBooking)
    {
        return response()->json([
            'status' => 'success',
            'data' => $bengkelBooking,
        ], 200);
    }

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

        $booking = BengkelBooking::create($request->only([
            'nama_pelanggan', 'telepon', 'cabang',
            'layanan', 'tanggal', 'waktu', 'catatan',
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Booking servis bengkel berhasil ditambahkan.',
            'data' => $booking,
        ], 201);
    }

    public function update(Request $request, BengkelBooking $bengkelBooking)
    {
        $request->validate([
            'nama_pelanggan' => 'sometimes|required|string|max:255',
            'telepon' => 'sometimes|required|string|max:25',
            'cabang' => 'sometimes|required|string|max:60',
            'layanan' => 'sometimes|required|string|max:80',
            'tanggal' => 'sometimes|required|date',
            'waktu' => 'sometimes|required|string|max:20',
            'catatan' => 'nullable|string',
        ]);

        $bengkelBooking->update($request->only([
            'nama_pelanggan', 'telepon', 'cabang',
            'layanan', 'tanggal', 'waktu', 'catatan',
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Booking servis bengkel berhasil diperbarui.',
            'data' => $bengkelBooking,
        ], 200);
    }

    public function destroy(BengkelBooking $bengkelBooking)
    {
        $bengkelBooking->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Booking servis bengkel berhasil dihapus.',
        ], 200);
    }
}
