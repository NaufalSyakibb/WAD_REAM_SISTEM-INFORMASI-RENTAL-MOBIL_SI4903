<<<<<<< HEAD
@extends('layouts.app')

@section('title', 'Armada Kendaraan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Armada Kendaraan</h1>
    </div>

    <div class="header-actions">
        @if (auth()->user()->bisaKelola())
            <a href="{{ route('armada.create') }}" class="btn btn-primary">+ Tambah Armada</a>
        @endif
    </div>
</div>

{{-- Tab Switcher & Filter --}}
<div class="view-tabs-bar">
    <div class="view-tabs">
        <a href="{{ route('armada.index', ['view' => 'table', 'q' => request('q'), 'status' => request('status'), 'transmisi' => request('transmisi')]) }}"
           class="view-tab {{ $viewMode == 'table' ? 'is-active' : '' }}">
            Tabel Master
            <span class="tab-count">{{ $stats['total'] }}</span>
        </a>
        <a href="{{ route('armada.index', ['view' => 'grid', 'q' => request('q'), 'status' => request('status'), 'transmisi' => request('transmisi')]) }}"
           class="view-tab {{ $viewMode == 'grid' ? 'is-active' : '' }}">
            Katalog Kartu
            <span class="tab-count">{{ $stats['tersedia'] }} Siap</span>
        </a>
    </div>

    <form method="GET" action="{{ route('armada.index') }}" class="filter-bar">
        <input type="hidden" name="view" value="{{ $viewMode }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Filter unit / plat / merk..." class="filter-input">

        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia ({{ $stats['tersedia'] }})</option>
            <option value="Disewa" {{ request('status') == 'Disewa' ? 'selected' : '' }}>Disewa ({{ $stats['disewa'] }})</option>
        </select>

        <select name="transmisi" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Transmisi</option>
            <option value="Otomatis (AT)" {{ request('transmisi') == 'Otomatis (AT)' ? 'selected' : '' }}>Otomatis (AT)</option>
            <option value="Manual (MT)" {{ request('transmisi') == 'Manual (MT)' ? 'selected' : '' }}>Manual (MT)</option>
        </select>

        <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
        @if (request('q') || request('status') || request('transmisi'))
            <a href="{{ route('armada.index', ['view' => $viewMode]) }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>
</div>

@if ($viewMode == 'table')
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:48px;">No</th>
                        <th style="width:108px;">Unit</th>
                        <th>Kendaraan &amp; Merk</th>
                        <th>Nomor Plat</th>
                        <th>Tipe</th>
                        <th>Transmisi</th>
                        <th>Harga / Hari</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($armada as $mobil)
                        <tr>
                            <td class="mono" style="color:var(--ink-muted);">{{ $loop->iteration }}</td>
                            <td>
                                <div class="vehicle-thumb">
                                    <img src="{{ $mobil->imageUrl() }}" alt="{{ $mobil->unit }}">
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:700;">{{ $mobil->unit }}</div>
                                <div style="font-size:12px;color:var(--ink-muted);margin-top:2px;">{{ $mobil->merk }} &bull; Tahun {{ $mobil->tahun }}</div>
                            </td>
                            <td><span class="plat-chip">{{ $mobil->plat }}</span></td>
                            <td><span class="spec-pill">{{ $mobil->tipe }}</span></td>
                            <td style="font-size:13px;color:var(--ink-secondary);">{{ $mobil->transmisi }}</td>
                            <td class="mono" style="font-weight:700;">Rp {{ number_format($mobil->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($mobil->status == 'Tersedia')
                                    <span class="badge badge-emerald"><span class="telemetry-dot dot-emerald"></span>Tersedia</span>
                                @else
                                    <span class="badge badge-cyan"><span class="telemetry-dot dot-cyan"></span>Disewa</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">
                                    <button type="button"
                                            class="btn btn-secondary btn-sm"
                                            data-unit="{{ $mobil->unit }}"
                                            data-plat="{{ $mobil->plat }}"
                                            data-merk="{{ $mobil->merk }}"
                                            data-tipe="{{ $mobil->tipe }}"
                                            data-tahun="{{ $mobil->tahun }}"
                                            data-transmisi="{{ $mobil->transmisi }}"
                                            data-harga="Rp {{ number_format($mobil->harga, 0, ',', '.') }}"
                                            data-status="{{ $mobil->status }}"
                                            data-catatan="{{ $mobil->catatan }}"
                                            data-image="{{ $mobil->imageUrl() }}"
                                            onclick="lihatDetailMobil(this)">
                                        Detail
                                    </button>

                                    @if (auth()->user()->bisaKelola())
                                        <a href="{{ route('armada.edit', $mobil) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    @endif

                                    @if (auth()->user()->isAdmin())
                                        <form action="{{ route('armada.destroy', $mobil) }}" method="POST" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus unit {{ $mobil->unit }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:40px;color:var(--ink-muted);">
                                Belum ada data armada yang cocok.
                            </td>
                        </tr>
                    @endforelse
=======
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
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
                </tbody>
            </table>
        </div>
    </div>
<<<<<<< HEAD
@else
    <div class="fleet-grid">
        @forelse ($armada as $mobil)
            <article class="fleet-card">
                <div class="fleet-card-media">
                    <img src="{{ $mobil->imageUrl() }}" alt="{{ $mobil->unit }}">
                    <span class="badge {{ $mobil->status == 'Tersedia' ? 'badge-emerald' : 'badge-cyan' }}" style="position:absolute;top:12px;right:12px;">
                        {{ $mobil->status }}
                    </span>
                    <span class="plat-chip" style="position:absolute;top:12px;left:12px;background:#FFFFFF;">
                        {{ $mobil->plat }}
                    </span>
                </div>
                <div class="fleet-card-body">
                    <div>
                        <div style="font-size:15.5px;font-weight:800;">{{ $mobil->unit }}</div>
                        <div style="font-size:12.5px;color:var(--ink-muted);">{{ $mobil->merk }} &bull; Tahun {{ $mobil->tahun }}</div>
                    </div>

                    <div class="fleet-specs">
                        <span class="spec-pill">{{ $mobil->tipe }}</span>
                        <span class="spec-pill">{{ $mobil->transmisi }}</span>
                    </div>

                    <p style="margin:0;font-size:12.5px;color:var(--ink-secondary);line-height:1.45;">
                        {{ \Illuminate\Support\Str::limit($mobil->catatan, 95) }}
                    </p>

                    <div style="margin-top:auto;padding-top:12px;border-top:1px solid var(--border-hairline);display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <div>
                            <div class="mono" style="font-size:15px;font-weight:800;">Rp {{ number_format($mobil->harga, 0, ',', '.') }}</div>
                            <div style="font-size:11px;color:var(--ink-muted);">per hari</div>
                        </div>
                        <div style="display:flex;gap:6px;">
                            @if (auth()->user()->bisaKelola())
                                <a href="{{ route('armada.edit', $mobil) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endif
                            @if (auth()->user()->isAdmin())
                                <form action="{{ route('armada.destroy', $mobil) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus unit {{ $mobil->unit }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="card card-pad" style="grid-column:1/-1;text-align:center;color:var(--ink-muted);">
                Belum ada unit armada yang ditemukan.
            </div>
        @endforelse
    </div>
@endif

{{-- Modal Detail Kendaraan --}}
<div class="modal-backdrop" id="vehicleDetailModal">
    <div class="modal-card">
        <div class="card-header">
            <div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <h3 class="card-title mono" id="vModalPlat" style="font-size:18px;"></h3>
                    <span id="vModalStatus" class="badge badge-emerald"></span>
                </div>
                <p class="card-desc" id="vModalUnit"></p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="tutupDetailMobil()">Tutup</button>
        </div>

        <div style="background:var(--bg-subtle);border:1px solid var(--border-hairline);border-radius:14px;padding:18px;display:flex;justify-content:center;margin-bottom:16px;">
            <img id="vModalImg" src="" alt="Preview kendaraan" style="max-height:190px;max-width:100%;object-fit:contain;">
        </div>

        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:14px;">
            <div style="padding:10px 12px;border-radius:10px;background:var(--bg-subtle);border:1px solid var(--border-hairline);">
                <div style="font-size:11px;color:var(--ink-muted);font-weight:600;">MERK &amp; TIPE</div>
                <div id="vModalMerkTipe" style="font-weight:700;margin-top:2px;"></div>
            </div>
            <div style="padding:10px 12px;border-radius:10px;background:var(--bg-subtle);border:1px solid var(--border-hairline);">
                <div style="font-size:11px;color:var(--ink-muted);font-weight:600;">TAHUN &amp; TRANSMISI</div>
                <div id="vModalTahunTrans" style="font-weight:700;margin-top:2px;"></div>
            </div>
            <div style="padding:10px 12px;border-radius:10px;background:var(--bg-subtle);border:1px solid var(--border-hairline);grid-column:span 2;">
                <div style="font-size:11px;color:var(--ink-muted);font-weight:600;">TARIF SEWA HARIAN</div>
                <div id="vModalHarga" class="mono" style="font-size:17px;font-weight:800;margin-top:2px;"></div>
            </div>
        </div>

        <div style="padding:12px 14px;border-radius:12px;background:var(--amber-50);border:1px solid var(--amber-border);">
            <div style="font-size:11.5px;font-weight:700;color:var(--amber-600);margin-bottom:3px;">Catatan &amp; Spesifikasi</div>
            <div id="vModalCatatan" style="font-size:13px;"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lihatDetailMobil(tombol) {
        document.getElementById('vModalPlat').textContent = tombol.dataset.plat;
        document.getElementById('vModalUnit').textContent = tombol.dataset.unit;
        document.getElementById('vModalImg').src = tombol.dataset.image;
        document.getElementById('vModalMerkTipe').textContent = tombol.dataset.merk + ' • ' + tombol.dataset.tipe;
        document.getElementById('vModalTahunTrans').textContent = tombol.dataset.tahun + ' • ' + tombol.dataset.transmisi;
        document.getElementById('vModalHarga').textContent = tombol.dataset.harga + ' / hari';
        document.getElementById('vModalCatatan').textContent = tombol.dataset.catatan;

        var badge = document.getElementById('vModalStatus');
        badge.textContent = tombol.dataset.status;
        if (tombol.dataset.status === 'Tersedia') {
            badge.className = 'badge badge-emerald';
        } else {
            badge.className = 'badge badge-cyan';
        }

        document.getElementById('vehicleDetailModal').classList.add('is-open');
    }

    function tutupDetailMobil() {
        document.getElementById('vehicleDetailModal').classList.remove('is-open');
    }

    document.getElementById('vehicleDetailModal').addEventListener('click', function (e) {
        if (e.target === this) {
            tutupDetailMobil();
        }
    });
</script>
@endpush
=======
</body>
</html>
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
