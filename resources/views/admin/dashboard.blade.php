@extends('layouts.admin')
@section('title', 'Administration')
@section('workspace')

<div class="dashboard-title" style="margin-bottom:22px">
    <div>
        <p class="eyebrow">Espace administration</p>
        <h1>Bonjour, {{ auth()->user()->name }}</h1>
        <p class="muted">Un aperçu clair de l'activité de votre plateforme.</p>
    </div>
    <a class="button" href="{{ route('home') }}">Voir le site →</a>
</div>

<section class="admin-band">
    <p class="eyebrow">BRIKOL · Back-office</p>
    <h2>Bienvenue dans votre espace de gestion</h2>
    <p>Cette base est prête à accueillir les outils de gestion des artisans, des catégories et des réservations.</p>
</section>

<section class="grid">
    <article class="stat-card">
        <span class="eyebrow">Espace</span>
        <strong>Administration</strong>
        <p class="muted">Gestion réservée aux comptes administrateurs.</p>
    </article>
    <article class="stat-card">
        <span class="eyebrow">Compte connecté</span>
        <strong>{{ auth()->user()->name }}</strong>
        <p class="muted">{{ auth()->user()->email }}</p>
    </article>
    <article class="stat-card">
        <span class="eyebrow">Prochaine étape</span>
        <strong>Gérer le catalogue</strong>
        <p class="muted">Les fonctions métier seront ajoutées progressivement.</p>
        <br>
        <a class="button" href="{{ route('admin.categories.index') }}" style="display:inline-block; margin-top:10px;">Gérer les Catégories →</a>
    </article>
</section>
@endsection