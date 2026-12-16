<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        if (!in_array($locale, ['fr', 'ar'])) {
            abort(400);
        }

        Session::put('locale', $locale);

        if (Auth::check()) {
            User::where('id', Auth::id())->update(['locale' => $locale]);
        }

        return redirect()->back();
    }
}