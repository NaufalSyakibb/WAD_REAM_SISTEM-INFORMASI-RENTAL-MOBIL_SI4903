@extends('layouts.app')

@section('title', 'Manajemen Akun Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Akun Pengguna</h1>
    </div>

    <div class="header-actions">
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah Akun</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:48px;">No</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role Akses</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td class="mono" style="color:var(--ink-muted);">{{ $loop->iteration }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="avatar-sm">
                                    <img src="{{ $u->fotoUrl() }}" alt="{{ $u->name }}">
                                </div>
                                <span style="font-weight:700;">{{ $u->name }}</span>
                                @if ($u->id == auth()->id())
                                    <span class="badge badge-neutral">Anda</span>
                                @endif
                            </div>
                        </td>
                        <td class="mono" style="font-size:13px;">{{ $u->email }}</td>
                        <td>
                            @if ($u->role == 'admin')
                                <span class="badge badge-indigo">Administrator</span>
                            @elseif ($u->role == 'petugas')
                                <span class="badge badge-cyan">Petugas</span>
                            @else
                                <span class="badge badge-emerald">Pelanggan</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;justify-content:flex-end;gap:6px;">
                                <a href="{{ route('users.edit', $u) }}" class="btn btn-secondary btn-sm">Edit</a>
                                @if ($u->id != auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" style="margin:0;" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
