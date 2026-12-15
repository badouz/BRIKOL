<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')
            ->orderBy('display_order')
            ->orderBy('id')
            ->paginate(12);

        return view('admin.categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        return redirect()->route('admin.categories.edit', $category);
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')->orderBy('display_order')->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_fr' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'icon' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'display_order' => 'nullable|integer|min:0',
            'active' => 'nullable|boolean',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name_fr']);
        $data['display_order'] = $data['display_order'] ?? 0;
        $data['active'] = $request->has('active') ? 1 : 0;

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée');
    }

    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('display_order')
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name_fr' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'icon' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'display_order' => 'nullable|integer|min:0',
            'active' => 'nullable|boolean',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name_fr']);
        $data['display_order'] = $data['display_order'] ?? 0;
        $data['active'] = $request->has('active') ? 1 : 0;

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie modifiée');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée');
    }

    public function toggle(Category $category)
    {
        $category->update(['active' => !$category->active]);

        return redirect()->back()->with('success', 'Statut modifié');
    }
}