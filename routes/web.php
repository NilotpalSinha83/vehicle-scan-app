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
