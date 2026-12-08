@extends('layouts.app')

@section('title', 'Edit Paket Rental')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('paket.index') }}">Paket Rental</a>
            <span>/</span>
            <span>Edit Paket</span>
        </div>
        <h1 class="page-title">Edit Paket Rental</h1>
        <p class="page-subtitle">Perbarui detail paket {{ $paket->nama_paket }}.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('paket.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('paket.update', $paket) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama_paket">Nama Paket</label>
                <input type="text" id="nama_paket" name="nama_paket" class="form-control" value="{{ old('nama_paket', $paket->nama_paket) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kategori">Kategori Paket</label>
                <select id="kategori" name="kategori" class="form-control" required>
                    <option value="Lepas Kunci" {{ old('kategori', $paket->kategori) == 'Lepas Kunci' ? 'selected' : '' }}>Lepas Kunci</option>
                    <option value="All-in" {{ old('kategori', $paket->kategori) == 'All-in' ? 'selected' : '' }}>All-in</option>
                    <option value="Luar Kota" {{ old('kategori', $paket->kategori) == 'Luar Kota' ? 'selected' : '' }}>Luar Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="durasi_jam">Durasi Sewa (Jam)</label>
                <input type="number" id="durasi_jam" name="durasi_jam" class="form-control mono" value="{{ old('durasi_jam', $paket->durasi_jam) }}" min="1" max="720" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="biaya_tambahan">Biaya Tambahan Paket (Rp)</label>
                <input type="number" id="biaya_tambahan" name="biaya_tambahan" class="form-control mono" value="{{ old('biaya_tambahan', $paket->biaya_tambahan) }}" min="0" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status Paket</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Aktif" {{ old('status', $paket->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status', $paket->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="ketentuan">Syarat &amp; Ketentuan Paket</label>
                <textarea id="ketentuan" name="ketentuan" class="form-control" required>{{ old('ketentuan', $paket->ketentuan) }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Perubahan</button>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
