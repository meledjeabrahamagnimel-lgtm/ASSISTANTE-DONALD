<?php

use Illuminate\Support\Facades\Route;
use Modules\Tiers\Http\Controllers\CoordonneesTiersController;
use Modules\Tiers\Http\Controllers\TiersController;

Route::middleware('auth')->name('tiers.')->group(function () {
    Route::get('/clients', [TiersController::class, 'clients'])->name('clients');
    Route::get('/fournisseurs', [TiersController::class, 'fournisseurs'])->name('fournisseurs');

    Route::prefix('tiers')->group(function () {
        Route::get('/', [TiersController::class, 'index'])->name('index');
        Route::get('/nouveau', [TiersController::class, 'create'])->name('create');
        Route::post('/', [TiersController::class, 'store'])->name('store');
        Route::get('/{tiers}', [TiersController::class, 'show'])->name('show');
        Route::get('/{tiers}/modifier', [TiersController::class, 'edit'])->name('edit');
        Route::put('/{tiers}', [TiersController::class, 'update'])->name('update');
        Route::delete('/{tiers}', [TiersController::class, 'destroy'])->name('destroy');
        Route::post('/{tiers}/interactions', [TiersController::class, 'noterInteraction'])->name('interactions.store');

        Route::middleware('confirmation')->group(function () {
            Route::get('/{tiers}/coordonnees', [CoordonneesTiersController::class, 'edit'])->name('coordonnees');
            Route::put('/{tiers}/coordonnees', [CoordonneesTiersController::class, 'update'])->name('coordonnees.update');
        });
    });
});
