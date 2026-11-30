@props(['title' => 'Memuat data', 'message' => 'Mohon tunggu sebentar.'])

<div role="status" aria-busy="true" {{ $attributes->class('flex flex-col items-center gap-3 rounded-card border border-border bg-surface px-6 py-12 text-center') }}>
    <span class="flex size-12 items-center justify-center rounded-control bg-brand-blue-soft text-brand-blue" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="size-6 motion-safe:animate-spin" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3a9 9 0 1 0 9 9"/></svg>
    </span>
    <h3 class="type-h3 text-ink">{{ $title }}</h3>
    <p class="max-w-md text-ink-muted">{{ $message }}</p>
</div>
