<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Before Middleware untuk memeriksa hak akses (role) pengguna (Modul 4)
class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // 1. Jika belum login, arahkan ke halaman login
        if (!$user) {
            return redirect()->route('login');
        }

        // 2. Jika role user tidak ada di daftar role yang diizinkan, blokir dengan 403
        if (!in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses ditolak. Role Anda tidak memiliki izin.',
                ], 403);
            }

            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        // 3. Lolos pemeriksaan, lanjut ke Controller
        return $next($request);
    }
}
