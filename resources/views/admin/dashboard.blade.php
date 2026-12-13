@extends('layouts.app')
@section('title', 'Administration')
@section('content')

<div class="dashboard-title"><div><p class="eyebrow">Espace administration</p><h1>Bonjour, {{ auth()->user()->name }}</h1><p class="muted">Un aper&ccedil;u clair de l'activit&eacute; de votre plateforme.</p></div><a class="button" href="{{ route('home') }}">Voir le site <span aria-hidden="true">&rarr;</span></a></div>
<section class="admin-band"><p class="eyebrow">BRIKOL &middot; Back-office</p><h2>Bienvenue dans votre espace de gestion</h2><p>Cette base est pr&ecirc;te &agrave; accueillir les outils de gestion des artisans, des cat&eacute;gories et des r&eacute;servations.</p></section>
<section class="grid">
<article class="stat-card"><span class="eyebrow">Espace</span><strong>Administration</strong><p class="muted">Gestion r&eacute;serv&eacute;e aux comptes administrateurs.</p></article>
<article class="stat-card"><span class="eyebrow">Compte connect&eacute;</span><strong>{{ auth()->user()->name }}</strong><p class="muted">{{ auth()->user()->email }}</p></article>
<article class="stat-card"><span class="eyebrow">Prochaine &eacute;tape</span><strong>G&eacute;rer le catalogue</strong><p class="muted">Les fonctions m&eacute;tier seront ajout&eacute;es progressivement.</p>
<br>
<a class="button" href="{{ route('admin.categories.index') }}" style="display:inline-block; margin-top:10px;">Gérer les Catégories →</a>
</article>
</section>
@endsection