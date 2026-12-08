<?php

<<<<<<< HEAD
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\LogRequestMiddleware;
=======
use App\Http\Middleware\RoleMiddleware;
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
<<<<<<< HEAD
        api: __DIR__.'/../routes/api.php',
=======
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
<<<<<<< HEAD
        // Mendaftarkan alias middleware agar mudah dipakai di routes/web.php (Modul 4)
        $middleware->alias([
            'role' => EnsureUserRole::class,
            'log.request' => LogRequestMiddleware::class,
        ]);

        // Menambahkan After Middleware pencatat log untuk semua route web
        $middleware->web(append: [
            LogRequestMiddleware::class,
=======
        // Alias middleware untuk otorisasi berbasis role: role:admin,petugas
        $middleware->alias([
            'role' => RoleMiddleware::class,
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
