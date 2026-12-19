@extends('layouts.app')

@section('title', $category->name_fr)

@section('content')
@php
    $categoryArtisans = collect();

    if ($category->relationLoaded('artisans')) {
        $categoryArtisans = $category->artisans ?? collect();
    } elseif (method_exists($category, 'artisans')) {
        $categoryArtisans = $category->artisans()->with('user')->get();
    }

    $approvedArtisans = $categoryArtisans->filter(function ($item) {
        $status = $item->validation_status ?? $item->status ?? null;

        return $status === 'approved'
            || $status === 'validated'
            || (defined('\App\Models\Artisan::STATUS_APPROVED') && $status === \App\Models\Artisan::STATUS_APPROVED)
            || (bool) ($item->is_approved ?? false);
    });
@endphp

<div class="page-shell">
    @includeIf('partials.flash')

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

    <section class="panel" style="margin-bottom:22px">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap;margin-bottom:14px">
            <div>
                <p class="eyebrow">Professionnels</p>
                <h2 style="margin:6px 0 0">Artisans en {{ strtolower($category->name_fr) }}</h2>
            </div>
            @if(\Illuminate\Support\Facades\Route::has('directory.index'))
                <a class="button button-light button-sm" href="{{ route('directory.index', ['category' => $category->id]) }}">
                    Voir l'annuaire &rarr;
                </a>
            @endif
        </div>

        @if($approvedArtisans->isNotEmpty())
            <div class="grid" style="margin-top:0">
                @foreach($approvedArtisans as $item)
                    @php
                        $itemName = $item->business_name
                            ?? $item->name
                            ?? data_get($item, 'user.name', 'Artisan');
                    @endphp
                    <a class="stat-card" href="{{ route('artisans.show', $item) }}" style="text-decoration:none">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                            <strong>{{ $itemName }}</strong>
                            @if($item->is_verified ?? false)
                                <span class="badge badge-success">V&eacute;rifi&eacute;</span>
                            @endif
                        </div>
                        <p class="muted" style="margin:6px 0 0;font-size:13px">Voir la fiche artisan &rarr;</p>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h3>Aucun artisan valid&eacute;</h3>
                <p>Aucun artisan valid&eacute; dans cette cat&eacute;gorie pour le moment.</p>
            </div>
        @endif
    </section>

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