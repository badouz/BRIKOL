@extends('layouts.app')
@section('title', 'Mon espace')
@section('content')
<div class="dashboard-title"><div><p class="eyebrow">Votre espace personnel</p><h1>Bonjour, {{ auth()->user()->name }}</h1><p class="muted">Retrouvez bient&ocirc;t vos demandes et vos artisans favoris au m&ecirc;me endroit.</p></div><a class="button" href="{{ route('home') }}#categories">D&eacute;couvrir les services <span aria-hidden="true">&rarr;</span></a></div>
<section class="grid"><article class="stat-card"><span class="eyebrow">Mon profil</span><strong>{{ auth()->user()->name }}</strong><p class="muted">{{ auth()->user()->email }}</p></article><article class="stat-card"><span class="eyebrow">Mes demandes</span><strong>Tout commence ici</strong><p class="muted">L'historique de vos demandes appara&icirc;tra dans cet espace.</p></article><article class="stat-card"><span class="eyebrow">Besoin d'un pro ?</span><strong>Explorez les m&eacute;tiers</strong><p class="muted">D&eacute;couvrez les services disponibles &agrave; Ben Guerir.</p></article></section>
@endsection
