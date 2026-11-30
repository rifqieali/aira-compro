@props(['src', 'alt', 'caption', 'lazy' => true, 'radius' => 'rounded-card', 'framed' => true])

@php($url = str_starts_with($src, 'http') || str_starts_with($src, '/') ? $src : asset($src))

<figure {{ $attributes->class(['overflow-hidden bg-surface', $radius, 'border border-border' => $framed]) }}>
    <img src="{{ $url }}" alt="{{ $alt }}" width="1376" height="768" @if ($lazy) loading="lazy" @else fetchpriority="high" @endif decoding="async" class="aspect-video w-full object-cover">
    @if (config('asa.show_preview_notice'))
        <figcaption class="border-t border-border px-4 py-2 text-xs text-ink-subtle">Ilustrasi contoh: {{ $caption }}</figcaption>
    @endif
</figure>
