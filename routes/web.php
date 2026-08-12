<?php

use App\Http\Controllers\CitizenPortalController;
use App\Http\Controllers\GuardianConsoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'citizen'])->group(function () {
    Route::get('/portal', [CitizenPortalController::class, 'index'])
        ->name('portal');

    Route::post('/portal/upload', [CitizenPortalController::class, 'store'])
        ->name('portal.upload');
});

Route::middleware(['auth', 'guardian'])
    ->prefix('guardian')
    ->group(function () {
        Route::get('/', [GuardianConsoleController::class, 'index'])
            ->name('guardian.dashboard');
    });

require __DIR__.'/auth.php';