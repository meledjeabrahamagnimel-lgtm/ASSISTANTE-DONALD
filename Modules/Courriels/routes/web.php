<?php

use Illuminate\Support\Facades\Route;
use Modules\Courriels\Http\Controllers\CourrielsController;

Route::middleware(['auth', 'can:lire-courriels'])->prefix('courriels')->name('courriels.')->group(function () {
    Route::get('/', [CourrielsController::class, 'index'])->name('index');
    Route::post('/relever', [CourrielsController::class, 'relever'])->middleware('throttle:6,1')->name('relever');
    Route::post('/synthese', [CourrielsController::class, 'synthetiser'])->middleware('throttle:20,1')->name('synthese');
});
