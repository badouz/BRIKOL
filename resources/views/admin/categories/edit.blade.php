@extends('layouts.app')
@section('title', 'Modifier Catégorie')
@section('content')
<style>
.center-wrap{display:flex;flex-direction:column;align-items:center;text-align:center}
.form-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:28px;max-width:620px;width:100%;margin:0 auto;box-shadow:0 8px 24px rgba(0,0,0,.06);text-align:left}
.field{margin-bottom:16px}
.field label{display:block;font-size:13px;font-weight:700;margin-bottom:6px;letter-spacing:.04em;text-transform:uppercase;color:#374151}
.field input,.field select{width:100%;padding:12px 14px;border:1px solid #e5e7eb;border-radius:12px;background:#f9fafb;outline:none}
</style>

<div class="center-wrap" style="margin-bottom:20px">
    <p class="eyebrow">BRIKOL • BACK-OFFICE</p>
    <h1 style="font-size:32px;margin:4px 0">Modifier : {{ $categorie->libelle_fr }}</h1>
    <p class="muted">Modifiez les informations de cette catégorie.</p>
</div>

<div class="form-card">
<form action="{{ route('admin.categories.update', $categorie) }}" method="POST">
@csrf @method('PUT')
    <div class="field"><label>Libellé Français</label><input type="text" name="libelle_fr" value="{{ $categorie->libelle_fr }}" required></div>
    <div class="field"><label>Libellé Arabe</label><input type="text" name="libelle_ar" value="{{ $categorie->libelle_ar }}" required></div>
    <div class="field"><label>Icône</label><input type="text" name="icone" value="{{ $categorie->icone }}"></div>
    <div class="field"><label>Ordre</label><input type="number" name="ordre" value="{{ $categorie->ordre }}"></div>
    <label style="display:flex;gap:8px;align-items:center;margin-bottom:18px;font-weight:600"><input type="checkbox" name="actif" value="1" {{ $categorie->actif ? 'checked' : '' }}> Catégorie active</label>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.categories.index') }}" class="button" style="background:#f3f4f6;color:#111;justify-content:center;flex:1">Annuler</a>
        <button class="button" type="submit" style="flex:2;justify-content:center">Mettre à jour →</button>
    </div>
</form>
</div>
@endsection