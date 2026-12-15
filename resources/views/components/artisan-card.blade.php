@props(['artisan'])

<article class="panel" style="padding:20px;display:flex;flex-direction:column;justify-content:space-between;gap:14px">
    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px">
            <span class="eyebrow">{{ $artisan->metier }}</span>
            @if($artisan->verified)
                <span class="badge badge-success">&#10003; Vérifié</span>
            @endif
        </div>
        <h3 style="margin:0 0 6px;font-size:18px">{{ $artisan->user->name ?? 'Artisan local' }}</h3>
        <p class="muted" style="margin:0;font-size:14px">
            {{ \Illuminate\Support\Str::limit($artisan->description ?: 'Artisan à Ben Guerir', 110) }}
        </p>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding-top:12px;border-top:1px solid #eef1ec;font-size:13px">
        <span>&#9733; {{ number_format((float) $artisan->average_rating, 1) }} &middot; {{ $artisan->experience }} ans d'exp.</span>
        @if(Route::has('artisans.show'))
            <a class="button button-sm" href="{{ route('artisans.show', $artisan) }}">Voir la fiche</a>
        @endif
    </div>
</article>
