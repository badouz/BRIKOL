@extends('layouts.client')

@section('title', 'Réserver un artisan')

@section('content')

<div class="page-shell">

    <div class="panel narrow" style="max-width:700px">

        <p class="eyebrow">BRIKOL · Réservation</p>

        <h1>Demander un service</h1>

        <p class="muted">
            Remplissez les informations pour envoyer
            votre demande à l'artisan.
        </p>

        <div class="panel" style="background:#f6f5ef;margin:20px 0">

            <h3>{{ $artisan->user->name }}</h3>

            <p>{{ $artisan->metier }}</p>

        </div>

        @if($errors->any())
            <div class="alert alert-error">
                Vérifiez les informations saisies.
                <ul class="alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('bookings.store', $artisan) }}">

            @csrf

            <div class="field">
                <label>Service</label>

                <select name="service_id" required>
                    <option value="">Choisir un service</option>

                    @foreach($services as $service)
                        <option value="{{ $service->id }}"
                            @selected(old('service_id') == $service->id)>

                            {{ $service->title }}

                            @if($service->price)
                                - {{ $service->price }} DH
                            @else
                                - Sur devis
                            @endif

                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Description du besoin</label>

                <textarea name="description"
                          rows="4"
                          required
                          placeholder="Expliquez votre besoin...">{{ old('description') }}</textarea>
            </div>

            <div class="field">
                <label>Quartier</label>

                <input type="text"
                       name="neighborhood"
                       value="{{ old('neighborhood') }}"
                       placeholder="Ex: Hay Salam"
                       required>
            </div>

            <div class="field">
                <label>Adresse complète</label>

                <input type="text"
                       name="address"
                       value="{{ old('address') }}"
                       placeholder="Votre adresse..."
                       required>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Date souhaitée</label>

                    <input type="date"
                           name="scheduled_date"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('scheduled_date') }}"
                           required>
                </div>

                <div class="field">
                    <label>Heure souhaitée</label>

                    <input type="time"
                           name="scheduled_time"
                           value="{{ old('scheduled_time') }}"
                           required>
                </div>

            </div>

            <button type="submit" class="button"
                    style="width:100%;margin-top:20px">

                Envoyer ma demande

            </button>

        </form>

    </div>

</div>

@endsection