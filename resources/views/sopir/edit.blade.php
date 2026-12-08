@extends('layouts.app')

@section('title', 'Edit Driver')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('sopir.index') }}">Driver &amp; Pengemudi</a>
            <span>/</span>
            <span>Edit Profil</span>
        </div>
        <h1 class="page-title">Edit Profil Driver</h1>
        <p class="page-subtitle">Perbarui data driver {{ $sopir->nama }}.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('sopir.index') }}" class="btn btn-secondary">Kembali ke Board Driver</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('sopir.update', $sopir) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama">Nama Lengkap Driver</label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $sopir->nama) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="nomor_sim">Nomor SIM Aktif</label>
                <input type="text" id="nomor_sim" name="nomor_sim" class="form-control mono" value="{{ old('nomor_sim', $sopir->nomor_sim) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kontak">Nomor Kontak / WhatsApp</label>
                <input type="text" id="kontak" name="kontak" class="form-control mono" value="{{ old('kontak', $sopir->kontak) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status_sopir">Status Keaktifan</label>
                <select id="status_sopir" name="status_sopir" class="form-control" required>
                    <option value="Aktif" {{ old('status_sopir', $sopir->status_sopir) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status_sopir', $sopir->status_sopir) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="status_tugas">Status Penugasan</label>
                <select id="status_tugas" name="status_tugas" class="form-control" required>
                    <option value="Tersedia" {{ old('status_tugas', $sopir->status_tugas) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Mengemudi" {{ old('status_tugas', $sopir->status_tugas) == 'Mengemudi' ? 'selected' : '' }}>Mengemudi</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="bisa_ambil_order">Bisa Ambil Order</label>
                <select id="bisa_ambil_order" name="bisa_ambil_order" class="form-control" required>
                    <option value="Ya" {{ old('bisa_ambil_order', $sopir->bisa_ambil_order) == 'Ya' ? 'selected' : '' }}>Ya</option>
                    <option value="Tidak" {{ old('bisa_ambil_order', $sopir->bisa_ambil_order) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                </select>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Perubahan</button>
            <a href="{{ route('sopir.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
