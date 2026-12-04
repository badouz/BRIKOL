@extends('layouts.app')
@section('title', 'Mon espace')
@section('content')
<p class="eyebrow">Espace utilisateur</p><h1>Bonjour, {{ auth()->user()->name }}</h1>
<p class="muted">Votre espace personnel BRIKOL est prêt. Les fonctionnalités de l’application pourront être ajoutées ici.</p>
<section class="grid"><article class="panel"><p class="eyebrow">Mon compte</p><h2>{{ auth()->user()->name }}</h2><p class="muted">{{ auth()->user()->email }}</p></article><article class="panel"><p class="eyebrow">Espace personnel</p><h2>Bienvenue</h2><p class="muted">Vous êtes connecté avec un compte utilisateur standard.</p></article></section>
@endsection
