@extends('layouts.app')
@section('title', 'Catégories de métiers')
@section('styles')
.cat-head{display:flex;justify-content:space-between;align-items:end;gap:16px;flex-wrap:wrap;margin-bottom:26px}
.cat-head h1{font-size:clamp(30px,4vw,42px);letter-spacing:-1.4px;margin:8px 0 6px}
.cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}
.cat-card{display:block;background:#fff;border:1px solid var(--line);border-radius:18px;padding:22px;text-decoration:none;transition:.18s ease}
.cat-card:hover{transform:translateY(-3px);border-color:#b4cbb5;box-shadow:0 12px 24px #243d2010}
.cat-ico{width:50px;height:50px;border-radius:14px;background:#edf2e9;display:grid;place-items:center;font-size:25px;margin-bottom:14px}
.cat-card h2{font-size:18px;margin:0 0 4px}
.cat-ar{color:var(--muted);font-size:14px;margin:0 0 12px}
.cat-sub{font-size:12px;color:var(--green);font-weight:700}
@endsection
@section('content')
<div class="page-shell">
    <div class="cat-head">
        <div>
            <p class="eyebrow">Catalogue des m&eacute;tiers</p>
            <h1>Toutes les cat&eacute;gories</h1>
            <p class="muted">Parcourez les savoir-faire disponibles &agrave; Ben Guerir.</p>
        </div>
        <a class="button button-light" href="{{ route('home') }}">&larr; Retour &agrave; l'accueil</a>
    </div>

    @if($categories->isEmpty())
        <div class="panel">
            <p class="muted" style="margin:0">Aucune cat&eacute;gorie active pour le moment.</p>
        </div>
    @else
        <div class="cat-grid">
            @foreach($categories as $category)
                <a class="cat-card" href="{{ route('categories.show', $category) }}">
                    <div class="cat-ico">{{ $category->icon ?: '🔧' }}</div>
                    <h2>{{ $category->name_fr }}</h2>
                    <p class="cat-ar">{{ $category->name_ar ?: '—' }}</p>
                    <span class="cat-sub">
                        {{ $category->children->count() > 0 ? $category->children->count().' sous-catégorie(s)' : 'Voir les détails →' }}
                    </span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
