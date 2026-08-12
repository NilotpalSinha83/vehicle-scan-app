<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\VehicleScanController;
use Illuminate\Support\Facades\Route;

// ------------------------------------------------------------------
// Auth routes (public)
// ------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Demo login: only exposed when app.demo_login_enabled is true
    // (defaults to true; set to false in production via config/app.php or .env)
    if (config('app.demo_login_enabled', true)) {
        Route::post('/login/demo', [AuthController::class, 'demoLogin'])
            ->middleware('throttle:20,1') // basic abuse guard on the demo button
            ->name('login.demo');
    }
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ------------------------------------------------------------------
// App routes — only logged-in AND allow-listed users can reach these
// ------------------------------------------------------------------
Route::middleware(['auth', 'allowed'])->group(function () {
    Route::get('/vehicle-scans', [VehicleScanController::class, 'index'])->name('vehicle-scans.index');
    Route::get('/vehicle-scans/create', [VehicleScanController::class, 'create'])->name('vehicle-scans.create');
    Route::get('/vehicle-scans/{scan}', [VehicleScanController::class, 'show'])->name('vehicle-scans.show');

    Route::post('/vehicle-scans', [VehicleScanController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('vehicle-scans.store');

    Route::put('/vehicle-scans/{scan}', [VehicleScanController::class, 'update'])->name('vehicle-scans.update');
    Route::delete('/vehicle-scans/{scan}', [VehicleScanController::class, 'destroy'])->name('vehicle-scans.destroy');
});

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'vehicle-scans.index' : 'login');
});
