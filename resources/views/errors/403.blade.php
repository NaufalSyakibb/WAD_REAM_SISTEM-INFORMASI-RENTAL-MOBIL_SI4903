<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — Pinjamin</title>
    <link rel="stylesheet" href="{{ asset('css/rentfleet.css') }}">
</head>
<body>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;">
    <div class="card card-pad" style="max-width:440px;width:100%;text-align:center;padding:34px 28px;">
        <span class="badge badge-rose mono" style="margin-bottom:12px;">HTTP 403</span>
        <h1 style="margin:0;font-size:22px;font-weight:800;">Akses Tidak Diizinkan</h1>
        <p style="color:var(--ink-secondary);font-size:13.5px;margin:8px 0 22px;">
            {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki izin untuk mengakses halaman atau tindakan ini.' }}
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-lime">Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
