@extends('layouts.admin')
@section('title', 'Validation des artisans')
@section('workspace')
<div class="dashboard-title" style="margin-bottom:20px">
    <div>
        <p class="eyebrow">BRIKOL &middot; Back-office</p>
        <h1>Validation des artisans</h1>
        <p class="muted">Validez, suspendez ou refusez les profils artisans.</p>
    </div>
</div>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
    <a class="button button-sm {{ $status ? 'button-light' : '' }}" href="{{ route('admin.artisans.index') }}">Tous</a>
    @foreach(['pending' => 'En attente', 'approved' => 'Validés', 'suspended' => 'Suspendus', 'rejected' => 'Refusés'] as $key => $label)
        <a class="button button-sm {{ $status === $key ? '' : 'button-light' }}" href="{{ route('admin.artisans.index', ['status' => $key]) }}">{{ $label }}</a>
    @endforeach
</div>

@if($artisans->isEmpty())
    <x-empty-state title="Aucun artisan" message="Aucun artisan ne correspond à ce filtre." />
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Artisan</th><th>Métier</th><th>Statut</th><th>Vérifié</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @foreach($artisans as $artisan)
                <tr>
                    <td><strong>{{ $artisan->user->name ?? '—' }}</strong><br><span class="muted" style="font-size:12px">{{ $artisan->user->email ?? '' }}</span></td>
                    <td>{{ $artisan->metier }}</td>
                    <td><x-status-badge :status="$artisan->validation_status" /></td>
                    <td>{{ $artisan->verified ? '✓' : '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            @if($artisan->validation_status !== 'approved')
                                <form method="POST" action="{{ route('admin.artisans.approve', $artisan) }}">@csrf
                                    <button class="button button-sm" type="submit">Valider</button></form>
                            @endif
                            @if($artisan->validation_status !== 'suspended')
                                <form method="POST" action="{{ route('admin.artisans.suspend', $artisan) }}">@csrf
                                    <button class="button button-sm button-light" type="submit">Suspendre</button></form>
                            @endif
                            @if($artisan->validation_status !== 'rejected')
                                <form method="POST" action="{{ route('admin.artisans.reject', $artisan) }}">@csrf
                                    <button class="button button-sm button-danger" type="submit">Refuser</button></form>
                            @endif
                            @if($artisan->validation_status === 'approved')
                                <form method="POST" action="{{ route('admin.artisans.verify', $artisan) }}">@csrf
                                    <button class="button button-sm button-light" type="submit">{{ $artisan->verified ? 'Retirer badge' : 'Badge vérifié' }}</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $artisans->links() }}</div>
@endif
@endsection