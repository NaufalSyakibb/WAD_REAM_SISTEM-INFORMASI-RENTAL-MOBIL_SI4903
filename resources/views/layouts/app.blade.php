<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Pinjamin</title>
    <link rel="stylesheet" href="{{ asset('css/rentfleet.css') }}">
</head>
<body>
<div class="app-shell">
    {{-- Navigasi Samping Kiri --}}
    <aside class="nav-rail" aria-label="Navigasi Utama">
        <a href="{{ route('dashboard') }}" class="rail-brand" title="Pinjamin">
            <img src="{{ asset('image/logo-pinjamin.png') }}" alt="Logo Pinjamin">
        </a>

        <nav class="rail-group">
            <a href="{{ route('dashboard') }}"
               class="rail-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
               data-tooltip="Dashboard">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2"/>
                </svg>
            </a>

            <a href="{{ route('armada.index') }}"
               class="rail-item {{ request()->routeIs('armada.*') ? 'is-active' : '' }}"
               data-tooltip="Armada Kendaraan">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 17h14M6 17l1.5-6.5A2 2 0 0 1 9.45 9h5.1a2 2 0 0 1 1.95 1.5L18 17"/>
                    <circle cx="7.5" cy="17.5" r="1.75"/>
                    <circle cx="16.5" cy="17.5" r="1.75"/>
                    <path d="M3 13h2m14 0h2"/>
                </svg>
            </a>

            <a href="{{ route('paket.index') }}"
               class="rail-item {{ request()->routeIs('paket.*') ? 'is-active' : '' }}"
               data-tooltip="Paket Rental">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                    <path d="m3.3 7 8.7 5 8.7-5"/>
                    <path d="M12 22V12"/>
                </svg>
            </a>

            <a href="{{ route('sopir.index') }}"
               class="rail-item {{ request()->routeIs('sopir.*') ? 'is-active' : '' }}"
               data-tooltip="Driver / Pengemudi">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </a>

            <a href="{{ route('bengkel.index') }}"
               class="rail-item {{ request()->routeIs('bengkel.*') ? 'is-active' : '' }}"
               data-tooltip="Bengkel Maintenance">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/>
                </svg>
            </a>

            <div class="rail-divider"></div>

            <a href="{{ route('booking.index') }}"
               class="rail-item {{ request()->routeIs('booking.*') ? 'is-active' : '' }}"
               data-tooltip="Pemesanan Sewa">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </a>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}"
                   class="rail-item {{ request()->routeIs('users.*') ? 'is-active' : '' }}"
                   data-tooltip="Manajemen Akun">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </a>
            @endif
        </nav>

        <div class="rail-spacer"></div>

        <div class="rail-group">
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="rail-item" data-tooltip="Keluar">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="app-main">
        <header class="topbar">
            <a href="{{ route('dashboard') }}" class="topbar-brand">
                <img src="{{ asset('image/logo-pinjamin.png') }}" alt="Logo Pinjamin" class="topbar-brand-logo">
                <span class="topbar-brand-name">Pinjamin</span>
            </a>

            <div class="topbar-right">
                @php
                    $searchAction = route('armada.index');
                    $searchPlaceholder = 'Cari unit, plat, merk...';
                    if (request()->routeIs('sopir.*')) {
                        $searchAction = route('sopir.index');
                        $searchPlaceholder = 'Cari driver, SIM, kontak...';
                    } elseif (request()->routeIs('paket.*')) {
                        $searchAction = route('paket.index');
                        $searchPlaceholder = 'Cari paket sewa...';
                    } elseif (request()->routeIs('bengkel.*')) {
                        $searchAction = route('bengkel.index');
                        $searchPlaceholder = 'Cari bengkel, layanan...';
                    }
                @endphp

                <form action="{{ $searchAction }}" method="GET" class="quick-search">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" id="globalSearchInput" name="q" value="{{ request('q') }}" placeholder="{{ $searchPlaceholder }}">
                    <kbd>⌘K</kbd>
                </form>

                <div class="user-chip">
                    <div class="user-avatar">
                        <img src="{{ auth()->user()->fotoUrl() }}" alt="{{ auth()->user()->name }}">
                    </div>
                    <div class="user-meta">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role">{{ auth()->user()->roleLabel() }}</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="page-body">
            @if (session('sukses'))
                <div class="flash-banner flash-success" role="status">
                    <span>{{ session('sukses') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:inherit;font-weight:700;">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="flash-banner flash-error" role="alert">
                    <div>
                        <strong>Periksa kembali input berikut:</strong>
                        <ul style="margin:4px 0 0 18px;padding:0;font-weight:500;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    document.addEventListener('keydown', function (e) {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            var input = document.getElementById('globalSearchInput');
            if (input) {
                input.focus();
            }
        }
    });
</script>
@stack('scripts')
</body>
</html>
