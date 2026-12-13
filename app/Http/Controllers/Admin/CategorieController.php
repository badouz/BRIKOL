<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::orderBy('ordre')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle_fr' => 'required|string|max:100',
            'libelle_ar' => 'required|string|max:100',
            'icone' => 'nullable|string|max:50',
            'ordre' => 'nullable|integer',
        ]);

        Categorie::create($request->all() + ['actif' => true]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie ajoutée');
    }

    public function edit(Categorie $categorie)
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $request->validate([
            'libelle_fr' => 'required|string|max:100',
            'libelle_ar' => 'required|string|max:100',
        ]);

        $categorie->update($request->all());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie modifiée');
    }

    public function toggle(Categorie $categorie)
    {
        $categorie->update(['actif' => !$categorie->actif]);
        return redirect()->back();
    }

    public function destroy(Categorie $categorie)
    {
        $categorie->delete();
        return redirect()->back()->with('success', 'Catégorie supprimée');
    }
}