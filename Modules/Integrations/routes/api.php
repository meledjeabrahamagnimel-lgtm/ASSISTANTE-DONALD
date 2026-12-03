<?php

use Illuminate\Support\Facades\Route;
use Modules\Integrations\Http\Controllers\WhatsAppController;

Route::prefix('webhooks/whatsapp')->name('whatsapp.')->middleware('throttle:120,1')->group(function () {
    Route::get('/', [WhatsAppController::class, 'verifier'])->name('verifier');
    Route::post('/', [WhatsAppController::class, 'recevoir'])->name('recevoir');
});
