<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\Booking;
use App\Models\Neighborhood;
use App\Models\Service;
use Illuminate\Http\Request;

class ClientBookingController extends Controller
{
    // Afficher l'historique des réservations
    public function index()
    {
        $bookings = auth()->user()
            ->bookings()
            ->with(['artisan.user', 'service'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    // Afficher le formulaire de réservation
    public function create(Artisan $artisan)
    {
        abort_unless($artisan->isApproved(), 404);

        $artisan->load('user');

        $services = $artisan->services()->orderBy('title')->get();

        return view('bookings.create', compact(
            'artisan',
            'services'
        ));
    }

    // Enregistrer une réservation
    public function store(Request $request, Artisan $artisan)
    {
        abort_unless($artisan->isApproved(), 404);

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'neighborhood' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['required', 'date_format:H:i'],
        ]);

        // Vérifier que le service appartient à cet artisan
        $service = $artisan->services()
            ->where('id', $validated['service_id'])
            ->first();

        if (!$service) {
            return back()
                ->withErrors([
                    'service_id' => 'Ce service ne correspond pas à cet artisan.'
                ])
                ->withInput();
        }

        // Créer la réservation pour le client connecté
        $booking = auth()->user()->bookings()->create([
            'artisan_id' => $artisan->id,
            'service_id' => $service->id,
            'description' => $validated['description'],
            'neighborhood' => $validated['neighborhood'],
            'address' => $validated['address'],
            'scheduled_date' => $validated['scheduled_date'],
            'scheduled_time' => $validated['scheduled_time'],
            'status' => Booking::STATUS_PENDING,
            'history' => [
                [
                    'status' => Booking::STATUS_PENDING,
                    'date' => now()->toDateTimeString(),
                ]
            ],
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Votre demande a été envoyée avec succès.');
    }

    // Afficher les détails d'une réservation
    public function show(Booking $booking)
    {
        // Sécurité : chaque client consulte uniquement ses demandes
        abort_unless(
            $booking->client_id === auth()->id(),
            403
        );

        $booking->load([
            'artisan.user',
            'service'
        ]);

        return view('bookings.show', compact('booking'));
    }
}