<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('active', true)
            ->whereNull('parent_id')
            ->orderBy('display_order')
            ->take(6)
            ->get();

        return view('home', compact('categories'));
    }
}
