@extends('layouts.app')

@section('title', 'Booking Servis Bengkel')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Booking Servis Bengkel</h1>
    </div>

    <div class="header-actions">
        <a href="{{ route('bengkel.index') }}" class="btn btn-secondary">Direktori Mitra ({{ $totalMitra }})</a>
    </div>
</div>

{{-- Tab Switcher --}}
<div class="view-tabs-bar">
    <div class="view-tabs">
        <a href="{{ route('bengkel.index') }}" class="view-tab">
            Direktori Mitra <span class="tab-count">{{ $totalMitra }}</span>
        </a>
        <a href="{{ route('bengkel.booking.index') }}" class="view-tab is-active">
            Booking Servis Bengkel <span class="tab-count">{{ $totalBookingBengkel }}</span>
        </a>
        <a href="{{ route('bengkel.index', ['status_mitra' => 'Aktif']) }}" class="view-tab">
            Mitra Aktif <span class="tab-count">{{ $totalMitraAktif }}</span>
        </a>
    </div>

    <form method="GET" action="{{ route('bengkel.booking.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, cabang, layanan..." class="filter-input">
        <select name="cabang" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Cabang</option>
            <option value="bandung-kota" {{ request('cabang') == 'bandung-kota' ? 'selected' : '' }}>Bandung Kota</option>
            <option value="jakarta-selatan" {{ request('cabang') == 'jakarta-selatan' ? 'selected' : '' }}>Jakarta Selatan</option>
            <option value="jakarta-barat" {{ request('cabang') == 'jakarta-barat' ? 'selected' : '' }}>Jakarta Barat</option>
            <option value="surabaya-timur" {{ request('cabang') == 'surabaya-timur' ? 'selected' : '' }}>Surabaya Timur</option>
            <option value="medan-kota" {{ request('cabang') == 'medan-kota' ? 'selected' : '' }}>Medan Kota</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if (request('q') || request('cabang'))
            <a href="{{ route('bengkel.booking.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>
</div>

{{-- Form Booking Servis Bengkel (Diadaptasi dari web-bengkel) --}}
<section class="card card-pad" style="margin-bottom:20px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Form Booking Servis Bengkel</h2>
            <p class="card-desc">Isi jadwal kedatangan kendaraan ke cabang bengkel perawatan.</p>
        </div>
    </div>

    <form action="{{ route('bengkel.booking.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="nama_pelanggan">Nama Pelanggan / PIC Unit</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control"
                       value="{{ old('nama_pelanggan', auth()->user()->name) }}" placeholder="Contoh: Budi Santoso (Avanza D 1650 VLZ)" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="telepon">Nomor Telepon / WhatsApp</label>
                <input type="text" id="telepon" name="telepon" class="form-control mono"
                       value="{{ old('telepon') }}" placeholder="Contoh: 0812-3456-7890" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="cabang">Cabang Bengkel</label>
                <select id="cabang" name="cabang" class="form-control" required>
                    <option value="">-- Pilih Cabang --</option>
                    <option value="bandung-kota" {{ old('cabang') == 'bandung-kota' ? 'selected' : '' }}>Bandung Kota</option>
                    <option value="jakarta-selatan" {{ old('cabang') == 'jakarta-selatan' ? 'selected' : '' }}>Jakarta Selatan</option>
                    <option value="jakarta-barat" {{ old('cabang') == 'jakarta-barat' ? 'selected' : '' }}>Jakarta Barat</option>
                    <option value="surabaya-timur" {{ old('cabang') == 'surabaya-timur' ? 'selected' : '' }}>Surabaya Timur</option>
                    <option value="medan-kota" {{ old('cabang') == 'medan-kota' ? 'selected' : '' }}>Medan Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="layanan">Jenis Layanan</label>
                <select id="layanan" name="layanan" class="form-control" required>
                    <option value="">-- Pilih Layanan --</option>
                    <option value="servis-rutin" {{ old('layanan') == 'servis-rutin' ? 'selected' : '' }}>Servis Rutin / Ganti Oli</option>
                    <option value="tune-up" {{ old('layanan') == 'tune-up' ? 'selected' : '' }}>Tune Up dan Diagnostic Engine</option>
                    <option value="sporing-balancing" {{ old('layanan') == 'sporing-balancing' ? 'selected' : '' }}>Spooring dan Balancing</option>
                    <option value="servis-ac" {{ old('layanan') == 'servis-ac' ? 'selected' : '' }}>Perawatan AC</option>
                    <option value="overhaul" {{ old('layanan') == 'overhaul' ? 'selected' : '' }}>General Overhaul</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal">Tanggal Kedatangan</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control mono"
                       value="{{ old('tanggal', date('Y-m-d', strtotime('+1 day'))) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="waktu">Jam Kedatangan</label>
                <select id="waktu" name="waktu" class="form-control mono" required>
                    <option value="">-- Pilih Waktu --</option>
                    <option value="08:00" {{ old('waktu') == '08:00' ? 'selected' : '' }}>08:00 WIB</option>
                    <option value="10:00" {{ old('waktu') == '10:00' ? 'selected' : '' }}>10:00 WIB</option>
                    <option value="13:00" {{ old('waktu') == '13:00' ? 'selected' : '' }}>13:00 WIB</option>
                    <option value="15:00" {{ old('waktu') == '15:00' ? 'selected' : '' }}>15:00 WIB</option>
                </select>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="catatan">Catatan Keluhan / Unit</label>
                <textarea id="catatan" name="catatan" class="form-control" placeholder="Tuliskan keluhan kendaraan atau nomor plat armada yang akan diservis...">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div style="margin-top:16px;">
            <button type="submit" class="btn btn-lime">Simpan Booking Servis</button>
        </div>
    </form>
</section>

{{-- Tabel Daftar Booking Servis Bengkel --}}
<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:48px;">No</th>
                    <th>Nama Pelanggan / PIC</th>
                    <th>Telepon</th>
                    <th>Cabang</th>
                    <th>Jenis Layanan</th>
                    <th>Jadwal</th>
                    <th>Catatan</th>
                    @if (auth()->user()->bisaKelola())
                        <th style="text-align:right;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $bk)
                    <tr>
                        <td class="mono" style="color:var(--ink-muted);">{{ $loop->iteration }}</td>
                        <td style="font-weight:700;">{{ $bk->nama_pelanggan }}</td>
                        <td class="mono" style="font-size:13px;">{{ $bk->telepon }}</td>
                        <td><span class="badge badge-indigo">{{ $bk->labelCabang() }}</span></td>
                        <td><span class="spec-pill">{{ $bk->labelLayanan() }}</span></td>
                        <td class="mono" style="font-size:12.5px;">
                            {{ $bk->tanggal }}<br>
                            <span style="color:var(--ink-muted);">{{ $bk->waktu }} WIB</span>
                        </td>
                        <td style="max-width:240px;font-size:12.5px;color:var(--ink-secondary);">{{ $bk->catatan }}</td>
                        @if (auth()->user()->bisaKelola())
                            <td>
                                <div style="display:flex;justify-content:flex-end;gap:6px;">
                                    <a href="{{ route('bengkel.booking.edit', $bk) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    @if (auth()->user()->isAdmin())
                                        <form action="{{ route('bengkel.booking.destroy', $bk) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus booking servis ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:40px;color:var(--ink-muted);">Belum ada data booking servis bengkel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
