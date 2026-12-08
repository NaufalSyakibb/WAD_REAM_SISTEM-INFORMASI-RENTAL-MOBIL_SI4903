@extends('layouts.app')

@section('title', 'Tambah Akun Pengguna')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('users.index') }}">Manajemen Akun</a>
            <span>/</span>
            <span>Tambah Akun</span>
        </div>
        <h1 class="page-title">Tambah Akun Pengguna</h1>
        <p class="page-subtitle">Buat akun baru dan tentukan role hak aksesnya.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<div class="card card-pad form-shell">
    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password (min. 8 karakter)</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Role Akses</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="pelanggan" {{ old('role', 'pelanggan') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas Operasional</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border-hairline);">
            <button type="submit" class="btn btn-lime">Simpan Akun</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
