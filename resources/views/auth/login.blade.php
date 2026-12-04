@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<section class="panel narrow"><p class="eyebrow">Bienvenue</p><h1>Connexion</h1><p class="muted">Connectez-vous à votre espace BRIKOL.</p>
    <form method="post" action="{{ route('login.store') }}">@csrf
        <div class="field"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Mot de passe</label><input id="password" name="password" type="password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
        <button class="button" type="submit">Se connecter</button>
    </form><p class="muted">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
</section>
@endsection
