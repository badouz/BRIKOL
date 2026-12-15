<?php

use App\Models\Artisan;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T08 — Tableau de bord et validation admin (Dépend de T01 et T02)
|--------------------------------------------------------------------------
| L'étudiant T08 enrichit ce fichier et le contrôleur AdminDashboardController /
| AdminArtisanController pour la modération des artisans (valider, suspendre,
| badge vérifié) et les indicateurs calculés depuis la base.
|
| Routes suggérées pour la barre latérale (layouts/admin.blade.php) :
| - admin.artisans.index (GET /admin/artisans)
| - admin.artisans.approve / suspend / verify
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            $stats = [
                'categories_total' => Category::count(),
                'categories_active' => Category::where('active', true)->count(),
                'users_total' => User::count(),
                'artisans_total' => Artisan::count(),
                'artisans_pending' => Artisan::where('validation_status', Artisan::STATUS_PENDING)->count(),
            ];

            return view('admin.dashboard', compact('stats'));
        })->name('dashboard');
    });
