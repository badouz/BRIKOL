@extends('layouts.client')
@section('title', 'Mon espace')
@section('workspace')
<div class="dashboard-title">
    <div>
        <p class="eyebrow">Votre espace personnel</p>
        <h1>Bonjour, {{ auth()->user()->name }}</h1>
        <p class="muted">Retrouvez vos demandes de r&eacute;servation et explorez les artisans locaux &agrave; Ben Guerir.</p>
    </div>
    <a class="button" href="{{ Route::has('directory.index') ? route('directory.index') : route('categories.index') }}">
        D&eacute;couvrir les services <span class="rtl-flip" aria-hidden="true">&rarr;</span>
    </a>
</div>

<section class="grid">
    <x-stat-card label="Mon profil" :value="auth()->user()->name" :hint="auth()->user()->email" />
    <x-stat-card label="Mes demandes (T06)" value="Espace client" hint="Vos demandes de réservation apparaîtront ici." />
    <x-stat-card label="Besoin d'un pro ?" value="Ben Guerir" hint="Parcourez les métiers disponibles près de chez vous." />
</section>
@endsection
