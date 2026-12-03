<?php

use Illuminate\Support\Facades\Route;
use Modules\PlanDeMatch\Http\Controllers\PlanDeMatchController;

Route::middleware('auth')->prefix('plan-de-match')->name('plan.')->group(function () {
    Route::get('/', [PlanDeMatchController::class, 'index'])->name('index');
    Route::post('/objectifs', [PlanDeMatchController::class, 'storeObjectif'])->name('objectifs.store');
    Route::post('/projets', [PlanDeMatchController::class, 'storeProjet'])->name('projets.store');
    Route::put('/projets/{projet}', [PlanDeMatchController::class, 'updateProjet'])->name('projets.update');
    Route::post('/routines', [PlanDeMatchController::class, 'storeRoutine'])->name('routines.store');
    Route::put('/routines/{routine}', [PlanDeMatchController::class, 'updateRoutine'])->name('routines.update');
    Route::post('/routines/{routine}/pointer', [PlanDeMatchController::class, 'pointer'])->name('routines.pointer');
});
