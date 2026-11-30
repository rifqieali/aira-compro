@props(['src', 'alt', 'caption', 'lazy' => true, 'radius' => 'rounded-card'])

<figure {{ $attributes->class(['overflow-hidden border border-border bg-surface', $radius]) }}>
    <img src="{{ asset($src) }}" alt="{{ $alt }}" width="1376" height="768" @if ($lazy) loading="lazy" @endif decoding="async" class="aspect-video w-full object-cover">
    @if (config('asa.show_preview_notice'))
        <figcaption class="border-t border-border px-4 py-2 text-xs text-ink-subtle">Ilustrasi contoh: {{ $caption }}</figcaption>
    @endif
</figure>
