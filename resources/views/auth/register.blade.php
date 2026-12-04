@extends('layouts.app')
@section('title', 'Inscription')
@section('content')
<section class="panel narrow"><p class="eyebrow">Nouveau compte</p><h1>Créer un compte</h1><p class="muted">L’inscription crée un compte utilisateur standard.</p>
    <form method="post" action="{{ route('register.store') }}">@csrf
        <div class="field"><label for="name">Nom</label><input id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Mot de passe</label><input id="password" name="password" type="password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" required></div>
        <button class="button" type="submit">Créer mon compte</button>
    </form>
</section>
@endsection
