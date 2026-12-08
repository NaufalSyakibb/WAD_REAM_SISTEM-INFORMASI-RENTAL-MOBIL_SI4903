@extends('layouts.app')

@section('title', 'Tambah Armada')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('armada.index') }}">Armada Kendaraan</a>
            <span>/</span>
            <span>Tambah Unit Baru</span>
        </div>
        <h1 class="page-title">Tambah Unit Armada Baru</h1>
        <p class="page-subtitle">Isi spesifikasi lengkap master unit kendaraan rental.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('armada.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form action="{{ route('armada.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="unit">Nama Unit Kendaraan</label>
                <input type="text" id="unit" name="unit" class="form-control" value="{{ old('unit') }}" placeholder="Contoh: Toyota Innova Zenix" required>
                @error('unit') <span style="color:var(--rose-600);font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="plat">Nomor Plat Kendaraan</label>
                <input type="text" id="plat" name="plat" class="form-control mono" value="{{ old('plat') }}" placeholder="Contoh: D 1482 ZEN" required>
                @error('plat') <span style="color:var(--rose-600);font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="merk">Merk Kendaraan</label>
                <select id="merk" name="merk" class="form-control" required>
                    <option value="">-- Pilih Merk --</option>
                    @foreach (['Toyota', 'Honda', 'Mitsubishi', 'Daihatsu', 'Suzuki', 'Hyundai'] as $merk)
                        <option value="{{ $merk }}" {{ old('merk') == $merk ? 'selected' : '' }}>{{ $merk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tipe">Tipe Kendaraan</label>
                <select id="tipe" name="tipe" class="form-control" required>
                    <option value="">-- Pilih Tipe --</option>
                    @foreach (['MPV', 'SUV', 'Hatchback', 'Sedan', 'Minibus'] as $tipe)
                        <option value="{{ $tipe }}" {{ old('tipe') == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tahun">Tahun Pembuatan</label>
                <input type="number" id="tahun" name="tahun" class="form-control mono" value="{{ old('tahun', date('Y')) }}" min="1995" max="2030" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="transmisi">Tipe Transmisi</label>
                <select id="transmisi" name="transmisi" class="form-control" required>
                    <option value="">-- Pilih Transmisi --</option>
                    <option value="Otomatis (AT)" {{ old('transmisi') == 'Otomatis (AT)' ? 'selected' : '' }}>Otomatis (AT)</option>
                    <option value="Manual (MT)" {{ old('transmisi') == 'Manual (MT)' ? 'selected' : '' }}>Manual (MT)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="harga">Harga Sewa / Hari (Rp)</label>
                <input type="number" id="harga" name="harga" class="form-control mono" value="{{ old('harga') }}" min="50000" placeholder="550000" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status Ketersediaan</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Tersedia" {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Disewa" {{ old('status') == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="gambar">Foto Mobil</label>
                <input type="file" id="gambar" name="gambar" class="form-control" style="padding-top:8px;" accept="image/*" onchange="previewImage(event)" required>
                <img id="preview" style="display:none;max-width:220px;max-height:130px;margin-top:10px;border-radius:10px;object-fit:contain;" alt="Preview">
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="catatan">Catatan / Spesifikasi Tambahan</label>
                <textarea id="catatan" name="catatan" class="form-control" required>{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Unit Armada</button>
            <a href="{{ route('armada.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        var preview = document.getElementById('preview');
        var file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    }
</script>
@endpush
