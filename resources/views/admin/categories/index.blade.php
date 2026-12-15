@extends('layouts.admin')
@section('title', 'Gestion des catégories')
@section('styles')
.cat-head{display:flex;justify-content:space-between;align-items:end;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.cat-head h1{font-size:clamp(26px,3.5vw,34px);letter-spacing:-1px;margin:6px 0 4px}
.cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:16px}
.cat-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:20px;box-shadow:0 8px 22px #253e2408;display:flex;flex-direction:column;justify-content:space-between;gap:14px}
.cat-top{display:flex;justify-content:space-between;align-items:start;gap:10px}
.cat-ico{width:50px;height:50px;border-radius:14px;background:#edf2e9;display:grid;place-items:center;font-size:26px}
.cat-card h3{margin:0 0 4px;font-size:19px}
.cat-meta{color:var(--muted);font-size:13px;margin:0}
.cat-actions{display:flex;gap:8px;flex-wrap:wrap;padding-top:12px;border-top:1px solid #eef1ec}
@endsection
@section('workspace')
<div class="cat-head">
    <div>
        <p class="eyebrow">BRIKOL &middot; Back-office</p>
        <h1>Cat&eacute;gories de m&eacute;tiers</h1>
        <p class="muted" style="margin:0">{{ $categories->total() }} cat&eacute;gorie(s) enregistr&eacute;e(s)</p>
    </div>
    <a class="button" href="{{ route('admin.categories.create') }}">+ Nouvelle cat&eacute;gorie</a>
</div>

@if($categories->isEmpty())
    <x-empty-state
        title="Aucune catégorie"
        message="Créez la première catégorie de métier pour démarrer le catalogue."
        :actionUrl="route('admin.categories.create')"
        actionLabel="+ Nouvelle catégorie"
    />
@else
    <div class="cat-grid">
        @foreach($categories as $category)
            <article class="cat-card">
                <div>
                    <div class="cat-top">
                        <div class="cat-ico">{{ $category->icon ?: '🔧' }}</div>
                        <x-status-badge :status="$category->active ? 'active' : 'inactive'" />
                    </div>
                    <h3 style="margin-top:14px">{{ $category->name_fr }}</h3>
                    <p class="cat-meta">
                        {{ $category->name_ar ?: '—' }} &middot; Ordre {{ $category->display_order }}
                        @if($category->parent)
                            &middot; Parent : {{ $category->parent->name_fr }}
                        @endif
                    </p>
                    <p class="cat-meta" style="margin-top:4px">Slug : <code>{{ $category->slug }}</code></p>
                </div>
                <div class="cat-actions">
                    <a class="button button-sm button-light" href="{{ route('admin.categories.edit', $category) }}">Modifier</a>
                    <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                        @csrf
                        <button class="button button-sm" type="submit">
                            {{ $category->active ? 'Désactiver' : 'Activer' }}
                        </button>
                    </form>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?')">
                        @csrf
                        @method('DELETE')
                        <button class="button button-sm button-danger" type="submit">Supprimer</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
    <div style="margin-top:22px">{{ $categories->links() }}</div>
@endif
@endsection
