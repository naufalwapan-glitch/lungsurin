<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Gate::define('admin', fn($u) => $u->role === 'admin');
        Gate::define('manage', fn($u, $item) => $u->id === $item->user_id || $u->role === 'admin');
    }
}
