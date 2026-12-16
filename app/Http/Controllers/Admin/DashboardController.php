<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artisan;
use App\Models\User;
use App\Models\Category;
use App\Models\Booking;

class DashboardController extends Controller
{
     public function index()
    {
        $stats = [
            'categories_total'  => Category::count(),
            'categories_active' => Category::where('active', true)->count(),
            'users_total'       => User::count(),
            'artisans_total'    => Artisan::count(),
            'artisans_pending'  => Artisan::where('validation_status', Artisan::STATUS_PENDING)->count(),
            'artisans_approved' => Artisan::where('validation_status', Artisan::STATUS_APPROVED)->count(),
            'bookings_total'    => Booking::count(),
        ];

        $usersByRole = User::selectRaw('role, count(*) as total')
            ->groupBy('role')->pluck('total', 'role');

        $bookingsByStatus = Booking::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $pendingArtisans = Artisan::with('user')
            ->where('validation_status', Artisan::STATUS_PENDING)
            ->latest()->take(5)->get();

        $recentBookings = Booking::with(['client', 'artisan.user', 'service'])
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'usersByRole', 'bookingsByStatus', 'pendingArtisans', 'recentBookings'
        ));
    }
}
