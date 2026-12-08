@extends('layouts.app')

@section('title', 'Bengkel Maintenance')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Bengkel Maintenance</h1>
    </div>

    <div class="header-actions">
        <a href="{{ route('bengkel.booking.index') }}" class="btn btn-secondary">Booking Servis ({{ $stats['booking_total'] }})</a>
        @if (auth()->user()->bisaKelola())
            <a href="{{ route('bengkel.create') }}" class="btn btn-primary">+ Tambah Bengkel</a>
        @endif
    </div>
</div>

{{-- Tab Switcher Modul 4 (Direktori Mitra & Booking Servis dari web-bengkel) --}}
<div class="view-tabs-bar">
    <div class="view-tabs">
        <a href="{{ route('bengkel.index') }}" class="view-tab {{ !request('status_mitra') ? 'is-active' : '' }}">
            Direktori Mitra <span class="tab-count">{{ $stats['total'] }}</span>
        </a>
        <a href="{{ route('bengkel.booking.index') }}" class="view-tab">
            Booking Servis Bengkel <span class="tab-count">{{ $stats['booking_total'] }}</span>
        </a>
        <a href="{{ route('bengkel.index', ['status_mitra' => 'Aktif']) }}" class="view-tab {{ request('status_mitra') == 'Aktif' ? 'is-active' : '' }}">
            Mitra Aktif <span class="tab-count">{{ $stats['aktif'] }}</span>
        </a>
    </div>

    <form method="GET" action="{{ route('bengkel.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama bengkel / layanan..." class="filter-input">
        <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
        @if (request('q') || request('status_mitra'))
            <a href="{{ route('bengkel.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:48px;">No</th>
                    <th>Nama Bengkel Mitra</th>
                    <th>Lokasi</th>
                    <th>Kontak</th>
                    <th>Jenis Layanan</th>
                    <th>Status Mitra</th>
                    @if (auth()->user()->bisaKelola())
                        <th style="text-align:right;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($bengkels as $bengkel)
                    <tr>
                        <td class="mono" style="color:var(--ink-muted);">{{ $loop->iteration }}</td>
                        <td style="font-weight:700;">{{ $bengkel->nama_bengkel }}</td>
                        <td style="max-width:280px;font-size:13px;color:var(--ink-secondary);">{{ $bengkel->lokasi }}</td>
                        <td class="mono" style="font-size:13px;">{{ $bengkel->kontak }}</td>
                        <td><span class="spec-pill">{{ $bengkel->jenis_layanan }}</span></td>
                        <td>
                            <span class="badge {{ $bengkel->status_mitra == 'Aktif' ? 'badge-emerald' : 'badge-rose' }}">
                                {{ $bengkel->status_mitra }}
                            </span>
                        </td>
                        @if (auth()->user()->bisaKelola())
                            <td>
                                <div style="display:flex;justify-content:flex-end;gap:6px;">
                                    <a href="{{ route('bengkel.edit', $bengkel) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('bengkel.destroy', $bengkel) }}" style="margin:0;" onsubmit="return confirm('Hapus bengkel {{ $bengkel->nama_bengkel }}?')">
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
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--ink-muted);">Belum ada data bengkel mitra.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
