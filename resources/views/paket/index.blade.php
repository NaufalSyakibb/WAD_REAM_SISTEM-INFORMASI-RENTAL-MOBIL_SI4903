@extends('layouts.app')

@section('title', 'Paket Rental')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Paket Rental</h1>
    </div>

    <div class="header-actions">
        @if (auth()->user()->bisaKelola())
            <a href="{{ route('paket.create') }}" class="btn btn-primary">+ Tambah Paket</a>
        @endif
    </div>
</div>

{{-- Filter Bar --}}
<div class="view-tabs-bar">
    <div class="view-tabs">
        <a href="{{ route('paket.index') }}" class="view-tab {{ !request('kategori') ? 'is-active' : '' }}">
            Semua Paket <span class="tab-count">{{ $stats['total'] }}</span>
        </a>
        <a href="{{ route('paket.index', ['kategori' => 'Lepas Kunci']) }}" class="view-tab {{ request('kategori') == 'Lepas Kunci' ? 'is-active' : '' }}">
            Lepas Kunci <span class="tab-count">{{ $stats['lepas_kunci'] }}</span>
        </a>
        <a href="{{ route('paket.index', ['kategori' => 'All-in']) }}" class="view-tab {{ request('kategori') == 'All-in' ? 'is-active' : '' }}">
            All-in <span class="tab-count">{{ $stats['all_in'] }}</span>
        </a>
        <a href="{{ route('paket.index', ['kategori' => 'Luar Kota']) }}" class="view-tab {{ request('kategori') == 'Luar Kota' ? 'is-active' : '' }}">
            Luar Kota <span class="tab-count">{{ $stats['luar_kota'] }}</span>
        </a>
    </div>

    <form method="GET" action="{{ route('paket.index') }}" class="filter-bar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama paket..." class="filter-input">
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:48px;">No</th>
                    <th>Nama Paket Sewa</th>
                    <th>Kategori</th>
                    <th>Durasi</th>
                    <th>Biaya Tambahan</th>
                    <th>Ketentuan</th>
                    <th>Status</th>
                    @if (auth()->user()->bisaKelola())
                        <th style="text-align:right;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($pakets as $paket)
                    <tr>
                        <td class="mono" style="color:var(--ink-muted);">{{ $loop->iteration }}</td>
                        <td style="font-weight:700;">{{ $paket->nama_paket }}</td>
                        <td>
                            @if ($paket->kategori == 'Lepas Kunci')
                                <span class="badge badge-emerald">Lepas Kunci</span>
                            @elseif ($paket->kategori == 'All-in')
                                <span class="badge badge-cyan">All-in</span>
                            @else
                                <span class="badge badge-indigo">Luar Kota</span>
                            @endif
                        </td>
                        <td class="mono">{{ $paket->durasi_jam }} Jam</td>
                        <td class="mono" style="font-weight:700;">
                            @if ($paket->biaya_tambahan == 0)
                                Rp 0 (Termasuk)
                            @else
                                + Rp {{ number_format($paket->biaya_tambahan, 0, ',', '.') }}
                            @endif
                        </td>
                        <td style="max-width:320px;font-size:12.5px;color:var(--ink-secondary);">{{ $paket->ketentuan }}</td>
                        <td>
                            <span class="badge {{ $paket->status == 'Aktif' ? 'badge-emerald' : 'badge-rose' }}">{{ $paket->status }}</span>
                        </td>
                        @if (auth()->user()->bisaKelola())
                            <td>
                                <div style="display:flex;justify-content:flex-end;gap:6px;">
                                    <a href="{{ route('paket.edit', $paket) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('paket.destroy', $paket) }}" style="margin:0;" onsubmit="return confirm('Hapus paket {{ $paket->nama_paket }}?')">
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
                        <td colspan="8" style="text-align:center;padding:40px;color:var(--ink-muted);">Belum ada data paket rental.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
