<?php

use Illuminate\Support\Facades\Route;
use Modules\Messages\Http\Controllers\EnvoisController;

Route::middleware(['auth', 'can:gerer-envois'])->prefix('envois')->name('messages.')->group(function () {
    Route::get('/', [EnvoisController::class, 'index'])->name('index');
    Route::post('/{envoi}/valider', [EnvoisController::class, 'valider'])->middleware('throttle:20,1')->name('valider');
    Route::post('/{envoi}/refuser', [EnvoisController::class, 'refuser'])->name('refuser');
});
