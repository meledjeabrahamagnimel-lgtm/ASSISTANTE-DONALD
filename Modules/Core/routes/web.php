<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\AujourdhuiController;
use Modules\Core\Http\Controllers\AuthController;
use Modules\Core\Http\Controllers\MotDePasseController;
use Modules\Core\Http\Controllers\NotificationsController;
use Modules\Core\Http\Controllers\ReglagesController;

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'formulaire'])->name('login');
    Route::post('/connexion', [AuthController::class, 'connexion'])->middleware('throttle:6,1')->name('core.connexion');
    Route::get('/mot-de-passe-oublie', [MotDePasseController::class, 'demande'])->name('core.mot-de-passe.demande');
    Route::post('/mot-de-passe-oublie', [MotDePasseController::class, 'envoyerLien'])->middleware('throttle:3,10')->name('core.mot-de-passe.envoyer');
    Route::get('/reinitialiser/{token}', [MotDePasseController::class, 'formulaire'])->name('password.reset');
    Route::post('/reinitialiser', [MotDePasseController::class, 'reinitialiser'])->middleware('throttle:5,10')->name('core.mot-de-passe.reinitialiser');
});

Route::view('/hors-ligne', 'core::pages.hors-ligne')->name('core.hors-ligne');

Route::middleware('auth')->group(function () {
    Route::get('/', AujourdhuiController::class)->name('core.aujourdhui');
    Route::post('/deconnexion', [AuthController::class, 'deconnexion'])->name('core.deconnexion');
    Route::get('/reglages', [ReglagesController::class, 'index'])->name('core.reglages');
    Route::put('/reglages', [ReglagesController::class, 'update'])->name('core.reglages.update');
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('core.notifications');
    Route::post('/notifications/lues', [NotificationsController::class, 'toutLu'])->name('core.notifications.lues');
});
