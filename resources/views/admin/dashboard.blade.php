@extends('layouts.app')
@section('title', 'Administration')
@section('content')
<p class="eyebrow">Espace administration</p><h1>Bonjour, {{ auth()->user()->name }}</h1>
<p class="muted">La base de l’administration BRIKOL est prête. Vous pourrez ajouter ici les outils de gestion du site.</p>
<section class="grid"><article class="panel"><p class="eyebrow">Administration</p><h2>Tableau de bord</h2><p class="muted">Espace réservé aux comptes ayant le rôle administrateur.</p></article><article class="panel"><p class="eyebrow">Compte</p><h2>{{ auth()->user()->email }}</h2><p class="muted">Rôle : administrateur</p></article></section>
@endsection
