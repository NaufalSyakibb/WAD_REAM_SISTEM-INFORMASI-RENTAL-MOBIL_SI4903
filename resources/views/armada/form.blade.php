@php
    $merkList  = ['Toyota', 'Honda', 'Mitsubishi', 'Daihatsu'];
    $tipeList  = ['MPV', 'SUV', 'Hatchback', 'Sedan'];
    $transList = ['Manual (MT)', 'Otomatis (AT)'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($armada) ? 'Edit Armada' : 'Manajemen Armada' }} - Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container">
        @include('partials.navbar')

        <h2>{{ isset($armada) ? 'Edit Data Armada' : 'Pendataan Armada Kendaraan' }}</h2>

        @if(!isset($armada))
            <p style="text-align: center; margin-bottom: 20px;">Modul A: Input Master Unit Kendaraan Rental</p>
            <div style="text-align: center; margin-bottom: 20px;">
                <a href="{{ route('armada.index') }}" style="color: #007bff; font-weight: bold; text-decoration: none;">Lihat Katalog Armada Kendaraan ➡</a>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($armada) ? route('armada.update', $armada->id) : route('armada.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($armada))
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="unit">Nama Unit Kendaraan:</label>
                <input type="text" name="unit" value="{{ old('unit', $armada->unit ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Mobil {{ isset($armada) ? '(kosongkan jika tidak diganti)' : '' }}:</label>
                <input type="file" name="gambar" accept="image/png, image/jpeg" {{ isset($armada) ? '' : 'required' }}>
                @if(isset($armada))
                    <img src="{{ asset('image/' . $armada->gambar) }}" class="preview-img">
                @endif
            </div>

            <div class="form-group">
                <label for="plat">Nomor Plat Kendaraan:</label>
                <input type="text" name="plat" value="{{ old('plat', $armada->plat ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="merk">Merk Kendaraan:</label>
                <select name="merk" required>
                    <option value="">-- Pilih Merk --</option>
                    @foreach($merkList as $m)
                        <option value="{{ $m }}" {{ old('merk', $armada->merk ?? '') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tipe">Tipe Kendaraan:</label>
                <select name="tipe" required>
                    <option value="">-- Pilih Tipe --</option>
                    @foreach($tipeList as $t)
                        <option value="{{ $t }}" {{ old('tipe', $armada->tipe ?? '') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tahun">Tahun Pembuatan:</label>
                <input type="number" name="tahun" value="{{ old('tahun', $armada->tahun ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="transmisi">Tipe Transmisi:</label>
                <select name="transmisi" required>
                    <option value="">-- Pilih Transmisi --</option>
                    @foreach($transList as $t)
                        <option value="{{ $t }}" {{ old('transmisi', $armada->transmisi ?? '') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="harga">Harga Sewa / Hari (Rp):</label>
                <input type="number" name="harga" value="{{ old('harga', $armada->harga ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" required>
                    <option value="Tersedia" {{ old('status', $armada->status ?? 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Disewa" {{ old('status', $armada->status ?? '') == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                </select>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan / Spesifikasi Tambahan:</label>
                <textarea name="catatan" required>{{ old('catatan', $armada->catatan ?? '') }}</textarea>
            </div>

            <div class="button-container">
                <button type="submit">{{ isset($armada) ? 'Update Data Armada' : 'Simpan Data Armada' }}</button>
                @if(isset($armada))
                    <a href="{{ route('armada.index') }}" class="btn-batal">Batal</a>
                @endif
            </div>
        </form>
    </div>
</body>
</html>