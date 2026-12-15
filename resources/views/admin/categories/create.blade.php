@extends('layouts.admin')
@section('title', 'Ajouter une catégorie')
@section('workspace')
<div class="dashboard-title" style="margin-bottom:20px">
    <div>
        <p class="eyebrow">BRIKOL &middot; Back-office</p>
        <h1>Nouvelle cat&eacute;gorie</h1>
        <p class="muted">Ajoutez un nouveau m&eacute;tier au catalogue de la plateforme.</p>
    </div>
    <a class="button button-light" href="{{ route('admin.categories.index') }}">&larr; Retour</a>
</div>

<div class="panel" style="max-width:660px">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label for="name_fr">Libell&eacute; fran&ccedil;ais</label>
                <input id="name_fr" type="text" name="name_fr" value="{{ old('name_fr') }}" placeholder="Ex : Plomberie" required>
            </div>
            <div class="field">
                <label for="name_ar">Libell&eacute; arabe</label>
                <input id="name_ar" type="text" name="name_ar" value="{{ old('name_ar') }}" placeholder="Ex : سباكة" dir="rtl">
            </div>
            <div class="field">
                <label for="slug">Slug (auto si vide)</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="ex : plomberie">
            </div>
            <div class="field">
                <label for="icon">Ic&ocirc;ne</label>
                <select id="icon" name="icon">
                    <option value="🔧" {{ old('icon') === '🔧' ? 'selected' : '' }}>🔧 Plomberie</option>
                    <option value="⚡" {{ old('icon') === '⚡' ? 'selected' : '' }}>⚡ &Eacute;lectricit&eacute;</option>
                    <option value="🔨" {{ old('icon') === '🔨' ? 'selected' : '' }}>🔨 Menuiserie</option>
                    <option value="🎨" {{ old('icon') === '🎨' ? 'selected' : '' }}>🎨 Peinture</option>
                    <option value="❄️" {{ old('icon') === '❄️' ? 'selected' : '' }}>❄️ Climatisation</option>
                    <option value="🧱" {{ old('icon') === '🧱' ? 'selected' : '' }}>🧱 Ma&ccedil;onnerie</option>
                    <option value="🏠" {{ old('icon') === '🏠' ? 'selected' : '' }}>🏠 Autre</option>
                </select>
            </div>
            <div class="field">
                <label for="parent_id">Cat&eacute;gorie parente</label>
                <select id="parent_id" name="parent_id">
                    <option value="">Aucune (cat&eacute;gorie principale)</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ (string) old('parent_id') === (string) $parent->id ? 'selected' : '' }}>
                            {{ $parent->name_fr }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="display_order">Ordre d'affichage</label>
                <input id="display_order" type="number" name="display_order" value="{{ old('display_order', 0) }}" min="0">
            </div>
        </div>
        <label style="display:flex;gap:8px;align-items:center;margin:18px 0 22px;font-weight:700">
            <input type="checkbox" name="active" value="1" {{ old('active', '1') ? 'checked' : '' }}> Cat&eacute;gorie active
        </label>
        <div style="display:flex;gap:10px">
            <a href="{{ route('admin.categories.index') }}" class="button button-light">Annuler</a>
            <button class="button" type="submit">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
