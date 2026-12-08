@extends('layouts.app')

@section('title', 'Tambah Driver')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('sopir.index') }}">Driver &amp; Pengemudi</a>
            <span>/</span>
            <span>Tambah Driver Baru</span>
        </div>
        <h1 class="page-title">Tambah Driver Profesional</h1>
        <p class="page-subtitle">Masukkan identitas, nomor SIM aktif, kontak, serta status operasional driver.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('sopir.index') }}" class="btn btn-secondary">Kembali ke Board Driver</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('sopir.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama">Nama Lengkap Driver</label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Rizky Ramadhan" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="nomor_sim">Nomor SIM Aktif</label>
                <input type="text" id="nomor_sim" name="nomor_sim" class="form-control mono" value="{{ old('nomor_sim') }}" placeholder="Contoh: 1302-6620-4175-8803" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kontak">Nomor Kontak / WhatsApp</label>
                <input type="text" id="kontak" name="kontak" class="form-control mono" value="{{ old('kontak') }}" placeholder="Contoh: 0812-2094-5512" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status_sopir">Status Keaktifan</label>
                <select id="status_sopir" name="status_sopir" class="form-control" required>
                    <option value="Aktif" {{ old('status_sopir', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status_sopir') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="status_tugas">Status Penugasan</label>
                <select id="status_tugas" name="status_tugas" class="form-control" required>
                    <option value="Tersedia" {{ old('status_tugas', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Mengemudi" {{ old('status_tugas') == 'Mengemudi' ? 'selected' : '' }}>Mengemudi</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="bisa_ambil_order">Bisa Ambil Order</label>
                <select id="bisa_ambil_order" name="bisa_ambil_order" class="form-control" required>
                    <option value="Ya" {{ old('bisa_ambil_order', 'Ya') == 'Ya' ? 'selected' : '' }}>Ya</option>
                    <option value="Tidak" {{ old('bisa_ambil_order') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                </select>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Data Driver</button>
            <a href="{{ route('sopir.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
