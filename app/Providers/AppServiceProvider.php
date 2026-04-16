<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Registrar rutas de la API con el middleware y prefijo /api
        Route::middleware(['api', 'web'])   // 'web' permite sesiones
             ->prefix('api')
             ->group(base_path('routes/api.php'));
    }
}
