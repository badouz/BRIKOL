<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T06 — Demande de réservation client (Dépend de T01, T04 et T05)
|--------------------------------------------------------------------------
| Exemples de routes attendues par le layout client :
|
| Route::middleware(['auth', 'role:user,client'])->group(function () {
|     Route::get('/mes-reservations', [ClientBookingController::class, 'index'])->name('bookings.index');
|     Route::get('/artisans/{artisan}/reserver', [ClientBookingController::class, 'create'])->name('bookings.create');
|     Route::post('/artisans/{artisan}/reserver', [ClientBookingController::class, 'store'])->name('bookings.store');
|     Route::get('/mes-reservations/{booking}', [ClientBookingController::class, 'show'])->name('bookings.show');
| });
|
| Contrôleur suggéré : App\Http\Controllers\ClientBookingController
| Vues suggérées     : resources/views/bookings/*.blade.php (@extends('layouts.client'))
*/
