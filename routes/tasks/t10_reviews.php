<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| T10 — Avis et modération (Dépend de T01, T05 et T06)
|--------------------------------------------------------------------------
| Exemples de routes attendues :
| - Client : POST /mes-reservations/{booking}/avis (auth, role:user,client) -> reviews.store
| - Admin  : GET /admin/avis (auth, role:admin) -> admin.reviews.index
|            POST /admin/avis/{review}/toggle-visibility -> admin.reviews.toggle
|
| Règle importante : autoriser un avis uniquement sur une réservation "completed"
| appartenant au client connecté.
*/
