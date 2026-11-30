@props(['title', 'subtitle' => null])

<div {{ $attributes->class('flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between') }}>
    <div class="max-w-3xl">
        <h2 class="type-h2 text-ink">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-2 text-ink-muted">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
