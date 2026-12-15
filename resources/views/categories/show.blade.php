@extends('layouts.app')
@section('title', $category->name_fr)
@section('content')
<div class="page-shell">
    <div class="dashboard-title" style="margin-bottom:26px">
        <div>
            <p class="eyebrow">Cat&eacute;gorie de m&eacute;tier</p>
            <h1>{{ $category->icon ? $category->icon.' ' : '' }}{{ $category->name_fr }}</h1>
            @if($category->name_ar)
                <p class="muted" dir="rtl" style="font-size:18px;margin-top:4px">{{ $category->name_ar }}</p>
            @endif
        </div>
        <a class="button button-light" href="{{ route('categories.index') }}">&larr; Toutes les cat&eacute;gories</a>
    </div>

    @if($category->children->isNotEmpty())
        <section class="panel" style="margin-bottom:22px">
            <p class="eyebrow">Sp&eacute;cialit&eacute;s</p>
            <h2 style="margin:8px 0 16px">Sous-cat&eacute;gories</h2>
            <div class="grid" style="margin-top:0">
                @foreach($category->children as $child)
                    <a class="stat-card" href="{{ route('categories.show', $child) }}" style="text-decoration:none">
                        <span style="font-size:24px">{{ $child->icon ?: '🔧' }}</span>
                        <strong>{{ $child->name_fr }}</strong>
                        @if($child->name_ar)
                            <p class="muted" style="margin:0">{{ $child->name_ar }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="panel">
        <p class="eyebrow">Besoin d'un artisan ?</p>
        <h2 style="margin:8px 0 10px">Trouver un professionnel en {{ strtolower($category->name_fr) }}</h2>
        <p class="muted" style="margin-top:0">Cr&eacute;ez votre compte client ou artisan pour acc&eacute;der aux services et demandes de r&eacute;servation.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px">
            @guest
                <a class="button" href="{{ route('register') }}">Cr&eacute;er un compte &rarr;</a>
                <a class="button button-light" href="{{ route('login') }}">Se connecter</a>
            @else
                <a class="button" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">Acc&eacute;der &agrave; mon espace &rarr;</a>
            @endguest
        </div>
    </section>
</div>
@endsection
