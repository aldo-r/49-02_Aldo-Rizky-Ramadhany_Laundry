<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeterjenController;
use App\Http\Controllers\Api\MesinController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\LayananController;
use App\Http\Controllers\Api\TarifController;

Route::name('api.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // --------------------------------------------------------------------------
    // Harus login (User & Admin) - Read Only
    // --------------------------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('deterjens', DeterjenController::class)->only(['index', 'show']);
        Route::apiResource('mesin', MesinController::class)->only(['index', 'show']);
        Route::apiResource('pelanggan', PelangganController::class)->only(['index', 'show']);
        Route::apiResource('layanan', LayananController::class)->only(['index', 'show']);

        Route::get('/layanan/{layanan}/tarif', [TarifController::class, 'index'])->name('tarif.index');
        Route::get('/tarif/{tarif}', [TarifController::class, 'show'])->name('tarif.show');
    });

    // --------------------------------------------------------------------------
    // Admin Only - CRUD
    // --------------------------------------------------------------------------
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::apiResource('deterjens', DeterjenController::class)->except(['index', 'show']);
        Route::apiResource('mesin', MesinController::class)->except(['index', 'show']);
        Route::apiResource('pelanggan', PelangganController::class)->except(['index', 'show']);
        Route::apiResource('layanan', LayananController::class)->except(['index', 'show']);

        Route::post('/layanan/{layanan}/tarif', [TarifController::class, 'store'])->name('tarif.store');
        Route::put('/tarif/{tarif}', [TarifController::class, 'update'])->name('tarif.update');
        Route::delete('/tarif/{tarif}', [TarifController::class, 'destroy'])->name('tarif.destroy');
    });
});