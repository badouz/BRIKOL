@props([
    'label',
    'value',
    'hint' => null,
])

<article {{ $attributes->merge(['class' => 'stat-card']) }}>
    <span class="eyebrow">{{ $label }}</span>
    <strong>{{ $value }}</strong>
    @if($hint)
        <p class="muted" style="margin:0">{{ $hint }}</p>
    @endif
    {{ $slot }}
</article>
