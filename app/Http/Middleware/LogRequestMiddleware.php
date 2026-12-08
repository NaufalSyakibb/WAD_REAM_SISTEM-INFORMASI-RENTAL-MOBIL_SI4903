<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

// After Middleware untuk mencatat log setiap request HTTP ke storage/logs/laravel.log (Modul 4)
class LogRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jalankan request ke Controller terlebih dahulu
        $response = $next($request);

        // Setelah selesai, catat informasi request ke file log
        $userId = null;
        if ($request->user()) {
            $userId = $request->user()->id;
        }

        Log::info('HTTP request processed', [
            'method' => $request->method(),
            'path' => '/' . ltrim($request->path(), '/'),
            'user_id' => $userId,
            'status' => $response->getStatusCode(),
            'waktu' => date('Y-m-d H:i:s'),
        ]);

        return $response;
    }
}
