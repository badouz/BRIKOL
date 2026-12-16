@extends('layouts.admin')
@section('title', 'Administration')
@section('workspace')
<div class="dashboard-title" style="margin-bottom:22px">
    <div>
        <p class="eyebrow">Espace administration</p>
        <h1>Bonjour, {{ auth()->user()->name }}</h1>
        <p class="muted">Un aper&ccedil;u clair de l'activit&eacute; de votre plateforme.</p>
    </div>
    <a class="button" href="{{ route('admin.categories.index') }}">G&eacute;rer les cat&eacute;gories &rarr;</a>
</div>

<section class="admin-band">
    <p class="eyebrow">BRIKOL &middot; Back-office</p>
    <h2>Bienvenue dans votre espace de gestion</h2>
    <p>Les modules &eacute;tudiants (cat&eacute;gories, validation artisans, mod&eacute;ration des avis, import CSV et notifications) s'int&egrave;grent directement dans cette barre lat&eacute;rale.</p>
</section>

<section class="grid">
    <x-stat-card
        label="Catalogue (T03)"
        :value="($stats['categories_total'] ?? 0) . ' catégories'"
        :hint="($stats['categories_active'] ?? 0) . ' actives sur le site.'"
    >
        <a class="button button-sm" href="{{ route('admin.categories.index') }}" style="margin-top:14px">Gérer les catégories &rarr;</a>
    </x-stat-card>

    <x-stat-card
        label="Utilisateurs"
        :value="($stats['users_total'] ?? 0) . ' comptes'"
        hint="Comptes clients, artisans, agents et administrateurs."
    />

    <x-stat-card
        label="Artisans (T08)"
        :value="($stats['artisans_total'] ?? 0) . ' profils'"
        :hint="($stats['artisans_pending'] ?? 0) . ' en attente de validation.'"
    />
    <x-stat-card label="Artisans validés" :value="$stats['artisans_approved']" />
<x-stat-card label="Réservations" :value="$stats['bookings_total']" />

<h2 style="margin:28px 0 12px">Artisans en attente</h2>
@if($pendingArtisans->isEmpty())
    <x-empty-state title="Rien en attente" message="Tous les profils ont été traités." />
@else
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Nom</th><th>Métier</th><th></th></tr></thead>
        <tbody>
        @foreach($pendingArtisans as $a)
            <tr><td>{{ $a->user->name ?? '—' }}</td><td>{{ $a->metier }}</td>
                <td><a class="button button-sm" href="{{ route('admin.artisans.index', ['status' => 'pending']) }}">Traiter</a></td></tr>
        @endforeach
        </tbody>
    </table></div>
@endif

<h2 style="margin:28px 0 12px">Réservations récentes</h2>
@if($recentBookings->isEmpty())
    <x-empty-state title="Aucune réservation" message="Les demandes récentes apparaîtront ici." />
@else
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Client</th><th>Artisan</th><th>Date</th><th>Statut</th></tr></thead>
        <tbody>
        @foreach($recentBookings as $b)
            <tr>
                <td>{{ $b->client->name ?? $b->guest_name ?? '—' }}</td>
                <td>{{ $b->artisan->user->name ?? '—' }}</td>
                <td>{{ $b->scheduled_date?->format('d/m/Y') }}</td>
                <td><x-status-badge :status="$b->status" /></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
@endif
</section>
@endsection
