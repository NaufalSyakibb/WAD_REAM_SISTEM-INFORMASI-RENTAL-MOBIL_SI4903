<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    public function index()
    {
        $armada = Armada::orderBy('id', 'asc')->get();
        return view('armada.index', compact('armada'));
    }

    public function create()
    {
        return view('armada.form');
    }

    public function store(Request $request)
    {
        // Validasi input dan cek nomor plat unik
        $data = $request->validate([
            'unit' => 'required',
            'plat' => 'required|unique:armadas',
            'merk' => 'required',
            'tipe' => 'required',
            'tahun' => 'required',
            'transmisi' => 'required',
            'harga' => 'required',
            'status' => 'required',
            'catatan' => 'required',
            'gambar' => 'required|image'
        ]);

        // Upload gambar ke folder public/image/
        $file = $request->file('gambar');
        $nama_file = uniqid('mobil_') . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('image'), $nama_file);
        $data['gambar'] = $nama_file;

        Armada::create($data);
        return redirect()->route('armada.index')->with('sukses', 'Data armada berhasil ditambahkan.');
    }

    public function edit(Armada $armada)
    {
        return view('armada.form', compact('armada'));
    }

    public function update(Request $request, Armada $armada)
    {
        // Validasi input (plat dikecualikan dari cek unik untuk ID ini sendiri)
        $data = $request->validate([
            'unit' => 'required',
            'plat' => 'required|unique:armadas,plat,' . $armada->id,
            'merk' => 'required',
            'tipe' => 'required',
            'tahun' => 'required',
            'transmisi' => 'required',
            'harga' => 'required',
            'status' => 'required',
            'catatan' => 'required',
            'gambar' => 'nullable|image'
        ]);

        // Jika ada upload gambar baru, gambar lama dihapus
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_file = uniqid('mobil_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image'), $nama_file);
            $data['gambar'] = $nama_file;

            if (file_exists(public_path('image/' . $armada->gambar))) {
                unlink(public_path('image/' . $armada->gambar));
            }
        } else {
            unset($data['gambar']);
        }

        $armada->update($data);
        return redirect()->route('armada.index')->with('sukses', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Armada $armada)
    {
        // Hapus gambar dari folder sebelum data dihapus dari database
        if (file_exists(public_path('image/' . $armada->gambar))) {
            unlink(public_path('image/' . $armada->gambar));
        }
        $armada->delete();
        return redirect()->route('armada.index')->with('sukses', 'Data armada berhasil dihapus.');
    }
}