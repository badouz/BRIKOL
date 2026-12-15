<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    public function create()
    {
        $parents = Category::whereNull('parent_id')
            ->orderBy('display_order')
            ->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name_fr', '')),
        ]);

        $validated = $request->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug'],
            'icon' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Category::create([
            'name_fr' => $validated['name_fr'],
            'name_ar' => $validated['name_ar'] ?? null,
            'slug' => $validated['slug'],
            'icon' => $validated['icon'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'display_order' => $validated['display_order'] ?? 0,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie ajoutée avec succès.');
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
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name_fr', '')),
        ]);

        $validated = $request->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn([$category->id])],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $category->update([
            'name_fr' => $validated['name_fr'],
            'name_ar' => $validated['name_ar'] ?? null,
            'slug' => $validated['slug'],
            'icon' => $validated['icon'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'display_order' => $validated['display_order'] ?? 0,
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function toggle(Category $category)
    {
        $category->update(['active' => !$category->active]);

        return redirect()->back()
            ->with('success', $category->active ? 'Catégorie activée.' : 'Catégorie désactivée.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}
