<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Armada - Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .nav-back { display: inline-block; margin-bottom: 20px; color: #28a745; text-decoration: none; font-weight: bold; }
        .nav-back:hover { text-decoration: underline; }
        .badge-tersedia { background-color: #d4edda; color: #155724; padding: 6px 12px; border-radius: 4px; font-weight: bold; display: inline-block; }
        .badge-disewa   { background-color: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 4px; font-weight: bold; display: inline-block; }
        .img-mobil { max-width: 150px; height: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1100px;">
        @include('partials.navbar')

        @can('kelola-armada')
            <a href="{{ route('armada.create') }}" class="nav-back">⬅ Kembali ke Form Pendataan</a>
        @endcan

        <h2>Daftar Armada Kendaraan</h2>

        @if(session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="4%">No</th>
                        <th width="16%">Gambar</th>
                        <th width="16%">Nama Mobil</th>
                        <th width="11%">Plat</th>
                        <th width="9%">Tipe</th>
                        <th width="11%">Transmisi</th>
                        <th width="11%">Harga / Hari</th>
                        <th width="10%">Status</th>
                        @can('kelola-armada')
                            <th width="12%">Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                @if($armada->isEmpty())
                    <tr>
                        <td colspan="{{ auth()->user()->can('kelola-armada') ? 9 : 8 }}" style="text-align:center;">Belum ada data armada.</td>
                    </tr>
                @else
                    @foreach($armada as $i => $mobil)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><img src="{{ asset('image/' . $mobil->gambar) }}" class="img-mobil"></td>
                            <td>{{ $mobil->unit }}<br><small>{{ $mobil->merk }} • {{ $mobil->tahun }}</small></td>
                            <td>{{ $mobil->plat }}</td>
                            <td>{{ $mobil->tipe }}</td>
                            <td>{{ $mobil->transmisi }}</td>
                            <td>Rp {{ number_format($mobil->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-{{ strtolower($mobil->status) }}">{{ $mobil->status }}</span>
                            </td>
                            @can('kelola-armada')
                                <td>
                                    <div class="aksi">
                                        <a href="{{ route('armada.edit', $mobil->id) }}" class="btn-edit">Edit</a>
                                        @can('hapus-armada')
                                            <form action="{{ route('armada.destroy', $mobil->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>