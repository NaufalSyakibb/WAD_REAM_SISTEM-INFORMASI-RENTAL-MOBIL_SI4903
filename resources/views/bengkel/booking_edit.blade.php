@extends('layouts.app')

@section('title', 'Edit Booking Servis Bengkel')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('bengkel.booking.index') }}">Booking Servis Bengkel</a>
            <span>/</span>
            <span>Edit Booking</span>
        </div>
        <h1 class="page-title">Edit Booking Maintenance</h1>
        <p class="page-subtitle">Perbarui jadwal servis atas nama {{ $bengkelBooking->nama_pelanggan }}.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('bengkel.booking.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form action="{{ route('bengkel.booking.update', $bengkelBooking) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama_pelanggan">Nama Lengkap / PIC Unit</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control"
                       value="{{ old('nama_pelanggan', $bengkelBooking->nama_pelanggan) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="telepon">Nomor WhatsApp / Telepon</label>
                <input type="text" id="telepon" name="telepon" class="form-control mono"
                       value="{{ old('telepon', $bengkelBooking->telepon) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="cabang">Cabang Bengkel</label>
                <select id="cabang" name="cabang" class="form-control" required>
                    <option value="bandung-kota" {{ old('cabang', $bengkelBooking->cabang) == 'bandung-kota' ? 'selected' : '' }}>Bandung Kota</option>
                    <option value="jakarta-selatan" {{ old('cabang', $bengkelBooking->cabang) == 'jakarta-selatan' ? 'selected' : '' }}>Jakarta Selatan</option>
                    <option value="jakarta-barat" {{ old('cabang', $bengkelBooking->cabang) == 'jakarta-barat' ? 'selected' : '' }}>Jakarta Barat</option>
                    <option value="surabaya-timur" {{ old('cabang', $bengkelBooking->cabang) == 'surabaya-timur' ? 'selected' : '' }}>Surabaya Timur</option>
                    <option value="medan-kota" {{ old('cabang', $bengkelBooking->cabang) == 'medan-kota' ? 'selected' : '' }}>Medan Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="layanan">Jenis Layanan</label>
                <select id="layanan" name="layanan" class="form-control" required>
                    <option value="servis-rutin" {{ old('layanan', $bengkelBooking->layanan) == 'servis-rutin' ? 'selected' : '' }}>Servis Rutin / Ganti Oli</option>
                    <option value="tune-up" {{ old('layanan', $bengkelBooking->layanan) == 'tune-up' ? 'selected' : '' }}>Tune Up dan Diagnostic Engine</option>
                    <option value="sporing-balancing" {{ old('layanan', $bengkelBooking->layanan) == 'sporing-balancing' ? 'selected' : '' }}>Spooring dan Balancing</option>
                    <option value="servis-ac" {{ old('layanan', $bengkelBooking->layanan) == 'servis-ac' ? 'selected' : '' }}>Perawatan AC</option>
                    <option value="overhaul" {{ old('layanan', $bengkelBooking->layanan) == 'overhaul' ? 'selected' : '' }}>General Overhaul</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal">Tanggal Kedatangan</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control mono"
                       value="{{ old('tanggal', $bengkelBooking->tanggal) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="waktu">Jam Kedatangan</label>
                <select id="waktu" name="waktu" class="form-control mono" required>
                    <option value="08:00" {{ old('waktu', $bengkelBooking->waktu) == '08:00' ? 'selected' : '' }}>08:00 WIB</option>
                    <option value="10:00" {{ old('waktu', $bengkelBooking->waktu) == '10:00' ? 'selected' : '' }}>10:00 WIB</option>
                    <option value="13:00" {{ old('waktu', $bengkelBooking->waktu) == '13:00' ? 'selected' : '' }}>13:00 WIB</option>
                    <option value="15:00" {{ old('waktu', $bengkelBooking->waktu) == '15:00' ? 'selected' : '' }}>15:00 WIB</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="catatan">Catatan Keluhan</label>
                <textarea id="catatan" name="catatan" class="form-control">{{ old('catatan', $bengkelBooking->catatan) }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Perubahan</button>
            <a href="{{ route('bengkel.booking.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
