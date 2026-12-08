<?php

namespace App\Providers;

<<<<<<< HEAD
=======
use App\Models\User;
use Illuminate\Support\Facades\Gate;
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
<<<<<<< HEAD
=======
    /**
     * Register any application services.
     */
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    public function register(): void
    {
        //
    }

<<<<<<< HEAD
    public function boot(): void
    {
        //
=======
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Admin & petugas boleh menambah / mengubah data armada
        Gate::define('kelola-armada', fn (User $user) => $user->hasRole(User::ROLE_ADMIN, User::ROLE_PETUGAS));

        // Hanya admin yang boleh menghapus data armada
        Gate::define('hapus-armada', fn (User $user) => $user->isAdmin());
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    }
}
