<?php

namespace App\Modules\Authentification\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AuthentificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Migrations');

        Route::middleware('api')
            ->prefix('api/v1/auth')
            ->group(__DIR__ . '/../Routes/api.php');
    }
}
