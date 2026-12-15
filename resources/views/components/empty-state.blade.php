@props([
    'title' => 'Aucun résultat',
    'message' => 'Aucun élément ne correspond à votre recherche pour le moment.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <h3>{{ $title }}</h3>
    <p>{{ $message }}</p>
    @if($actionUrl && $actionLabel)
        <a class="button" href="{{ $actionUrl }}">{{ $actionLabel }}</a>
    @endif
</div>
