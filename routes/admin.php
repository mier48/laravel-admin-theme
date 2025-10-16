<?php

use Illuminate\Support\Facades\Route;
use Mier48\LaravelAdminTheme\Http\Controllers\DashboardController;

$prefix = config('admin-theme.route_prefix', 'admin');
$middleware = config('admin-theme.middleware', ['web', 'auth']);

Route::prefix($prefix)
    ->middleware($middleware)
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        // Las rutas de recursos se registrarán automáticamente
        // desde los controladores definidos en la aplicación
    });
