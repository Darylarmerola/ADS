<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // The admin route middleware uses this gate to protect admin pages.
        Gate::define('admin', fn ($user) => $user->role === 'admin');
    }
}
