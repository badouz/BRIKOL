@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="auth-wrap"><section class="panel narrow auth-panel">
    <p class="eyebrow">Ravi de vous revoir</p><h1>Connexion</h1><p class="intro">Retrouvez votre espace BRIKOL et suivez vos projets en toute simplicit&eacute;.</p>
    <form method="post" action="{{ route('login.store') }}">@csrf
        <div class="field"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Mot de passe</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
        <button class="button" type="submit">Se connecter <span aria-hidden="true">&rarr;</span></button>
    </form><p class="muted" style="text-align:center;margin:22px 0 0">Nouveau sur BRIKOL ? <a class="text-link" href="{{ route('register') }}">Cr&eacute;er un compte</a></p>
</section></div>
@endsection
