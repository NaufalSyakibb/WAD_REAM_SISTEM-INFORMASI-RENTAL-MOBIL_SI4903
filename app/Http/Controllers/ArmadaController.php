<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
<<<<<<< HEAD
    // Daftar foto bawaan seeder agar tidak terhapus jika masih dipakai unit lain
    private $fotoBawaan = ['mobil2.png', 'mobil3.png', 'mobil4.jpeg', 'mobil5.png'];

    // READ: Menampilkan daftar armada kendaraan dengan pencarian dan filter
    public function index(Request $request)
    {
        $query = Armada::query();

        if ($request->filled('q')) {
            $cari = $request->q;
            $query->where(function ($q) use ($cari) {
                $q->where('unit', 'like', '%' . $cari . '%')
                    ->orWhere('plat', 'like', '%' . $cari . '%')
                    ->orWhere('merk', 'like', '%' . $cari . '%')
                    ->orWhere('tipe', 'like', '%' . $cari . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('transmisi')) {
            $query->where('transmisi', $request->transmisi);
        }

        $armada = $query->orderBy('id', 'asc')->get();

        $stats = [
            'total' => Armada::count(),
            'tersedia' => Armada::where('status', 'Tersedia')->count(),
            'disewa' => Armada::where('status', 'Disewa')->count(),
        ];

        $viewMode = 'table';
        if ($request->query('view') == 'grid') {
            $viewMode = 'grid';
        }

        return view('armada.index', compact('armada', 'stats', 'viewMode'));
    }

    // CREATE: Menampilkan form tambah armada
    public function create()
    {
        return view('armada.create');
    }

    // STORE: Menyimpan data armada baru ke database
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
            'status' => 'required|in:Tersedia,Disewa',
            'catatan' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = $request->only([
            'unit', 'plat', 'merk', 'tipe', 'tahun',
            'transmisi', 'harga', 'status', 'catatan',
        ]);
        $data['plat'] = strtoupper(trim($data['plat']));

        // Upload foto mobil ke folder public/image
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = uniqid('mobil_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image'), $namaFile);
            $data['gambar'] = $namaFile;
        }

        Armada::create($data);

        return redirect()->route('armada.index')
            ->with('sukses', 'Unit armada "' . $data['unit'] . '" berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form ubah data armada
    public function edit(Armada $armada)
    {
        return view('armada.edit', compact('armada'));
    }

    // UPDATE: Memperbarui data armada di database
    public function update(Request $request, Armada $armada)
    {
        $request->validate([
            'unit' => 'required|string|max:100',
            'plat' => 'required|string|max:15|unique:armadas,plat,' . $armada->id,
            'merk' => 'required|string|max:30',
            'tipe' => 'required|string|max:20',
            'tahun' => 'required|integer|min:1995|max:2030',
            'transmisi' => 'required|in:Manual (MT),Otomatis (AT)',
            'harga' => 'required|integer|min:50000',
            'status' => 'required|in:Tersedia,Disewa',
            'catatan' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = $request->only([
            'unit', 'plat', 'merk', 'tipe', 'tahun',
            'transmisi', 'harga', 'status', 'catatan',
        ]);
        $data['plat'] = strtoupper(trim($data['plat']));

        // Jika pengguna mengunggah gambar baru, simpan dan hapus gambar lama (jika bukan bawaan)
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = uniqid('mobil_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image'), $namaFile);

            $gambarLama = $armada->gambar;
            if (!in_array($gambarLama, $this->fotoBawaan) && file_exists(public_path('image/' . $gambarLama))) {
                unlink(public_path('image/' . $gambarLama));
            }

            $data['gambar'] = $namaFile;
        }

        $armada->update($data);

        return redirect()->route('armada.index')
            ->with('sukses', 'Data armada "' . $armada->unit . '" berhasil diperbarui.');
    }

    // DESTROY: Menghapus data armada dari database
    public function destroy(Armada $armada)
    {
        $namaUnit = $armada->unit;
        $gambarLama = $armada->gambar;

        if (!in_array($gambarLama, $this->fotoBawaan) && file_exists(public_path('image/' . $gambarLama))) {
            unlink(public_path('image/' . $gambarLama));
        }

        $armada->delete();

        return redirect()->route('armada.index')
            ->with('sukses', 'Unit armada "' . $namaUnit . '" berhasil dihapus.');
    }
}
=======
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
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
