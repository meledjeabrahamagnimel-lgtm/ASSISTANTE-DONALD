<?php

use Illuminate\Support\Facades\Route;
use Modules\Rituels\Http\Controllers\RapportController;

Route::middleware('auth')->prefix('rapports')->name('rituels.')->group(function () {
    Route::get('/', [RapportController::class, 'index'])->name('index');
    Route::post('/', [RapportController::class, 'lancer'])->name('lancer');
    Route::get('/{rapport}', [RapportController::class, 'show'])->name('show');
});
