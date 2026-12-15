@extends('layouts.app')
@section('title', 'Catégories')
@section('content')
<style>
.cat-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.cat-head h1{font-size:32px;line-height:1.1;margin:4px 0 6px}
.cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
.cat-card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:18px;box-shadow:0 4px 14px rgba(0,0,0,.04);text-decoration:none;color:#111;display:block}
.cat-top{display:flex;justify-content:space-between;align-items:start}
.cat-ico{width:52px;height:52px;border-radius:14px;background:#f3f4f6;display:grid;place-items:center;font-size:28px}
.badge{font-size:12px;padding:5px 10px;border-radius:999px;font-weight:600}
.badge-on{background:#dcfce7;color:#166534}
.badge-off{background:#fee2e2;color:#991b1b}
.cat-card h3{margin:14px 0 4px;font-size:19px}
.cat-card p{color:#6b7280;margin:0 0 14px}
</style>
<div class="cat-head">
    <div>
        <p class="eyebrow">BRIKOL - BACK-OFFICE</p>
        <h1>Categories</h1>
        <p class="muted">{{ $categories->total() }} categories</p>
    </div>
    <a class="button" href="{{ route('admin.categories.create') }}" style="background:#16a34a">+ Nouvelle categorie</a>
</div>
<div class="cat-grid">
@foreach($categories as $c)
<a class="cat-card" href="{{ route('categories.show', $c) }}">
    <div class="cat-top">
        <div class="cat-ico">{{ $c->icone }}</div>
        <span class="badge {{ $c->actif ? 'badge-on' : 'badge-off' }}">{{ $c->actif ? 'Actif' : 'Inactif' }}</span>
    </div>
    <h3>{{ $c->libelle_fr }}</h3>
    <p>{{ $c->libelle_ar }} - Ordre {{ $c->ordre }}</p>
    <span style="font-weight:700">Voir les détails →</span>
</a>
@endforeach
</div>
<div style="margin-top:22px">{{ $categories->links() }}</div>
@endsection