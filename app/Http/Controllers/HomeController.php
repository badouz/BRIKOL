<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
       $categories = Category::where('actif', 1)->orderBy('ordre')->take(6)->get();

        return view('home', compact('categories'));
    }
}
