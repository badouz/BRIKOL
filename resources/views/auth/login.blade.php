@extends('layouts.app')
@section('title', __('brikol.auth.login_title'))
@section('content')
<div class="auth-wrap"><section class="panel narrow auth-panel">
    <p class="eyebrow">{{ __('brikol.auth.login_eyebrow') }}</p>
    <h1>{{ __('brikol.auth.login_title') }}</h1>
    <p class="intro">{{ __('brikol.auth.login_intro') }}</p>
    <form method="post" action="{{ route('login.store') }}">@csrf
        <div class="field"><label for="email">{{ __('brikol.auth.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">{{ __('brikol.auth.password') }}</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
        <button class="button" type="submit">{{ __('brikol.auth.login_btn') }} <span class="rtl-flip" aria-hidden="true">&rarr;</span></button>
    </form>
    <p class="muted" style="text-align:center;margin:22px 0 0">{{ __('brikol.auth.no_account') }} <a class="text-link" href="{{ route('register') }}">{{ __('brikol.auth.create_account') }}</a></p>
</section></div>
@endsection