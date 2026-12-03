<?php

use Illuminate\Support\Facades\Route;
use Modules\AssistanteDonald\Http\Controllers\AssistanteDonaldController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('assistantedonalds', AssistanteDonaldController::class)->names('assistantedonald');
});
