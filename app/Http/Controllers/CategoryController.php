<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('active', true)
            ->whereNull('parent_id')
            ->with(['children' => fn($query) => $query->where('active', true)->orderBy('display_order')])
            ->orderBy('display_order')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        abort_unless($category->active, 404);

        $category->load([
            'parent',
            'children' => fn($query) => $query->where('active', true)->orderBy('display_order'),
        ]);

        if (method_exists($category, 'artisans')) {
            $category->loadMissing(['children', 'artisans.user']);
        } else {
            $category->loadMissing(['children']);
        }
        
        return view('categories.show', compact('category'));
    }
}
