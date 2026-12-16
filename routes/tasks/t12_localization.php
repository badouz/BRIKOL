<?php

use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::get('/langue/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');