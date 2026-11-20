<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container auth-box" style="text-align:center;">
        <h2>403 - Akses Ditolak</h2>
        <p style="margin-bottom:20px;">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
        <a href="{{ route('armada.index') }}" class="btn-batal" style="margin-left:0;">Kembali ke Daftar Armada</a>
    </div>
</body>
</html>
