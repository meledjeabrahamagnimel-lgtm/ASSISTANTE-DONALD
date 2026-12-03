<?php

use Illuminate\Support\Facades\Route;
use Modules\Administration\Http\Controllers\ConnexionsController;
use Modules\Administration\Http\Controllers\JournalController;
use Modules\Administration\Http\Controllers\TableauDeBordController;
use Modules\Administration\Http\Controllers\UtilisateursController;

/*
| Espace super administrateur : rôle, double authentification active et
| confirmation renforcée de moins de 30 minutes.
*/
Route::middleware(['auth', 'can:administrer', 'double-auth', 'confirmation:30'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', TableauDeBordController::class)->name('index');

        Route::get('/connexions', [ConnexionsController::class, 'index'])->name('connexions.index');
        Route::put('/connexions/{service}', [ConnexionsController::class, 'update'])->middleware('throttle:20,1')->name('connexions.update');

        Route::get('/utilisateurs', [UtilisateursController::class, 'index'])->name('utilisateurs.index');
        Route::post('/utilisateurs', [UtilisateursController::class, 'store'])->name('utilisateurs.store');
        Route::put('/utilisateurs/{utilisateur}', [UtilisateursController::class, 'update'])->name('utilisateurs.update');
        Route::delete('/utilisateurs/{utilisateur}/double-auth', [UtilisateursController::class, 'reinitialiserDoubleAuth'])->name('utilisateurs.double-auth');

        Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
        Route::post('/journal/verifier', [JournalController::class, 'verifier'])->name('journal.verifier');
    });
