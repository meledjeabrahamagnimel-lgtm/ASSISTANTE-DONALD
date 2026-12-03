<?php

use Illuminate\Support\Facades\Route;
use Modules\AssistanteDonald\Http\Controllers\AssistanteDonaldController;

Route::resource('assistantedonalds', AssistanteDonaldController::class)->names('assistantedonald');
