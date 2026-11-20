<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Admin & petugas boleh menambah / mengubah data armada
        Gate::define('kelola-armada', fn (User $user) => $user->hasRole(User::ROLE_ADMIN, User::ROLE_PETUGAS));

        // Hanya admin yang boleh menghapus data armada
        Gate::define('hapus-armada', fn (User $user) => $user->isAdmin());
    }
}
