<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T03 — Catégories dans l'administration
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::post('categories/{category}/toggle', [AdminCategoryController::class, 'toggle'])
            ->name('categories.toggle');
    });
