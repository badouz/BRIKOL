@extends('layouts.dashboard')

@section('sidebar-kicker', 'Espace artisan')

@section('sidebar')
    @if(Route::has('artisan.dashboard'))
        <a class="sidebar-link {{ request()->routeIs('artisan.dashboard') ? 'is-active' : '' }}" href="{{ route('artisan.dashboard') }}">
            <span>Tableau de bord</span>
            <span class="sidebar-badge">T07</span>
        </a>
    @endif
    @if(Route::has('artisan.bookings.index'))
        <a class="sidebar-link {{ request()->routeIs('artisan.bookings.*') ? 'is-active' : '' }}" href="{{ route('artisan.bookings.index') }}">
            <span>Mes demandes</span>
            <span class="sidebar-badge">T07</span>
        </a>
    @endif
    @if(Route::has('artisan.profile.edit'))
        <a class="sidebar-link {{ request()->routeIs('artisan.profile.*') ? 'is-active' : '' }}" href="{{ route('artisan.profile.edit') }}">
            <span>Mon profil m&eacute;tier</span>
            <span class="sidebar-badge">T02</span>
        </a>
    @endif
    @if(auth()->user()->artisan && Route::has('artisans.show'))
        <a class="sidebar-link" href="{{ route('artisans.show', auth()->user()->artisan) }}">
            <span>Ma fiche publique</span>
            <span class="sidebar-badge">T05</span>
        </a>
    @endif
    <a class="sidebar-link" href="{{ route('home') }}">
        <span>Voir le site</span>
    </a>
@endsection
