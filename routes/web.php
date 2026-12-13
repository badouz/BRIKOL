<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategorieController;

Route::get('/', fn () => view('home'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/admin', fn () => view('admin.dashboard'))->middleware(['auth', 'role:admin'])->name('admin.dashboard');
Route::get('/espace-utilisateur', fn () => view('user.dashboard'))->middleware(['auth', 'role:user'])->name('user.dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
    Route::post('categories/{categorie}/toggle', [CategorieController::class, 'toggle'])
        ->name('categories.toggle');
});