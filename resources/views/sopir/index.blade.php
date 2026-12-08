@extends('layouts.app')

@section('title', 'Driver / Pengemudi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Driver</h1>
    </div>

    <div class="header-actions">
        @if (auth()->user()->bisaKelola())
            <a href="{{ route('sopir.create') }}" class="btn btn-primary">+ Tambah Driver</a>
        @endif
    </div>
</div>

{{-- Tab Switcher & Filter --}}
<div class="view-tabs-bar">
    <div class="view-tabs">
        <a href="{{ route('sopir.index', ['view' => 'board', 'q' => request('q'), 'status_sopir' => request('status_sopir'), 'status_tugas' => request('status_tugas')]) }}"
           class="view-tab {{ $viewMode == 'board' ? 'is-active' : '' }}">
            Board Status
            <span class="tab-count">{{ $stats['total'] }}</span>
        </a>
        <a href="{{ route('sopir.index', ['view' => 'list', 'q' => request('q'), 'status_sopir' => request('status_sopir'), 'status_tugas' => request('status_tugas')]) }}"
           class="view-tab {{ $viewMode == 'list' ? 'is-active' : '' }}">
            Daftar Tabel
            <span class="tab-count">{{ $stats['aktif'] }} Aktif</span>
        </a>
    </div>

    <form method="GET" action="{{ route('sopir.index') }}" class="filter-bar">
        <input type="hidden" name="view" value="{{ $viewMode }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, SIM, kontak..." class="filter-input">

        <select name="status_sopir" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status_sopir') == 'Aktif' ? 'selected' : '' }}>Aktif ({{ $stats['aktif'] }})</option>
            <option value="Nonaktif" {{ request('status_sopir') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif ({{ $stats['nonaktif'] }})</option>
        </select>

        <select name="status_tugas" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Tugas</option>
            <option value="Mengemudi" {{ request('status_tugas') == 'Mengemudi' ? 'selected' : '' }}>Mengemudi ({{ $stats['mengemudi'] }})</option>
            <option value="Tersedia" {{ request('status_tugas') == 'Tersedia' ? 'selected' : '' }}>Tersedia ({{ $stats['siaga'] }})</option>
        </select>

        <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
        @if (request('q') || request('status_sopir') || request('status_tugas'))
            <a href="{{ route('sopir.index', ['view' => $viewMode]) }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>
</div>

@if ($viewMode == 'board')
    <div class="kanban-board">
        {{-- Kolom 1: Mengemudi --}}
        <section class="kanban-col col-driving">
            <div class="kanban-col-head">
                <div>
                    <div class="kanban-col-title">
                        <span class="telemetry-dot dot-cyan" style="width:9px;height:9px;"></span>
                        <span>Mengemudi</span>
                        <span class="kanban-col-count">{{ count($boardMengemudi) }}</span>
                    </div>
                    <div class="kanban-col-sub">Driver aktif yang sedang bertugas di rute</div>
                </div>
            </div>

            @forelse ($boardMengemudi as $driver)
                <article class="driver-card">
                    <div class="driver-card-top">
                        <div class="driver-avatar avatar-cyan">
                            <img src="{{ $driver->fotoUrl() }}" alt="{{ $driver->nama }}">
                            <span class="status-pip dot-cyan"></span>
                        </div>
                        <div class="driver-info">
                            <div class="driver-name-row">
                                <span class="driver-name">{{ $driver->nama }}</span>
                                <span class="sim-pill">SIM {{ $driver->nomor_sim }}</span>
                            </div>
                            <div class="driver-contact mono">{{ $driver->kontak }}</div>
                        </div>
                    </div>
                    <div class="driver-card-foot">
                        <div style="display:flex;gap:6px;">
                            <span class="badge badge-cyan">Bertugas</span>
                            <span class="badge badge-neutral">Order: {{ $driver->bisa_ambil_order }}</span>
                        </div>
                        <div style="display:flex;gap:5px;">
                            @if (auth()->user()->bisaKelola())
                                <a href="{{ route('sopir.edit', $driver) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endif
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('sopir.destroy', $driver) }}" style="margin:0;" onsubmit="return confirm('Hapus driver {{ $driver->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="driver-card" style="text-align:center;color:var(--ink-muted);">Tidak ada driver mengemudi.</div>
            @endforelse
        </section>

        {{-- Kolom 2: Tersedia / Siaga --}}
        <section class="kanban-col col-ready">
            <div class="kanban-col-head">
                <div>
                    <div class="kanban-col-title">
                        <span class="telemetry-dot dot-indigo" style="width:9px;height:9px;"></span>
                        <span>Tersedia / Siaga</span>
                        <span class="kanban-col-count">{{ count($boardTersedia) }}</span>
                    </div>
                    <div class="kanban-col-sub">Driver aktif yang siap menerima penugasan</div>
                </div>
            </div>

            @forelse ($boardTersedia as $driver)
                <article class="driver-card">
                    <div class="driver-card-top">
                        <div class="driver-avatar avatar-indigo">
                            <img src="{{ $driver->fotoUrl() }}" alt="{{ $driver->nama }}">
                            <span class="status-pip dot-emerald"></span>
                        </div>
                        <div class="driver-info">
                            <div class="driver-name-row">
                                <span class="driver-name">{{ $driver->nama }}</span>
                                <span class="sim-pill">SIM {{ $driver->nomor_sim }}</span>
                            </div>
                            <div class="driver-contact mono">{{ $driver->kontak }}</div>
                        </div>
                    </div>
                    <div class="driver-card-foot">
                        <div style="display:flex;gap:6px;">
                            <span class="badge badge-emerald">Siaga</span>
                            <span class="badge badge-indigo">Order: {{ $driver->bisa_ambil_order }}</span>
                        </div>
                        <div style="display:flex;gap:5px;">
                            @if (auth()->user()->bisaKelola())
                                <a href="{{ route('sopir.edit', $driver) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endif
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('sopir.destroy', $driver) }}" style="margin:0;" onsubmit="return confirm('Hapus driver {{ $driver->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="driver-card" style="text-align:center;color:var(--ink-muted);">Tidak ada driver siaga.</div>
            @endforelse
        </section>

        {{-- Kolom 3: Nonaktif --}}
        <section class="kanban-col col-off">
            <div class="kanban-col-head">
                <div>
                    <div class="kanban-col-title">
                        <span class="telemetry-dot dot-slate" style="width:9px;height:9px;"></span>
                        <span>Nonaktif / Off Duty</span>
                        <span class="kanban-col-count">{{ count($boardNonaktif) }}</span>
                    </div>
                    <div class="kanban-col-sub">Driver sedang libur atau nonaktif</div>
                </div>
            </div>

            @forelse ($boardNonaktif as $driver)
                <article class="driver-card">
                    <div class="driver-card-top">
                        <div class="driver-avatar avatar-slate">
                            <img src="{{ $driver->fotoUrl() }}" alt="{{ $driver->nama }}">
                            <span class="status-pip dot-rose"></span>
                        </div>
                        <div class="driver-info">
                            <div class="driver-name-row">
                                <span class="driver-name">{{ $driver->nama }}</span>
                                <span class="sim-pill">SIM {{ $driver->nomor_sim }}</span>
                            </div>
                            <div class="driver-contact mono">{{ $driver->kontak }}</div>
                        </div>
                    </div>
                    <div class="driver-card-foot">
                        <div style="display:flex;gap:6px;">
                            <span class="badge badge-rose">Nonaktif</span>
                            <span class="badge badge-neutral">Order: {{ $driver->bisa_ambil_order }}</span>
                        </div>
                        <div style="display:flex;gap:5px;">
                            @if (auth()->user()->bisaKelola())
                                <a href="{{ route('sopir.edit', $driver) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endif
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('sopir.destroy', $driver) }}" style="margin:0;" onsubmit="return confirm('Hapus driver {{ $driver->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="driver-card" style="text-align:center;color:var(--ink-muted);">Tidak ada driver nonaktif.</div>
            @endforelse
        </section>
    </div>
@else
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:48px;">No</th>
                        <th>Nama Driver</th>
                        <th>Nomor SIM Aktif</th>
                        <th>Kontak</th>
                        <th>Status Keaktifan</th>
                        <th>Status Tugas</th>
                        <th>Bisa Ambil Order</th>
                        @if (auth()->user()->bisaKelola())
                            <th style="text-align:right;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sopir as $s)
                        <tr>
                            <td class="mono" style="color:var(--ink-muted);">{{ $loop->iteration }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div class="avatar-sm">
                                        <img src="{{ $s->fotoUrl() }}" alt="{{ $s->nama }}">
                                    </div>
                                    <span style="font-weight:700;">{{ $s->nama }}</span>
                                </div>
                            </td>
                            <td><span class="plat-chip">{{ $s->nomor_sim }}</span></td>
                            <td class="mono" style="font-size:13px;">{{ $s->kontak }}</td>
                            <td>
                                <span class="badge {{ $s->status_sopir == 'Aktif' ? 'badge-emerald' : 'badge-rose' }}">{{ $s->status_sopir }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $s->status_tugas == 'Mengemudi' ? 'badge-cyan' : 'badge-indigo' }}">{{ $s->status_tugas }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $s->bisa_ambil_order == 'Ya' ? 'badge-emerald' : 'badge-neutral' }}">{{ $s->bisa_ambil_order }}</span>
                            </td>
                            @if (auth()->user()->bisaKelola())
                                <td>
                                    <div style="display:flex;justify-content:flex-end;gap:6px;">
                                        <a href="{{ route('sopir.edit', $s) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('sopir.destroy', $s) }}" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus driver {{ $s->nama }}?')">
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
                            <td colspan="8" style="text-align:center;padding:40px;color:var(--ink-muted);">Belum ada data driver.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
