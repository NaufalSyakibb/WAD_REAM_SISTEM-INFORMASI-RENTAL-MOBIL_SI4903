@extends('layouts.app')

@section('title', 'Pemesanan Sewa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pemesanan Sewa Kendaraan</h1>
    </div>
</div>

{{-- Form Pengajuan Sewa Cepat --}}
<section class="card card-pad" style="margin-bottom:20px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Buat Pemesanan Sewa Baru</h2>
            <p class="card-desc">Total harga otomatis dihitung dari tarif armada per hari ditambah biaya paket yang dipilih.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('booking.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="armada_id">Pilih Unit Armada (Tersedia)</label>
                <select id="armada_id" name="armada_id" class="form-control" required>
                    <option value="">-- Pilih Armada --</option>
                    @foreach ($armadaTersedia as $mobil)
                        <option value="{{ $mobil->id }}" {{ old('armada_id') == $mobil->id ? 'selected' : '' }}>
                            {{ $mobil->unit }} ({{ $mobil->plat }}) — Rp {{ number_format($mobil->harga, 0, ',', '.') }}/hari
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="paket_rental_id">Pilih Paket Rental</label>
                <select id="paket_rental_id" name="paket_rental_id" class="form-control">
                    <option value="">-- Tanpa Paket Tambahan --</option>
                    @foreach ($paketAktif as $pkt)
                        <option value="{{ $pkt->id }}" {{ old('paket_rental_id') == $pkt->id ? 'selected' : '' }}>
                            {{ $pkt->nama_paket }} ({{ $pkt->kategori }} • +Rp {{ number_format($pkt->biaya_tambahan, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal_mulai">Tanggal Mulai Sewa</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control mono"
                       value="{{ old('tanggal_mulai', date('Y-m-d', strtotime('+1 day'))) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal_selesai">Tanggal Selesai Sewa</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control mono"
                       value="{{ old('tanggal_selesai', date('Y-m-d', strtotime('+2 days'))) }}" required>
            </div>

            <div class="form-group span-2">
                <label class="form-label" for="catatan">Catatan Pemesanan (Opsional)</label>
                <input type="text" id="catatan" name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Contoh: Lokasi penjemputan atau kebutuhan khusus">
            </div>
        </div>

        <div style="margin-top:16px;">
            <button type="submit" class="btn btn-lime">Kirim Permintaan Sewa</button>
        </div>
    </form>
</section>

{{-- Filter Status Pemesanan --}}
<div class="view-tabs-bar">
    <div class="view-tabs">
        <a href="{{ route('booking.index') }}" class="view-tab {{ !request('status') ? 'is-active' : '' }}">
            Semua <span class="tab-count">{{ $stats['total'] }}</span>
        </a>
        <a href="{{ route('booking.index', ['status' => 'pending']) }}" class="view-tab {{ request('status') == 'pending' ? 'is-active' : '' }}">
            Pending <span class="tab-count">{{ $stats['pending'] }}</span>
        </a>
        <a href="{{ route('booking.index', ['status' => 'approved']) }}" class="view-tab {{ request('status') == 'approved' ? 'is-active' : '' }}">
            Approved <span class="tab-count">{{ $stats['approved'] }}</span>
        </a>
        <a href="{{ route('booking.index', ['status' => 'rejected']) }}" class="view-tab {{ request('status') == 'rejected' ? 'is-active' : '' }}">
            Rejected <span class="tab-count">{{ $stats['rejected'] }}</span>
        </a>
    </div>
</div>

{{-- Tabel Daftar Pemesanan --}}
<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:54px;">ID</th>
                    <th>Pemesan</th>
                    <th>Armada &amp; Paket</th>
                    <th>Periode Sewa</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    @if (auth()->user()->bisaKelola())
                        <th style="text-align:right;">Kelola Status</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $bk)
                    <tr>
                        <td class="mono" style="color:var(--ink-muted);">#{{ $bk->id }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="avatar-sm">
                                    <img src="{{ $bk->user ? $bk->user->fotoUrl() : asset('image/avatars/avatar-1.jpg') }}" alt="Pemesan">
                                </div>
                                <div>
                                    <div style="font-weight:700;">{{ $bk->user ? $bk->user->name : '-' }}</div>
                                    <div style="font-size:12px;color:var(--ink-muted);">{{ $bk->user ? $bk->user->email : '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:700;">{{ $bk->armada ? $bk->armada->unit : '-' }}</div>
                            <div style="font-size:12px;color:var(--ink-muted);">
                                {{ $bk->armada ? $bk->armada->plat : '' }}
                                @if ($bk->paket)
                                    &bull; {{ $bk->paket->nama_paket }}
                                @endif
                            </div>
                        </td>
                        <td class="mono" style="font-size:12.5px;">
                            {{ $bk->tanggal_mulai }}<br>
                            <span style="color:var(--ink-muted);">s/d {{ $bk->tanggal_selesai }}</span>
                        </td>
                        <td class="mono" style="font-weight:700;">Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($bk->status == 'approved')
                                <span class="badge badge-emerald">Approved</span>
                            @elseif ($bk->status == 'pending')
                                <span class="badge badge-amber">Pending</span>
                            @elseif ($bk->status == 'rejected')
                                <span class="badge badge-rose">Rejected</span>
                            @else
                                <span class="badge badge-neutral">Cancelled</span>
                            @endif
                        </td>
                        @if (auth()->user()->bisaKelola())
                            <td>
                                <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">
                                    <form method="POST" action="{{ route('booking.status', $bk) }}" style="display:flex;gap:5px;margin:0;">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="filter-select" style="height:31px;font-size:12px;">
                                            <option value="pending" {{ $bk->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="approved" {{ $bk->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                            <option value="rejected" {{ $bk->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            <option value="cancelled" {{ $bk->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                                    </form>
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('booking.destroy', $bk) }}" style="margin:0;" onsubmit="return confirm('Hapus riwayat pemesanan #{{ $bk->id }}?')">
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
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--ink-muted);">Belum ada data pemesanan sewa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
