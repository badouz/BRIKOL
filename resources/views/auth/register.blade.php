@extends('layouts.app')
@section('title', __('brikol.auth.register_title'))
@section('content')
<div class="auth-wrap"><section class="panel narrow auth-panel">
    <p class="eyebrow">{{ __('brikol.auth.register_eyebrow') }}</p>
    <h1>{{ __('brikol.auth.register_title') }}</h1>
    <p class="intro">{{ __('brikol.auth.register_intro') }}</p>
    <form method="post" action="{{ route('register.store') }}">@csrf
        <div class="field"><label for="name">{{ __('brikol.auth.name') }}</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">{{ __('brikol.auth.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">{{ __('brikol.auth.password') }}</label><input id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password_confirmation">{{ __('brikol.auth.password_confirm') }}</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button" type="submit">{{ __('brikol.auth.register_btn') }} <span class="rtl-flip" aria-hidden="true">&rarr;</span></button>
    </form>
    <p class="muted" style="text-align:center;margin:22px 0 0">{{ __('brikol.auth.already_registered') }} <a class="text-link" href="{{ route('login') }}">{{ __('brikol.auth.login_btn') }}</a></p>
</section></div>
@endsection