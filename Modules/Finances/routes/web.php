<?php

use Illuminate\Support\Facades\Route;
use Modules\Finances\Http\Controllers\BudgetController;
use Modules\Finances\Http\Controllers\CoordonneesController;
use Modules\Finances\Http\Controllers\FinancesController;
use Modules\Finances\Http\Controllers\PaiementsController;

Route::middleware('auth')->prefix('finances')->name('finances.')->group(function () {
    Route::get('/', [FinancesController::class, 'index'])->name('index');
    Route::post('/mouvements', [FinancesController::class, 'storeMouvement'])->name('mouvements.store');
    Route::post('/mouvements/{mouvement}/valider', [FinancesController::class, 'valider'])->name('mouvements.valider');
    Route::delete('/mouvements/{mouvement}', [FinancesController::class, 'destroyMouvement'])->name('mouvements.destroy');
    Route::post('/transferts', [FinancesController::class, 'transfert'])->name('transferts.store');

    Route::get('/paiements', [PaiementsController::class, 'index'])->name('paiements.index');
    Route::post('/paiements', [PaiementsController::class, 'store'])->name('paiements.store');
    Route::post('/paiements/{paiement}/payer', [PaiementsController::class, 'payer'])->name('paiements.payer');
    Route::post('/paiements/{paiement}/basculer', [PaiementsController::class, 'basculer'])->name('paiements.basculer');

    Route::middleware('confirmation')->group(function () {
        Route::get('/comptes/{compte}/coordonnees', [CoordonneesController::class, 'edit'])->name('comptes.coordonnees');
        Route::put('/comptes/{compte}/coordonnees', [CoordonneesController::class, 'update'])->name('comptes.coordonnees.update');
    });

    Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
    Route::post('/budget', [BudgetController::class, 'store'])->name('budget.store');
});
