@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Banner Showroom Mobil di Atas Sapaan --}}
<div class="hero-banner">
    <img src="{{ asset('image/hero-showroom.jpg') }}" alt="Showroom Armada Pinjamin">
</div>

<div class="page-header">
    <div>
        <h1 class="page-title">{{ $salam }}, {{ auth()->user()->name }}</h1>
        <p class="page-subtitle">Waktu akses {{ $waktuAkses }} WIB</p>
    </div>

    <div class="header-actions">
        <a href="{{ route('booking.index') }}" class="btn btn-secondary">Pemesanan Sewa</a>
        @if (auth()->user()->bisaKelola())
            <a href="{{ route('armada.create') }}" class="btn btn-primary">+ Tambah Armada</a>
        @endif
    </div>
</div>

{{-- 4 Kartu KPI Kotak & Center dengan Angka Highlight Besar --}}
<section class="kpi-row">
    <a href="{{ route('armada.index') }}" class="kpi-card">
        <div class="kpi-label">Armada Kendaraan</div>
        <div class="kpi-value">{{ $totalArmada }}</div>
        <div class="kpi-unit">Unit Terdaftar</div>
        <span class="badge badge-emerald">{{ $armadaTersedia }} Tersedia &bull; {{ $armadaDisewa }} Disewa</span>
    </a>

    <a href="{{ route('paket.index') }}" class="kpi-card">
        <div class="kpi-label">Paket Rental</div>
        <div class="kpi-value">{{ $totalPaket }}</div>
        <div class="kpi-unit">Pilihan Paket</div>
        <span class="badge badge-indigo">{{ $paketAktif }} Paket Aktif</span>
    </a>

    <a href="{{ route('sopir.index') }}" class="kpi-card">
        <div class="kpi-label">Driver Profesional</div>
        <div class="kpi-value">{{ $totalSopir }}</div>
        <div class="kpi-unit">Pengemudi</div>
        <span class="badge badge-indigo">{{ $sopirSiaga }} Siaga &bull; {{ $sopirMengemudi }} Tugas</span>
    </a>

    <a href="{{ route('bengkel.index') }}" class="kpi-card">
        <div class="kpi-label">Bengkel Mitra</div>
        <div class="kpi-value">{{ $bengkelAktif }}</div>
        <div class="kpi-unit">Mitra Aktif</div>
        <span class="badge badge-amber">{{ $bookingPending }} Booking Pending</span>
    </a>
</section>

{{-- Aksi Cepat Full-Width --}}
<section class="card card-pad" style="margin-bottom:20px;">
    <div class="quick-actions-grid">
        <a href="{{ route('armada.index') }}" class="quick-action-btn">
            <span class="telemetry-dot dot-indigo"></span>
            <span>Armada Kendaraan</span>
        </a>
        <a href="{{ route('paket.index') }}" class="quick-action-btn">
            <span class="telemetry-dot dot-cyan"></span>
            <span>Paket Rental</span>
        </a>
        <a href="{{ route('sopir.index') }}" class="quick-action-btn">
            <span class="telemetry-dot dot-emerald"></span>
            <span>Driver / Pengemudi</span>
        </a>
        <a href="{{ route('bengkel.booking.index') }}" class="quick-action-btn">
            <span class="telemetry-dot dot-amber"></span>
            <span>Booking Servis Bengkel</span>
        </a>
    </div>
</section>

{{-- Grid 2 Kolom Seimbang Penuh Sampai Bawah --}}
<div class="dashboard-grid">
    <div class="stack-col">
        {{-- Antrean Status Prioritas --}}
        <section class="card card-pad">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Antrean Status Prioritas</h2>
                    <p class="card-desc">Pemesanan menunggu persetujuan &amp; driver nonaktif</p>
                </div>
                <a href="{{ route('booking.index') }}" style="font-size:12.5px;font-weight:700;color:var(--burgundy);">Lihat semua</a>
            </div>

            <div class="alert-list">
                @forelse ($alerts as $alert)
                    <a href="{{ $alert['url'] }}" class="hover-row level-{{ $alert['level'] }}">
                        <div class="hover-row-left">
                            <div class="avatar-sm">
                                <img src="{{ $alert['foto'] }}" alt="{{ $alert['title'] }}">
                            </div>
                            <span class="hover-row-title">{{ $alert['title'] }}</span>
                        </div>
                        <div class="hover-row-right">
                            <span class="badge {{ $alert['level'] == 'info' ? 'badge-indigo' : 'badge-amber' }}">{{ $alert['tag'] }}</span>
                            <span style="color:var(--ink-muted);font-weight:700;">&rsaquo;</span>
                        </div>

                        <div class="hover-card">
                            <div class="hover-card-title">{{ $alert['title'] }}</div>
                            <div class="hover-card-text">{{ $alert['detail'] }}</div>
                            <div class="hover-card-foot">Klik untuk membuka halaman terkait</div>
                        </div>
                    </a>
                @empty
                    <div style="padding:18px;text-align:center;color:var(--ink-muted);font-size:13px;">
                        Tidak ada antrean prioritas saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Pemesanan Terbaru (Headline singkat + hover card detail) --}}
        <section class="card card-pad card-fill">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Pemesanan Sewa Terbaru</h2>
                </div>
                <a href="{{ route('booking.index') }}" class="btn btn-secondary btn-sm">Buka Booking</a>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;flex:1;justify-content:space-between;">
                @forelse ($recentBookings as $bk)
                    <a href="{{ route('booking.index') }}" class="hover-row">
                        <div class="hover-row-left">
                            <div class="avatar-sm">
                                <img src="{{ $bk->user ? $bk->user->fotoUrl() : asset('image/avatars/avatar-1.jpg') }}" alt="Pemesan">
                            </div>
                            <span class="hover-row-title">{{ $bk->armada ? $bk->armada->unit : '-' }}</span>
                        </div>
                        <div class="hover-row-right">
                            @if ($bk->status == 'approved')
                                <span class="badge badge-emerald">Approved</span>
                            @elseif ($bk->status == 'pending')
                                <span class="badge badge-amber">Pending</span>
                            @else
                                <span class="badge badge-rose">{{ ucfirst($bk->status) }}</span>
                            @endif
                            <span style="color:var(--ink-muted);font-weight:700;">&rsaquo;</span>
                        </div>

                        <div class="hover-card">
                            <div class="hover-card-title">{{ $bk->armada ? $bk->armada->unit : '-' }}</div>
                            <div class="hover-card-text">
                                Pemesan: {{ $bk->user ? $bk->user->name : '-' }}<br>
                                Periode: {{ $bk->tanggal_mulai }} s/d {{ $bk->tanggal_selesai }}<br>
                                Total: <strong>Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</strong>
                            </div>
                            <div class="hover-card-foot">Klik untuk kelola pemesanan</div>
                        </div>
                    </a>
                @empty
                    <div style="text-align:center;color:var(--ink-muted);padding:16px;">Belum ada pemesanan.</div>
                @endforelse
            </div>
        </section>
    </div>

    <div class="stack-col">
        {{-- Grafik Ringkasan Operasional --}}
        <section class="card card-pad">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Ringkasan Data Operasional</h2>
                    <p class="card-desc">Estimasi sewa aktif Rp {{ number_format($estimasiPendapatanHarian, 0, ',', '.') }}/hari</p>
                </div>
            </div>

            @php
                $maxVal = max(1, $totalArmada, $totalPaket, $totalSopir, $totalBengkel);
                $bars = [
                    ['label' => 'Armada', 'val' => $totalArmada, 'color' => 'emerald'],
                    ['label' => 'Paket', 'val' => $totalPaket, 'color' => 'cyan'],
                    ['label' => 'Driver', 'val' => $totalSopir, 'color' => 'indigo'],
                    ['label' => 'Bengkel', 'val' => $totalBengkel, 'color' => 'amber'],
                ];
            @endphp

            <div class="chart-bars">
                @foreach ($bars as $b)
                    @php
                        $tinggi = round(($b['val'] / $maxVal) * 100);
                        if ($tinggi < 12) {
                            $tinggi = 12;
                        }
                    @endphp
                    <div class="bar-col">
                        <span class="bar-val">{{ $b['val'] }}</span>
                        <div class="bar-track">
                            <div class="bar-fill {{ $b['color'] }}" style="height: {{ $tinggi }}%;"></div>
                        </div>
                        <span class="bar-label">{{ $b['label'] }}</span>
                    </div>
                @endforeach
            </div>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid var(--border-hairline);">
                <div>
                    <div style="font-size:11.5px;font-weight:700;color:var(--ink-muted);text-transform:uppercase;margin-bottom:8px;">Tipe Armada</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @foreach ($armadaByTipe as $row)
                            <span class="spec-pill">{{ $row->tipe }}: <strong>{{ $row->total }}</strong></span>
                        @endforeach
                    </div>
                </div>
                <div>
                    <div style="font-size:11.5px;font-weight:700;color:var(--ink-muted);text-transform:uppercase;margin-bottom:8px;">Merk Armada</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @foreach ($armadaByMerk as $row)
                            <span class="spec-pill">{{ $row->merk }}: <strong>{{ $row->total }}</strong></span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Armada Terbaru (Mengisi penuh sampai bawah sejajar kolom kiri) --}}
        <section class="card card-pad card-fill">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Armada Kendaraan Terbaru</h2>
                </div>
                <a href="{{ route('armada.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;flex:1;justify-content:space-between;">
                @foreach ($recentArmada as $unit)
                    <a href="{{ route('armada.index', ['q' => $unit->plat]) }}" class="hover-row">
                        <div class="hover-row-left">
                            <div class="vehicle-thumb" style="width:56px;height:36px;">
                                <img src="{{ $unit->imageUrl() }}" alt="{{ $unit->unit }}">
                            </div>
                            <span class="hover-row-title">{{ $unit->unit }}</span>
                        </div>
                        <div class="hover-row-right">
                            <span class="badge {{ $unit->status == 'Tersedia' ? 'badge-emerald' : 'badge-indigo' }}">{{ $unit->status }}</span>
                            <span style="color:var(--ink-muted);font-weight:700;">&rsaquo;</span>
                        </div>

                        <div class="hover-card">
                            <div class="hover-card-title">{{ $unit->unit }} ({{ $unit->plat }})</div>
                            <div class="hover-card-text">
                                {{ $unit->merk }} &bull; {{ $unit->tipe }} &bull; Tahun {{ $unit->tahun }}<br>
                                Transmisi: {{ $unit->transmisi }}<br>
                                Tarif: <strong>Rp {{ number_format($unit->harga, 0, ',', '.') }} / hari</strong>
                            </div>
                            <div class="hover-card-foot">Klik untuk membuka detail armada</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
