<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // READ: Menampilkan seluruh akun pengguna (khusus Admin, integrasi modul Wafii)
    public function index()
    {
        $users = User::orderBy('id', 'asc')->get();

        return view('users.index', compact('users'));
    }

    // CREATE: Menampilkan form tambah akun baru
    public function create()
    {
        return view('users.create');
    }

    // STORE: Menyimpan akun baru beserta role-nya
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,petugas,pelanggan',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        return redirect()->route('users.index')
            ->with('sukses', 'Akun "' . $user->name . '" berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form edit akun pengguna
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // UPDATE: Memperbarui nama, email, role, dan password (opsional)
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,petugas,pelanggan',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('sukses', 'Akun "' . $user->name . '" berhasil diperbarui.');
    }

    // DESTROY: Menghapus akun (tidak boleh menghapus akun yang sedang login)
    public function destroy(User $user)
    {
        if ($user->id == Auth::id()) {
            return back()->withErrors([
                'user' => 'Akun yang sedang Anda gunakan tidak dapat dihapus.',
            ]);
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('sukses', 'Akun "' . $nama . '" berhasil dihapus.');
    }
}
