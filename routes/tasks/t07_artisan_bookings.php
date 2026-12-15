<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T07 — Gestion des demandes par l'artisan (Dépend de T01 et T06)
|--------------------------------------------------------------------------
| Exemples de routes attendues par AuthController et layouts/artisan.blade.php :
|
| Route::middleware(['auth', 'role:artisan'])
|     ->prefix('artisan')
|     ->name('artisan.')
|     ->group(function () {
|         Route::get('/', [ArtisanDashboardController::class, 'index'])->name('dashboard');
|         Route::get('/demandes', [ArtisanBookingController::class, 'index'])->name('bookings.index');
|         // Actions : accepter, refuser, proposer un autre créneau, terminer
|     });
|
| Vues suggérées : resources/views/artisan/*.blade.php (@extends('layouts.artisan'))
*/
