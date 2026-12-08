<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Pinjamin</title>
    <link rel="stylesheet" href="{{ asset('css/rentfleet.css') }}">
</head>
<body>
<div class="auth-page" style="grid-template-columns:1fr;">
    <section class="auth-panel">
        <div class="auth-box" style="max-width:450px;">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
                <img src="{{ asset('image/logo-pinjamin.png') }}" alt="Logo Pinjamin" style="width:40px;height:34px;object-fit:contain;">
                <span style="font-weight:800;font-size:18px;color:var(--burgundy);">Pinjamin</span>
            </div>

            <h2 style="margin:0;font-size:22px;font-weight:800;letter-spacing:-0.02em;">Buat Akun Pelanggan</h2>
            <p style="margin:4px 0 18px;font-size:13.5px;color:var(--ink-secondary);">
                Daftar untuk mulai menjelajahi armada dan melakukan pemesanan sewa.
            </p>

            @if ($errors->any())
                <div class="flash-banner flash-error" style="margin-bottom:14px;padding:10px 12px;font-size:12.5px;">
                    <ul style="margin:0 0 0 16px;padding:0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.proses') }}" style="display:flex;flex-direction:column;gap:14px;">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password (minimal 8 karakter)</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;height:42px;font-size:14px;">
                    Daftar Sekarang
                </button>
            </form>

            <p style="text-align:center;margin:18px 0 0;font-size:13px;color:var(--ink-secondary);">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="font-weight:700;color:var(--burgundy);text-decoration:underline;">Masuk di sini</a>
            </p>
        </div>
    </section>
</div>
=======
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi - Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container auth-box">
        <h2>Registrasi Akun</h2>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password (min. 8 karakter):</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div class="button-container">
                <button type="submit">Daftar</button>
            </div>
        </form>

        <p class="auth-link">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
</body>
</html>
