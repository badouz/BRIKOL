<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtisanController;

/*
|--------------------------------------------------------------------------
| Routes communes BRIKOL
|--------------------------------------------------------------------------
| Ne modifiez pas ce fichier pour les missions T02 à T12 :
| chaque mission dispose de son propre fichier dans routes/tasks/.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('categories', CategoryController::class)->only(['index', 'show']);

foreach (glob(__DIR__.'/tasks/*.php') as $taskRoutes) {
    require $taskRoutes;
}
Route::get('/artisans', [ArtisanController::class, 'index'])
    ->name('artisans.index');