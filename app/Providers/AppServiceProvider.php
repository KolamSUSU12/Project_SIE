<?php

namespace App\Providers;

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
        Gate::define('superadmin', function ($user) {
            return $user?->role === 'superadmin' || $user?->role === 'owner';
        });

        Gate::define('admin', function ($user) {
            return $user?->role === 'admin' || $user?->role === 'owner';
        });

        Gate::define('pimpinan', function ($user) {
            return $user?->role === 'pimpinan' || $user?->role === 'owner';
        });
    }
}
