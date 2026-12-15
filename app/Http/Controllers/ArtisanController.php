<?php
namespace App\Http\Controllers;
use App\Models\Artisan;
use Illuminate\Http\Request;



class ArtisanController extends Controller
{
    public function index(Request $request)
    {
        $query = Artisan::with([
            'user',
            'categories',
            'neighborhoods',
            'services',
            'availabilities'
        ])->approved();

        // 1. Recherche par nom ou métier
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('metier', 'like', "%{$search}%");

            });
        }

        // 2. Recherche par quartier
        if ($request->filled('quartier')) {
            $quartier = $request->quartier;

            $query->whereHas('neighborhoods', function ($q) use ($quartier) {
                $q->where('name', 'like', "%{$quartier}%");
            });
        }

        // 3. Filtrer par catégorie
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // 4. Filtrer par note
        if ($request->filled('rating')) {
            $query->where('average_rating', '>=', $request->rating);
        }

        // 5. Filtrer les artisans disponibles
        if ($request->available == '1') {
            $query->whereHas('availabilities', function ($q) {
                $q->where('is_day_off', false);
            });
        }

        // 6. Filtrer par prix maximum
        if ($request->filled('max_price')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('price', '<=', $request->max_price);
            });
        }

        // 7. Pagination
        $artisans = $query->paginate(10)->withQueryString();

        // Catégories pour le formulaire
        $categories = \App\Models\Category::all();

        return view('artisans.index', compact(
            'artisans',
            'categories'
        ));
    }
}
