<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use Illuminate\View\View;

class ArtisanProfileController extends Controller
{
    public function show(Artisan $artisan): View
    {
        $isApproved = ($artisan->validation_status ?? null) === Artisan::STATUS_APPROVED
            || (bool) ($artisan->is_approved ?? false);

        abort_unless($isApproved, 404);

        $relations = array_values(array_filter([
            method_exists($artisan, 'user') ? 'user' : null,
            method_exists($artisan, 'category') ? 'category' : null,
            method_exists($artisan, 'services') ? 'services' : null,
            method_exists($artisan, 'reviews')
                ? ['reviews' => fn ($query) => $query->latest()]
                : null,
        ], fn ($item) => !is_null($item)));

        // Flatten named closure entry for loadMissing
        $with = [];
        foreach ($relations as $relation) {
            if (is_array($relation)) {
                $with = array_merge($with, $relation);
            } else {
                $with[] = $relation;
            }
        }

        if ($with !== []) {
            $artisan->loadMissing($with);
        }

        $reviews = $artisan->relationLoaded('reviews') ? $artisan->reviews : collect();
        $averageRating = $reviews->avg('rating');

        return view('artisans.show', [
            'artisan' => $artisan,
            'isApproved' => $isApproved,
            'averageRating' => $averageRating,
        ]);
    }
}