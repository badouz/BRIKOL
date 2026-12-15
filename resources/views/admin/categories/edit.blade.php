@extends('layouts.admin')
@section('title', 'Modifier une catégorie')
@section('workspace')
<div class="dashboard-title" style="margin-bottom:20px">
    <div>
        <p class="eyebrow">BRIKOL &middot; Back-office</p>
        <h1>Modifier : {{ $category->name_fr }}</h1>
        <p class="muted">Modifiez les informations de cette cat&eacute;gorie.</p>
    </div>
    <a class="button button-light" href="{{ route('admin.categories.index') }}">&larr; Retour</a>
</div>

<div class="panel" style="max-width:660px">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="field">
                <label for="name_fr">Libell&eacute; fran&ccedil;ais</label>
                <input id="name_fr" type="text" name="name_fr" value="{{ old('name_fr', $category->name_fr) }}" required>
            </div>
            <div class="field">
                <label for="name_ar">Libell&eacute; arabe</label>
                <input id="name_ar" type="text" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" dir="rtl">
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" required>
            </div>
            <div class="field">
                <label for="icon">Ic&ocirc;ne</label>
                <input id="icon" type="text" name="icon" value="{{ old('icon', $category->icon) }}">
            </div>
            <div class="field">
                <label for="parent_id">Cat&eacute;gorie parente</label>
                <select id="parent_id" name="parent_id">
                    <option value="">Aucune (cat&eacute;gorie principale)</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ (string) old('parent_id', $category->parent_id) === (string) $parent->id ? 'selected' : '' }}>
                            {{ $parent->name_fr }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="display_order">Ordre d'affichage</label>
                <input id="display_order" type="number" name="display_order" value="{{ old('display_order', $category->display_order) }}" min="0">
            </div>
        </div>
        <label style="display:flex;gap:8px;align-items:center;margin:18px 0 22px;font-weight:700">
            <input type="checkbox" name="active" value="1" {{ old('active', $category->active) ? 'checked' : '' }}> Cat&eacute;gorie active
        </label>
        <div style="display:flex;gap:10px">
            <a href="{{ route('admin.categories.index') }}" class="button button-light">Annuler</a>
            <button class="button" type="submit">Mettre &agrave; jour &rarr;</button>
        </div>
    </form>
</div>
@endsection
