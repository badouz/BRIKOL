<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategorieController;


/*
|--------------------------------------------------------------------------
| Routes communes BRIKOL
|--------------------------------------------------------------------------
| Ne modifiez pas ce fichier pour les missions T02 à T12 :
| chaque mission dispose de son propre fichier dans routes/tasks/.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('categories', CategoryController::class)->only(['index', 'show']);

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/admin', fn () => view('admin.dashboard'))->middleware(['auth', 'role:admin'])->name('admin.dashboard');
Route::get('/espace-utilisateur', fn () => view('user.dashboard'))->middleware(['auth', 'role:user'])->name('user.dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategorieController::class)->parameters(['categories' => 'categorie']);
    Route::post('categories/{categorie}/toggle', [CategorieController::class, 'toggle'])
        ->name('categories.toggle');
});
foreach (glob(__DIR__.'/tasks/*.php') as $taskRoutes) {
    require $taskRoutes;
}
