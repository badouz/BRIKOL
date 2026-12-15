<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('ordre')->orderBy('id')->paginate(12);
return view('admin.categories.index', compact('categories'));    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle_fr' => 'required|string|max:255',
            'libelle_ar' => 'required|string|max:255',
            'icone' => 'nullable|string|max:255',
            'ordre' => 'nullable|integer',
        ]);

        Category::create([
            'libelle_fr' => $request->libelle_fr,
            'libelle_ar' => $request->libelle_ar,
            'icone' => $request->icone ?? '🏠',
            'ordre' => $request->ordre ?? 0,
            'actif' => 1,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée');
    }

    public function edit(Category $categorie)
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    public function update(Request $request, Category $categorie)
    {
        $request->validate([
            'libelle_fr' => 'required|string|max:255',
            'libelle_ar' => 'required|string|max:255',
            'icone' => 'nullable|string|max:255',
            'ordre' => 'nullable|integer',
        ]);

        $categorie->update([
            'libelle_fr' => $request->libelle_fr,
            'libelle_ar' => $request->libelle_ar,
            'icone' => $request->icone,
            'ordre' => $request->ordre,
            'actif' => $request->has('actif') ? 1 : 0,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie modifiée');
    }

    public function destroy(Category $categorie)
    {
        $categorie->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée');
    }

    public function toggle(Category $categorie)
    {
        $categorie->update(['actif' => !$categorie->actif]);
        return redirect()->back()->with('success', 'Statut modifié');
    }
}