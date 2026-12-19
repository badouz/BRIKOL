<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtisanProfileController;
/*
|--------------------------------------------------------------------------
| T05 — Fiche artisan et services (Dépend de T01)
|--------------------------------------------------------------------------
| Exemple de route attendue par <x-artisan-card> et le layout artisan :
| (Placez la route dynamique après les routes statiques comme /artisans)
|
| Route::get('/artisans/{artisan}', [ArtisanProfileController::class, 'show'])->name('artisans.show');
|
| Contrôleur suggéré : App\Http\Controllers\ArtisanProfileController
| Vues suggérées     : resources/views/artisans/show.blade.php (@extends('layouts.app'))
| Règle importante   : Ne jamais afficher un artisan en attente comme validé.
*/
Route::get('/artisans/{artisan}', [ArtisanProfileController::class, 'show'])
    ->name('artisans.show');
