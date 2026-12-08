@extends('layouts.app')

@section('title', 'Tambah Paket Rental')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('paket.index') }}">Paket Rental</a>
            <span>/</span>
            <span>Tambah Paket Baru</span>
        </div>
        <h1 class="page-title">Tambah Paket Rental Baru</h1>
        <p class="page-subtitle">Tentukan jenis paket sewa, durasi standar, biaya tambahan, dan syarat ketentuan.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('paket.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('paket.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama_paket">Nama Paket</label>
                <input type="text" id="nama_paket" name="nama_paket" class="form-control" value="{{ old('nama_paket') }}" placeholder="Contoh: All-in Wisata Lembang" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kategori">Kategori Paket</label>
                <select id="kategori" name="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Lepas Kunci" {{ old('kategori') == 'Lepas Kunci' ? 'selected' : '' }}>Lepas Kunci</option>
                    <option value="All-in" {{ old('kategori') == 'All-in' ? 'selected' : '' }}>All-in</option>
                    <option value="Luar Kota" {{ old('kategori') == 'Luar Kota' ? 'selected' : '' }}>Luar Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="durasi_jam">Durasi Sewa (Jam)</label>
                <input type="number" id="durasi_jam" name="durasi_jam" class="form-control mono" value="{{ old('durasi_jam', 12) }}" min="1" max="720" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="biaya_tambahan">Biaya Tambahan Paket (Rp)</label>
                <input type="number" id="biaya_tambahan" name="biaya_tambahan" class="form-control mono" value="{{ old('biaya_tambahan', 0) }}" min="0" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status Paket</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="ketentuan">Syarat &amp; Ketentuan Paket</label>
                <textarea id="ketentuan" name="ketentuan" class="form-control" placeholder="Jelaskan aturan BBM, wilayah operasional, overtime, dan fasilitas paket..." required>{{ old('ketentuan') }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Paket Rental</button>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
