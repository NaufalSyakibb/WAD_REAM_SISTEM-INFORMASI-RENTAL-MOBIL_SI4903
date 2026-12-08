@extends('layouts.app')

@section('title', 'Tambah Bengkel Mitra')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('bengkel.index') }}">Bengkel Maintenance</a>
            <span>/</span>
            <span>Tambah Bengkel</span>
        </div>
        <h1 class="page-title">Tambah Bengkel Mitra Baru</h1>
        <p class="page-subtitle">Daftarkan bengkel langganan perawatan rutin maupun perbaikan armada.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('bengkel.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('bengkel.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama_bengkel">Nama Bengkel</label>
                <input type="text" id="nama_bengkel" name="nama_bengkel" class="form-control" value="{{ old('nama_bengkel') }}" placeholder="Contoh: Auto2000 Pasteur Bandung" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kontak">Kontak / Telepon Bengkel</label>
                <input type="text" id="kontak" name="kontak" class="form-control mono" value="{{ old('kontak') }}" placeholder="Contoh: 022-6002000" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="jenis_layanan">Jenis Layanan</label>
                <input type="text" id="jenis_layanan" name="jenis_layanan" class="form-control" value="{{ old('jenis_layanan') }}" placeholder="Contoh: Servis Berkala, AC, Spooring" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status_mitra">Status Mitra</label>
                <select id="status_mitra" name="status_mitra" class="form-control" required>
                    <option value="Aktif" {{ old('status_mitra', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status_mitra') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="lokasi">Alamat / Lokasi Lengkap</label>
                <textarea id="lokasi" name="lokasi" class="form-control" placeholder="Tuliskan alamat lengkap dan kecamatan bengkel..." required>{{ old('lokasi') }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Data Bengkel</button>
            <a href="{{ route('bengkel.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
