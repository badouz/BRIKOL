@extends('layouts.client')

@section('title', 'Détails de réservation')

@section('content')

<div class="page-shell">

    <div class="panel narrow">

        <p class="eyebrow">BRIKOL · Réservation</p>

        <h1>Détails de votre demande</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div style="margin:20px 0">

            <p><strong>Artisan :</strong>
                {{ $booking->artisan->user->name ?? 'Artisan' }}
            </p>

            <p><strong>Métier :</strong>
                {{ $booking->artisan->metier }}
            </p>

            <p><strong>Service :</strong>
                {{ $booking->service->title ?? 'Service supprimé' }}
            </p>

            <p><strong>Description :</strong>
                {{ $booking->description }}
            </p>

            <p><strong>Quartier :</strong>
                {{ $booking->neighborhood }}
            </p>

            <p><strong>Adresse :</strong>
                {{ $booking->address }}
            </p>

            <p><strong>Date :</strong>
                {{ $booking->scheduled_date->format('d/m/Y') }}
            </p>

            <p><strong>Heure :</strong>
                {{ $booking->scheduled_time }}
            </p>

            <p>
                <strong>Statut :</strong>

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
                @else
                    <span class="badge badge-muted">
                        {{ $booking->status }}
                    </span>
                @endif
            </p>

        </div>

        <a href="{{ route('bookings.index') }}"
           class="button button-light">

            Retour à mes réservations

        </a>

    </div>

</div>

@endsection