@extends('layouts.client')

@section('title', 'Mes réservations')

@section('content')

<div class="page-shell">

    <div class="dashboard-title">

        <div>
            <p class="eyebrow">BRIKOL · Espace client</p>

            <h1>Mes réservations</h1>

            <p class="muted">
                Retrouvez toutes vos demandes de réservation.
            </p>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($bookings->isEmpty())

        <div class="empty-state" style="margin-top:25px">

            <h3>Aucune réservation</h3>

            <p>
                Vous n'avez pas encore envoyé de demande.
            </p>

            <a href="{{ route('categories.index') }}"
               class="button">
                Trouver un artisan
            </a>

        </div>

    @else

        <div class="table-wrap" style="margin-top:25px">

            <table class="table">

                <thead>
                    <tr>
                        <th>Artisan</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Détails</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bookings as $booking)

                        <tr>

                            <td>
                                {{ $booking->artisan->user->name ?? 'Artisan' }}
                            </td>

                            <td>
                                {{ $booking->service->title ?? 'Service supprimé' }}
                            </td>

                            <td>
                                {{ $booking->scheduled_date->format('d/m/Y') }}
                            </td>

                            <td>

                                @if($booking->status === 'pending')
                                    <span class="badge badge-warning">
                                        En attente
                                    </span>

                                @elseif($booking->status === 'accepted')
                                    <span class="badge badge-success">
                                        Acceptée
                                    </span>

                                @elseif($booking->status === 'refused')
                                    <span class="badge badge-danger">
                                        Refusée
                                    </span>

                                @elseif($booking->status === 'completed')
                                    <span class="badge badge-success">
                                        Terminée
                                    </span>

                                @else
                                    <span class="badge badge-muted">
                                        {{ $booking->status }}
                                    </span>
                                @endif

                            </td>

                            <td>
                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="button button-sm">
                                    Voir
                                </a>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div style="margin-top:20px">
            {{ $bookings->links() }}
        </div>

    @endif

</div>

@endsection