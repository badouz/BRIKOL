<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T02 — Comptes, rôles et profils
|--------------------------------------------------------------------------
| Routes de base actives pour connexion/inscription et espace utilisateur.
| À compléter par l'étudiant T02 :
| - Parcours d'inscription artisan (statut "pending", rôle "artisan")
| - Gestion du profil artisan / personnel (ex: artisan.profile.edit)
| - Protection serveur des routes selon les rôles (client, artisan, admin)
*/

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/espace-utilisateur', fn () => view('user.dashboard'))
    ->middleware(['auth', 'role:user,client'])
    ->name('user.dashboard');
