@extends('layouts.app')

@section('title', 'Edit Bengkel Mitra')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('bengkel.index') }}">Bengkel Maintenance</a>
            <span>/</span>
            <span>Edit Bengkel</span>
        </div>
        <h1 class="page-title">Edit Bengkel Mitra</h1>
        <p class="page-subtitle">Perbarui profil bengkel {{ $bengkel->nama_bengkel }}.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('bengkel.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('bengkel.update', $bengkel) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama_bengkel">Nama Bengkel</label>
                <input type="text" id="nama_bengkel" name="nama_bengkel" class="form-control" value="{{ old('nama_bengkel', $bengkel->nama_bengkel) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kontak">Kontak / Telepon Bengkel</label>
                <input type="text" id="kontak" name="kontak" class="form-control mono" value="{{ old('kontak', $bengkel->kontak) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="jenis_layanan">Jenis Layanan</label>
                <input type="text" id="jenis_layanan" name="jenis_layanan" class="form-control" value="{{ old('jenis_layanan', $bengkel->jenis_layanan) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status_mitra">Status Mitra</label>
                <select id="status_mitra" name="status_mitra" class="form-control" required>
                    <option value="Aktif" {{ old('status_mitra', $bengkel->status_mitra) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status_mitra', $bengkel->status_mitra) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="lokasi">Alamat / Lokasi Lengkap</label>
                <textarea id="lokasi" name="lokasi" class="form-control" required>{{ old('lokasi', $bengkel->lokasi) }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Perubahan</button>
            <a href="{{ route('bengkel.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
