@extends('layouts.app')
@section('title', 'Cr&eacute;er un compte')
@section('content')
<div class="auth-wrap"><section class="panel narrow auth-panel">
    <p class="eyebrow">Bienvenue chez BRIKOL</p><h1>Cr&eacute;er un compte</h1><p class="intro">Inscrivez-vous pour retrouver les services de votre ville au m&ecirc;me endroit.</p>
    <form method="post" action="{{ route('register.store') }}">@csrf
        <div class="field"><label for="name">Nom complet</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Mot de passe</label><input id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button" type="submit">Cr&eacute;er mon compte <span aria-hidden="true">&rarr;</span></button>
    </form><p class="muted" style="text-align:center;margin:22px 0 0">D&eacute;j&agrave; inscrit ? <a class="text-link" href="{{ route('login') }}">Se connecter</a></p>
</section></div>
@endsection
