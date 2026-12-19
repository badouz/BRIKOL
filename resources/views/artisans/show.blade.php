@extends('layouts.app')

@php
    $displayName = $artisan->business_name
        ?? $artisan->name
        ?? data_get($artisan, 'user.name', 'Artisan');
    $categoryName = data_get($artisan, 'category.name');
    $cityName = (method_exists($artisan, 'city') && $artisan->city)
        ? $artisan->city->name
        : ($artisan->city_name ?? null);
    $bio = $artisan->bio ?? $artisan->description ?? null;
    $services = $artisan->relationLoaded('services') ? $artisan->services : collect();
    $reviews = $artisan->relationLoaded('reviews') ? $artisan->reviews : collect();
    $ratingCount = $reviews->count();
@endphp

@section('title', $displayName . ' — Fiche artisan')

@push('styles')
<style>
    .profile-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .profile-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 240px;
        gap: 24px;
        align-items: start;
    }
    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
    }
    .profile-rating-box {
        background: var(--sand);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 18px 20px;
    }
    .profile-rating-value {
        font-size: 32px;
        font-weight: 900;
        letter-spacing: -1px;
        line-height: 1.1;
        margin-top: 6px;
    }
    .profile-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 22px;
        margin-top: 22px;
        align-items: start;
    }
    .profile-stack {
        display: grid;
        gap: 20px;
    }
    .profile-sticky {
        position: sticky;
        top: 20px;
    }
    .review-item {
        padding: 16px 0;
        border-bottom: 1px solid #eef1ec;
    }
    .review-item:first-child { padding-top: 0; }
    .review-item:last-child { border-bottom: 0; padding-bottom: 0; }
    .review-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }
    @media (max-width: 920px) {
        .profile-hero,
        .profile-layout {
            grid-template-columns: 1fr;
        }
        .profile-sticky {
            position: static;
        }
    }
</style>
@endpush

@section('content')
<div class="page-shell">
    @includeIf('partials.flash')

    <div class="profile-top">
        <a class="button button-light button-sm" href="{{ route('home') }}">
            <span class="rtl-flip" aria-hidden="true">&larr;</span>
            <span>{{ __('brikol.actions.back') }}</span>
        </a>
        <span class="muted" style="font-size:13px">{{ __('brikol.tagline') }}</span>
    </div>

    {{-- Header / Hero Panel --}}
    <section class="panel">
        <div class="profile-hero">
            <div>
                <p class="eyebrow">Fiche artisan</p>
                <div class="profile-meta">
                    <h1 style="font-size: clamp(26px, 4vw, 36px); letter-spacing: -1.2px; margin: 0;">
                        {{ $displayName }}
                    </h1>
                    @if($artisan->is_verified ?? false)
                        <span class="badge badge-success">V&eacute;rifi&eacute;</span>
                    @endif
                </div>

                @if($categoryName || $cityName)
                    <p class="muted" style="margin: 8px 0 0;">
                        @if($categoryName)
                            <strong>{{ $categoryName }}</strong>
                        @endif
                        @if($categoryName && $cityName)
                            &middot;
                        @endif
                        @if($cityName)
                            {{ $cityName }}
                        @endif
                    </p>
                @endif

                @if($bio)
                    <p class="muted" style="margin: 14px 0 0;">{{ $bio }}</p>
                @endif
            </div>

            <div class="profile-rating-box">
                <p class="eyebrow">Note moyenne</p>
                @if(!is_null($averageRating))
                    <div class="profile-rating-value">
                        {{ number_format((float) $averageRating, 1) }}
                        <span class="muted" style="font-size:16px; font-weight:600;">/ 5</span>
                    </div>
                    <div class="muted" style="font-size:13px; margin-top:4px;">
                        {{ $ratingCount }} {{ \Illuminate\Support\Str::plural('avis', $ratingCount) }}
                    </div>
                @else
                    <div class="muted" style="margin-top:8px; font-weight:600;">Pas encore not&eacute;</div>
                @endif
            </div>
        </div>
    </section>

    <div class="profile-layout">
        <div class="profile-stack">
            {{-- Services --}}
            <section class="panel">
                <div style="margin-bottom: 14px;">
                    <p class="eyebrow">Prestations</p>
                    <h2 style="font-size: 22px; margin: 4px 0 0;">Services propos&eacute;s</h2>
                </div>

                @if($services->isNotEmpty())
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th style="text-align: end;">Tarif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td>
                                            <strong>{{ $service->title ?? $service->name ?? 'Service' }}</strong>
                                            @if(!empty($service->description))
                                                <div class="muted" style="font-size:13px; margin-top:2px;">
                                                    {{ $service->description }}
                                                </div>
                                            @endif
                                        </td>
                                        <td style="text-align: end; white-space: nowrap;">
                                            @if(isset($service->price))
                                                <span class="badge badge-muted">
                                                    {{ number_format((float) $service->price, 2) }} MAD
                                                </span>
                                            @else
                                                <span class="muted">&mdash;</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <h3>Aucun service renseign&eacute;</h3>
                        <p>Cet artisan n&rsquo;a pas encore ajout&eacute; de prestation détaillée.</p>
                    </div>
                @endif
            </section>

            {{-- Reviews --}}
            <section class="panel">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px;">
                    <div>
                        <p class="eyebrow">Retours clients</p>
                        <h2 style="font-size: 22px; margin: 4px 0 0;">Avis v&eacute;rifi&eacute;s</h2>
                    </div>
                    <span class="badge badge-muted">{{ $ratingCount }}</span>
                </div>

                @if($reviews->isNotEmpty())
                    <div>
                        @foreach($reviews as $review)
                            <article class="review-item">
                                <div class="review-head">
                                    <strong>{{ data_get($review, 'user.name', 'Client') }}</strong>
                                    <span class="badge badge-success">{{ $review->rating ?? '&mdash;' }} / 5</span>
                                </div>
                                @if(!empty($review->comment))
                                    <p class="muted" style="margin:0;">{{ $review->comment }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <h3>Aucun avis publi&eacute;</h3>
                        <p>Soyez le premier client &agrave; partager votre exp&eacute;rience avec cet artisan.</p>
                    </div>
                @endif
            </section>
        </div>

        {{-- Booking Card --}}
        <aside class="panel profile-sticky">
            <p class="eyebrow">R&eacute;servation</p>
            <h2 style="font-size: 22px; margin: 6px 0 8px;">Demander une intervention</h2>
            <p class="muted" style="margin: 0 0 18px; font-size: 14px;">
                Envoyez une demande de cr&eacute;neau directement &agrave; {{ $displayName }}.
            </p>

            @if(\Illuminate\Support\Facades\Route::has('bookings.create'))
                <a class="button" style="width:100%;" href="{{ route('bookings.create', $artisan) }}">
                    R&eacute;server cet artisan
                    <span class="rtl-flip" aria-hidden="true">&rarr;</span>
                </a>
            @else
                <button class="button button-light" style="width:100%; opacity:.65; cursor:not-allowed;" type="button" disabled>
                    R&eacute;servation bient&ocirc;t disponible
                </button>
            @endif
        </aside>
    </div>
</div>
@endsection