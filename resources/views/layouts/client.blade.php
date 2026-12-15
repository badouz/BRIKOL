@extends('layouts.dashboard')

@section('sidebar-kicker', 'Espace client')

@section('sidebar')
    <a class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}" href="{{ route('user.dashboard') }}">
        <span>Mon espace</span>
    </a>
    @if(Route::has('bookings.index'))
        <a class="sidebar-link {{ request()->routeIs('bookings.*') ? 'is-active' : '' }}" href="{{ route('bookings.index') }}">
            <span>Mes r&eacute;servations</span>
            <span class="sidebar-badge">T06</span>
        </a>
    @endif
    @if(Route::has('directory.index'))
        <a class="sidebar-link {{ request()->routeIs('directory.*') ? 'is-active' : '' }}" href="{{ route('directory.index') }}">
            <span>Trouver un artisan</span>
            <span class="sidebar-badge">T04</span>
        </a>
    @else
        <a class="sidebar-link" href="{{ route('categories.index') }}">
            <span>Cat&eacute;gories</span>
        </a>
    @endif
    <a class="sidebar-link" href="{{ route('home') }}">
        <span>Voir le site</span>
    </a>
@endsection
