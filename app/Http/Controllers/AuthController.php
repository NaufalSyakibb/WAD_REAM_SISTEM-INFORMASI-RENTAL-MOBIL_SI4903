<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
<<<<<<< HEAD
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
=======
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    public function showLogin()
    {
        return view('auth.login');
    }

<<<<<<< HEAD
    // Memproses login pengguna
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak sesuai.'])
            ->onlyInput('email');
    }

    // Menampilkan halaman registrasi akun pelanggan
=======
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Cegah session fixation
            $request->session()->regenerate();

            return redirect()->intended(route('armada.index'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    public function showRegister()
    {
        return view('auth.register');
    }

<<<<<<< HEAD
    // Memproses pendaftaran akun baru (role otomatis 'pelanggan')
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = User::ROLE_PELANGGAN; // Role ditetapkan di server agar aman
=======
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Role tidak diambil dari input: akun baru selalu "pelanggan".
        $user = new User($data);
        $user->role = User::ROLE_PELANGGAN;
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

<<<<<<< HEAD
        return redirect()->route('dashboard')
            ->with('sukses', 'Registrasi berhasil. Selamat datang, ' . $user->name . '!');
    }

    // Memproses logout pengguna
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('sukses', 'Anda telah keluar dari sesi.');
=======
        return redirect()->route('armada.index')
            ->with('sukses', 'Registrasi berhasil. Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Anda telah logout.');
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    }
}
