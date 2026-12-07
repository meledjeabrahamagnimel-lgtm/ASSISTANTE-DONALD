<?php

use Illuminate\Support\Facades\Route;
use Modules\Administration\Http\Controllers\CoffreController;
use Modules\Administration\Http\Controllers\ConnexionsController;
use Modules\Administration\Http\Controllers\FonctionnalitesController;
use Modules\Administration\Http\Controllers\JournalController;
use Modules\Administration\Http\Controllers\JournalTechniqueController;
use Modules\Administration\Http\Controllers\PerformancesController;
use Modules\Administration\Http\Controllers\TableauDeBordController;
use Modules\Administration\Http\Controllers\UtilisateursController;

/*
| Espace super administrateur, sous un chemin non standard (core.chemins) :
| invisible (404) pour tout autre visiteur, puis confirmation du mot de passe
| (et du code de double authentification s’il est activé) de moins de 30 minutes.
*/
Route::middleware(['reserve-admin', 'confirmation:30'])
    ->prefix(config('core.chemins.administration', 'console-dck'))->name('admin.')->group(function () {
        Route::get('/', TableauDeBordController::class)->name('index');

        Route::get('/connexions', [ConnexionsController::class, 'index'])->name('connexions.index');
        Route::put('/connexions/{service}', [ConnexionsController::class, 'update'])->middleware('throttle:20,1')->name('connexions.update');

        Route::get('/coffre', [CoffreController::class, 'index'])->name('coffre.index');
        Route::post('/coffre', [CoffreController::class, 'store'])->middleware('throttle:20,1')->name('coffre.store');
        Route::delete('/coffre/{cle}', [CoffreController::class, 'destroy'])->name('coffre.destroy');

        Route::get('/utilisateurs', [UtilisateursController::class, 'index'])->name('utilisateurs.index');
        Route::post('/utilisateurs', [UtilisateursController::class, 'store'])->name('utilisateurs.store');
        Route::put('/utilisateurs/{utilisateur}', [UtilisateursController::class, 'update'])->name('utilisateurs.update');
        Route::delete('/utilisateurs/{utilisateur}/double-auth', [UtilisateursController::class, 'reinitialiserDoubleAuth'])->name('utilisateurs.double-auth');

        Route::get('/fonctionnalites', [FonctionnalitesController::class, 'index'])->name('fonctionnalites.index');
        Route::post('/fonctionnalites/{nom}', [FonctionnalitesController::class, 'basculer'])->middleware('throttle:20,1')->name('fonctionnalites.basculer');

        Route::get('/temps-de-reponse', PerformancesController::class)->name('performances.index');
        Route::get('/journal-technique', JournalTechniqueController::class)->name('logs.index');

        Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
        Route::post('/journal/verifier', [JournalController::class, 'verifier'])->name('journal.verifier');
    });
