@extends('layouts.app')
@section('title', 'Ajouter Categorie')
@section('content')
<style>
.center-wrap{display:flex;flex-direction:column;align-items:center;text-align:center}
.form-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:28px;max-width:620px;width:100%;margin:0 auto;box-shadow:0 8px 24px rgba(0,0,0,.06);text-align:left}
.field{margin-bottom:16px}
.field label{display:block;font-size:13px;font-weight:700;margin-bottom:6px;letter-spacing:.04em;text-transform:uppercase;color:#374151}
.field input,.field select{width:100%;padding:12px 14px;border:1px solid #e5e7eb;border-radius:12px;background:#f9fafb;outline:none}
.field input:focus,.field select:focus{background:#fff;border-color:#111827}
</style>

<div class="center-wrap" style="margin-bottom:20px">
    <p class="eyebrow">BRIKOL - BACK-OFFICE</p>
    <h1 style="font-size:32px;margin:4px 0">Nouvelle categorie</h1>
    <p class="muted">Ajoutez un nouveau metier a votre plateforme.</p>
</div>

@if($errors->any())
<div style="background:#fee2e2;padding:12px;border-radius:12px;margin:0 auto 16px;max-width:620px;width:100%">
    @foreach($errors->all() as $e)
    <div>{{ $e }}</div>
    @endforeach
</div>
@endif

<div class="form-card">
<form action="{{ route('admin.categories.store') }}" method="POST">
@csrf
    <div class="field">
        <label>Libelle Francais</label>
        <input type="text" name="libelle_fr" value="{{ old('libelle_fr') }}" placeholder="Ex : Plombier" required>
    </div>
    <div class="field">
        <label>Libelle Arabe</label>
        <input type="text" name="libelle_ar" value="{{ old('libelle_ar') }}" placeholder="Ex : سباك" required>
    </div>
    <div class="field">
        <label>Icone</label>
        <select name="icone">
            <option value="🔧">Plomberie</option>
            <option value="⚡">Electricite</option>
            <option value="🔨">Menuiserie</option>
            <option value="🎨">Peinture</option>
            <option value="❄️">Climatisation</option>
            <option value="🏠">Autre</option>
        </select>
    </div>
    <div class="field">
        <label>Ordre d'affichage</label>
        <input type="number" name="ordre" value="{{ old('ordre', 6) }}">
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.categories.index') }}" class="button" style="background:#f3f4f6;color:#111;justify-content:center;flex:1">Annuler</a>
        <button class="button" type="submit" style="flex:2;justify-content:center;background:#16a34a">Enregistrer</button>
    </div>
</form>
</div>
@endsection
