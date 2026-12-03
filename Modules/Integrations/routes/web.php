<?php

use Illuminate\Support\Facades\Route;
use Modules\Integrations\Http\Controllers\ConnexionsController;

Route::middleware('auth')->get('/connexions', ConnexionsController::class)->name('integrations.connexions');
