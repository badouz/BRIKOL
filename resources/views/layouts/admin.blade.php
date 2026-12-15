@extends('layouts.dashboard')

@section('sidebar-kicker', 'Administration')

@section('sidebar')
    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
        <span>Tableau de bord</span>
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">
        <span>Cat&eacute;gories</span>
        <span class="sidebar-badge">T03</span>
    </a>
    @if(Route::has('admin.artisans.index'))
        <a class="sidebar-link {{ request()->routeIs('admin.artisans.*') ? 'is-active' : '' }}" href="{{ route('admin.artisans.index') }}">
            <span>Validation artisans</span>
            <span class="sidebar-badge">T08</span>
        </a>
    @endif
    @if(Route::has('admin.reviews.index'))
        <a class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'is-active' : '' }}" href="{{ route('admin.reviews.index') }}">
            <span>Mod&eacute;ration avis</span>
            <span class="sidebar-badge">T10</span>
        </a>
    @endif
    @if(Route::has('agent.artisans.index'))
        <a class="sidebar-link {{ request()->routeIs('agent.*') ? 'is-active' : '' }}" href="{{ route('agent.artisans.index') }}">
            <span>Ajout &amp; import CSV</span>
            <span class="sidebar-badge">T09</span>
        </a>
    @endif
    @if(Route::has('admin.notifications.index'))
        <a class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'is-active' : '' }}" href="{{ route('admin.notifications.index') }}">
            <span>Notifications</span>
            <span class="sidebar-badge">T11</span>
        </a>
    @endif
    <a class="sidebar-link" href="{{ route('home') }}">
        <span>Voir le site</span>
    </a>
@endsection
