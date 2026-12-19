<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientBookingController;

Route::middleware(['auth', 'role:user,client'])
    ->group(function () {

        Route::get('/mes-reservations',
            [ClientBookingController::class, 'index']
        )->name('bookings.index');

        Route::get('/artisans/{artisan}/reserver',
            [ClientBookingController::class, 'create']
        )->name('bookings.create');

        Route::post('/artisans/{artisan}/reserver',
            [ClientBookingController::class, 'store']
        )->name('bookings.store');

        Route::get('/mes-reservations/{booking}',
            [ClientBookingController::class, 'show']
        )->name('bookings.show');

    });