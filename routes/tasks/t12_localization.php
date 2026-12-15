<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T12 — Interface français / arabe et RTL (Tâche complémentaire)
|--------------------------------------------------------------------------
| Le layout principal (resources/views/layouts/app.blade.php) gère déjà
| automatiquement <html lang="..." dir="rtl|ltr"> selon app()->getLocale().
|
| Route attendue par la barre de navigation :
| Route::get('/langue/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
|
| Fichiers de langue de départ créés dans : lang/fr/brikol.php et lang/ar/brikol.php
*/
