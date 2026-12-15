@props(['status'])

@php
    $normalized = strtolower((string) $status);
    $map = [
        'pending' => ['En attente', 'badge-warning'],
        'approved' => ['Validé', 'badge-success'],
        'accepted' => ['Acceptée', 'badge-success'],
        'completed' => ['Terminée', 'badge-success'],
        'active' => ['Actif', 'badge-success'],
        'published' => ['Publié', 'badge-success'],
        'rescheduled' => ['Créneau proposé', 'badge-warning'],
        'reported' => ['Signalé', 'badge-warning'],
        'suspended' => ['Suspendu', 'badge-danger'],
        'rejected' => ['Refusé', 'badge-danger'],
        'refused' => ['Refusée', 'badge-danger'],
        'cancelled' => ['Annulée', 'badge-muted'],
        'inactive' => ['Inactif', 'badge-danger'],
        'hidden' => ['Masqué', 'badge-muted'],
    ];
    [$label, $class] = $map[$normalized] ?? [ucfirst($normalized ?: 'Inconnu'), 'badge-muted'];
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $class]) }}>{{ $label }}</span>
