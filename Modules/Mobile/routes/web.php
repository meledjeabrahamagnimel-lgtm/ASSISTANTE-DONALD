<?php

use Illuminate\Support\Facades\Route;
use Modules\Mobile\Http\Controllers\TelechargementController;
use Modules\Mobile\Http\Controllers\VersionsController;

/*
| Téléchargement public de l'application Android.
*/
Route::get('/application', [TelechargementController::class, 'page'])->name('mobile.telecharger');
Route::get('/application/android', [TelechargementController::class, 'fichier'])->middleware('throttle:20,1')->name('mobile.telecharger.fichier');

/*
| Super administration (même protection que le reste de la console).
*/
Route::middleware(['reserve-admin', 'double-auth', 'confirmation:30'])
    ->prefix(config('core.chemins.administration', 'console-dck').'/application-mobile')->name('mobile.versions.')->group(function () {
        Route::get('/', [VersionsController::class, 'index'])->name('index');
        Route::post('/', [VersionsController::class, 'store'])->middleware('throttle:10,1')->name('store');
        Route::post('/{version}/basculer', [VersionsController::class, 'basculer'])->name('basculer');
        Route::delete('/{version}', [VersionsController::class, 'destroy'])->name('destroy');
        Route::delete('/appareils/{jeton}', [VersionsController::class, 'revoquer'])->name('appareils.revoquer');
    });
