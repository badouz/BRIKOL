<?php

use App\Models\Artisan;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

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
    'categories_active' => Category::where('actif', 1)->count(),
    'users_total' => User::count(),
    'artisans_total' => DB::table('artisan_profiles')->count(),
    'artisans_pending' => DB::table('artisan_profiles')->where('est_verifie', 0)->count(),
];

            return view('admin.dashboard', compact('stats'));
        })->name('dashboard');
    });
