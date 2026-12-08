<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Pinjamin</title>
    <link rel="stylesheet" href="{{ asset('css/rentfleet.css') }}">
</head>
<body>
<div class="auth-page">
    <section class="auth-showcase">
        <div>
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:48px;height:48px;border-radius:14px;background:var(--ivory);padding:5px;display:flex;align-items:center;justify-content:center;">
                    <img src="{{ asset('image/logo-pinjamin.png') }}" alt="Logo Pinjamin" style="width:100%;height:100%;object-fit:contain;">
                </div>
                <div>
                    <div style="font-weight:800;font-size:20px;letter-spacing:-0.02em;color:var(--ivory);">Pinjamin</div>
                    <div style="font-size:12px;color:var(--blush);">Sistem Informasi Rental Mobil</div>
                </div>
            </div>

            <h1 style="font-size:34px;font-weight:800;letter-spacing:-0.03em;line-height:1.15;margin:40px 0 14px;color:var(--ivory);">
                Sewa Kendaraan Lebih Teratur Bersama Pinjamin.
            </h1>
            <p style="font-size:14.5px;color:var(--blush);max-width:460px;line-height:1.6;margin:0 0 28px;">
                Kelola armada kendaraan, paket sewa, driver profesional, dan jadwal perawatan bengkel dalam satu dashboard yang ringkas.
            </p>

            <div style="border-radius:16px;overflow:hidden;border:1px solid rgba(243, 213, 216, 0.25);height:210px;">
                <img src="{{ asset('image/hero-showroom.jpg') }}" alt="Armada Pinjamin" style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
        </div>

        <div style="font-size:12px;color:var(--blush);">
            &copy; {{ date('Y') }} Pinjamin &bull; Sistem Informasi Rental Mobil
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-box">
            <h2 style="margin:0;font-size:22px;font-weight:800;letter-spacing:-0.02em;color:var(--ink-primary);">Masuk ke Pinjamin</h2>
            <p style="margin:4px 0 20px;font-size:13.5px;color:var(--ink-secondary);">
                Gunakan akun Anda atau pilih akun demo di bawah ini.
            </p>

            @if (session('sukses'))
                <div class="flash-banner flash-success" style="margin-bottom:14px;padding:10px 12px;font-size:12.5px;">
                    {{ session('sukses') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="flash-banner flash-error" style="margin-bottom:14px;padding:10px 12px;font-size:12.5px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}" style="display:flex;flex-direction:column;gap:14px;">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="admin@rental.test" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>

                <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--ink-secondary);cursor:pointer;">
                    <input type="checkbox" name="remember" value="1">
                    Ingat sesi login saya
                </label>

                <button type="submit" class="btn btn-primary" style="width:100%;height:42px;font-size:14px;">
                    Masuk ke Dashboard
                </button>
            </form>

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border-hairline);">
                <div style="font-size:11.5px;font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:0.04em;">
                    Isi Cepat Akun Demo (password: password123)
                </div>
                <div class="demo-grid">
                    <button type="button" class="demo-btn" onclick="fillDemo('admin@rental.test', 'password123')">
                        <strong>Admin</strong>
                        <span>Full Akses</span>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('petugas@rental.test', 'password123')">
                        <strong>Petugas</strong>
                        <span>Tambah &amp; Edit</span>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('pelanggan@rental.test', 'password123')">
                        <strong>Pelanggan</strong>
                        <span>Lihat &amp; Pesan</span>
                    </button>
                </div>
            </div>

            <p style="text-align:center;margin:18px 0 0;font-size:13px;color:var(--ink-secondary);">
                Belum punya akun?
                <a href="{{ route('register') }}" style="font-weight:700;color:var(--burgundy);text-decoration:underline;">Daftar Pelanggan</a>
            </p>
        </div>
    </section>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
=======
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container auth-box">
        <h2>Login Rental Mobil</h2>

        @if(session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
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

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label class="check-label">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
            </div>

            <div class="button-container">
                <button type="submit">Login</button>
            </div>
        </form>

        <p class="auth-link">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </div>
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
</body>
</html>
