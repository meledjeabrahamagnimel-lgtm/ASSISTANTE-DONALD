<?php

use Illuminate\Support\Facades\Route;
use Modules\Assistant\Http\Controllers\AssistantController;

Route::middleware('auth')->prefix('donalde')->name('assistant.')->group(function () {
    Route::get('/', [AssistantController::class, 'index'])->name('index');
    Route::post('/messages', [AssistantController::class, 'envoyer'])->middleware('throttle:30,1')->name('envoyer');
    Route::post('/voix', [AssistantController::class, 'voix'])->middleware('throttle:60,1')->name('voix');
});
