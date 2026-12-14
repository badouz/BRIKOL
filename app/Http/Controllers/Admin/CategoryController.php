<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')
            ->orderBy('display_order')
            ->orderBy('name_fr')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parentCategories = Category::orderBy('display_order')
            ->orderBy('name_fr')
            ->get();

        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_fr' => ['required', 'string', 'max:120'],
            'name_ar' => ['nullable', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:categories,slug'],
            'icon' => ['nullable', 'string', 'max:80'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'active' => ['nullable', 'boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name_fr']);
        if ($slug === '') {
            $slug = 'categorie-' . time();
        }

        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        Category::create([
            'name_fr' => $validated['name_fr'],
            'name_ar' => $validated['name_ar'] ?? null,
            'slug' => $slug,
            'icon' => $validated['icon'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'display_order' => $validated['display_order'],
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Catégorie ajoutée avec succès.');
    }

    public function edit(Category $category): View
    {
        $parentCategories = Category::where('id', '!=', $category->id)
            ->orderBy('display_order')
            ->orderBy('name_fr')
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name_fr' => ['required', 'string', 'max:120'],
            'name_ar' => ['nullable', 'string', 'max:120'],
            'slug' => [
                'nullable',
                'string',
                'max:140',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'icon' => ['nullable', 'string', 'max:80'],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                Rule::notIn([$category->id]),
            ],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'active' => ['nullable', 'boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name_fr']);
        if ($slug === '') {
            $slug = 'categorie-' . $category->id;
        }

        $category->update([
            'name_fr' => $validated['name_fr'],
            'name_ar' => $validated['name_ar'] ?? null,
            'slug' => $slug,
            'icon' => $validated['icon'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'display_order' => $validated['display_order'],
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Catégorie mise à jour avec succès.');
    }

    public function toggle(Category $category): RedirectResponse
    {
        $category->update([
            'active' => ! $category->active,
        ]);

        $message = $category->active
            ? 'Catégorie activée avec succès.'
            : 'Catégorie désactivée avec succès.';

        return redirect()
            ->route('admin.categories.index')
            ->with('status', $message);
    }
}