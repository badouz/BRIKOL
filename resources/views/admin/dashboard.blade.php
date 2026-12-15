@extends('layouts.admin')
@section('title', 'Administration')
@section('workspace')
<div class="dashboard-title" style="margin-bottom:22px">
    <div>
        <p class="eyebrow">Espace administration</p>
        <h1>Bonjour, {{ auth()->user()->name }}</h1>
        <p class="muted">Un aper&ccedil;u clair de l'activit&eacute; de votre plateforme.</p>
    </div>
    <a class="button" href="{{ route('admin.categories.index') }}">G&eacute;rer les cat&eacute;gories &rarr;</a>
</div>

<section class="admin-band">
    <p class="eyebrow">BRIKOL &middot; Back-office</p>
    <h2>Bienvenue dans votre espace de gestion</h2>
    <p>Les modules &eacute;tudiants (cat&eacute;gories, validation artisans, mod&eacute;ration des avis, import CSV et notifications) s'int&egrave;grent directement dans cette barre lat&eacute;rale.</p>
</section>

<section class="grid">
    <x-stat-card
        label="Catalogue (T03)"
        :value="($stats['categories_total'] ?? 0) . ' catégories'"
        :hint="($stats['categories_active'] ?? 0) . ' actives sur le site.'"
    >
        <a class="button button-sm" href="{{ route('admin.categories.index') }}" style="margin-top:14px">Gérer les catégories &rarr;</a>
    </x-stat-card>

    <x-stat-card
        label="Utilisateurs"
        :value="($stats['users_total'] ?? 0) . ' comptes'"
        hint="Comptes clients, artisans, agents et administrateurs."
    />

    <x-stat-card
        label="Artisans (T08)"
        :value="($stats['artisans_total'] ?? 0) . ' profils'"
        :hint="($stats['artisans_pending'] ?? 0) . ' en attente de validation.'"
    />
</section>
@endsection
