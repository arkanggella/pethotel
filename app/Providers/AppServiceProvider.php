<?php

namespace App\Providers;

use App\Http\Middleware\CheckRole;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Alias middleware "role" (dipakai di routes/web.php: role:admin)
        Route::aliasMiddleware('role', CheckRole::class);

        // Authorization: hanya admin yang boleh menghapus data (@can('admin') / Gate::authorize('admin'))
        Gate::define('admin', fn (User $user) => $user->isAdmin());
    }
}
