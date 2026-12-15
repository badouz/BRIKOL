<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T09 — Ajout assisté et import CSV (Dépend de T01, T02 et T03)
|--------------------------------------------------------------------------
| Exemples de routes attendues par AuthController et layouts/admin.blade.php :
|
| Route::middleware(['auth', 'role:agent,admin'])
|     ->prefix('agent')
|     ->name('agent.')
|     ->group(function () {
|         Route::get('/artisans', [AgentArtisanController::class, 'index'])->name('artisans.index');
|         Route::get('/artisans/ajouter', [AgentArtisanController::class, 'create'])->name('artisans.create');
|         Route::post('/artisans', [AgentArtisanController::class, 'store'])->name('artisans.store');
|         Route::get('/import-csv', [AgentImportController::class, 'form'])->name('import.form');
|         Route::post('/import-csv/previsualiser', [AgentImportController::class, 'preview'])->name('import.preview');
|         Route::post('/import-csv/confirmer', [AgentImportController::class, 'confirm'])->name('import.confirm');
|     });
*/
