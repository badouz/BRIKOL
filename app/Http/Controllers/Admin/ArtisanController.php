<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artisan;

class ArtisanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $artisans = Artisan::with('user')
            ->when($status, fn ($q) => $q->where('validation_status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artisans.index', compact('artisans', 'status'));
    }

    public function approve(Artisan $artisan)
    {
        $artisan->update(['validation_status' => Artisan::STATUS_APPROVED]);

        return back()->with('success', 'Artisan validé avec succès.');
    }

    public function suspend(Artisan $artisan)
    {
        $artisan->update([
            'validation_status' => Artisan::STATUS_SUSPENDED,
            'verified' => false,
        ]);

        return back()->with('success', 'Artisan suspendu.');
    }

    public function reject(Artisan $artisan)
    {
        $artisan->update([
            'validation_status' => Artisan::STATUS_REJECTED,
            'verified' => false,
        ]);

        return back()->with('success', 'Artisan refusé.');
    }

    public function toggleVerified(Artisan $artisan)
    {
        if (! $artisan->isApproved()) {
            return back()->with('error', 'Seul un artisan validé peut recevoir le badge vérifié.');
        }

        $artisan->update(['verified' => ! $artisan->verified]);

        return back()->with('success', $artisan->verified ? 'Badge vérifié ajouté.' : 'Badge vérifié retiré.');
    }
}
