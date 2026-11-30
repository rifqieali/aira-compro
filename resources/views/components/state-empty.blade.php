@props(['title', 'message' => null])

<div role="status" {{ $attributes->class('flex flex-col items-center gap-3 rounded-card border border-border bg-surface px-6 py-12 text-center') }}>
    <span class="flex size-12 items-center justify-center rounded-control bg-surface-muted text-ink-muted" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 13h5l1 3h6l1-3h5"/><path d="M5 5h14l2 8v6H3v-6z"/></svg>
    </span>
    <h3 class="type-h3 text-ink">{{ $title }}</h3>
    @if ($message)
        <p class="max-w-md text-ink-muted">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
