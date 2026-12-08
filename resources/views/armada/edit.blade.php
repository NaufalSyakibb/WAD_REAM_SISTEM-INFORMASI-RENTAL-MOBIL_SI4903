@extends('layouts.app')

@section('title', 'Edit Armada')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('armada.index') }}">Armada Kendaraan</a>
            <span>/</span>
            <span>Edit Unit</span>
        </div>
        <h1 class="page-title">Edit Data Armada</h1>
        <p class="page-subtitle">Perbarui informasi unit {{ $armada->unit }} ({{ $armada->plat }}).</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('armada.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form action="{{ route('armada.update', $armada) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="unit">Nama Unit Kendaraan</label>
                <input type="text" id="unit" name="unit" class="form-control" value="{{ old('unit', $armada->unit) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="plat">Nomor Plat Kendaraan</label>
                <input type="text" id="plat" name="plat" class="form-control mono" value="{{ old('plat', $armada->plat) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="merk">Merk Kendaraan</label>
                <select id="merk" name="merk" class="form-control" required>
                    @foreach (['Toyota', 'Honda', 'Mitsubishi', 'Daihatsu', 'Suzuki', 'Hyundai'] as $merk)
                        <option value="{{ $merk }}" {{ old('merk', $armada->merk) == $merk ? 'selected' : '' }}>{{ $merk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tipe">Tipe Kendaraan</label>
                <select id="tipe" name="tipe" class="form-control" required>
                    @foreach (['MPV', 'SUV', 'Hatchback', 'Sedan', 'Minibus'] as $tipe)
                        <option value="{{ $tipe }}" {{ old('tipe', $armada->tipe) == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tahun">Tahun Pembuatan</label>
                <input type="number" id="tahun" name="tahun" class="form-control mono" value="{{ old('tahun', $armada->tahun) }}" min="1995" max="2030" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="transmisi">Tipe Transmisi</label>
                <select id="transmisi" name="transmisi" class="form-control" required>
                    <option value="Otomatis (AT)" {{ old('transmisi', $armada->transmisi) == 'Otomatis (AT)' ? 'selected' : '' }}>Otomatis (AT)</option>
                    <option value="Manual (MT)" {{ old('transmisi', $armada->transmisi) == 'Manual (MT)' ? 'selected' : '' }}>Manual (MT)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="harga">Harga Sewa / Hari (Rp)</label>
                <input type="number" id="harga" name="harga" class="form-control mono" value="{{ old('harga', $armada->harga) }}" min="50000" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status Ketersediaan</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Tersedia" {{ old('status', $armada->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Disewa" {{ old('status', $armada->status) == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="gambar">Foto Mobil (kosongkan jika tidak ingin mengganti)</label>
                <input type="file" id="gambar" name="gambar" class="form-control" style="padding-top:8px;" accept="image/*" onchange="previewImage(event)">
                <img id="preview" src="{{ $armada->imageUrl() }}" style="max-width:220px;max-height:130px;margin-top:10px;border-radius:10px;object-fit:contain;" alt="Preview">
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="catatan">Catatan / Spesifikasi Tambahan</label>
                <textarea id="catatan" name="catatan" class="form-control" required>{{ old('catatan', $armada->catatan) }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Perubahan</button>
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
        }
    }
</script>
@endpush
