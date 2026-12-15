<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T04 — Annuaire et recherche d'artisans (Dépend de T01)
|--------------------------------------------------------------------------
| Exemple de route attendue par le layout et la page d'accueil :
|
| Route::get('/artisans', [DirectoryController::class, 'index'])->name('directory.index');
|
| Contrôleur suggéré : App\Http\Controllers\DirectoryController
| Vues suggérées     : resources/views/directory/index.blade.php
|                      (réutiliser @extends('layouts.app') et <x-artisan-card>)
*/
