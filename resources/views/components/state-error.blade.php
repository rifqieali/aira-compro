@props(['title' => 'Terjadi kendala', 'message' => 'Data tidak dapat dimuat saat ini. Silakan coba lagi.'])

<div role="alert" {{ $attributes->class('flex flex-col items-center gap-3 rounded-card border border-danger bg-danger-soft px-6 py-12 text-center') }}>
    <span class="flex size-12 items-center justify-center rounded-control bg-surface text-danger" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17.5v.01"/></svg>
    </span>
    <h3 class="type-h3 text-ink">{{ $title }}</h3>
    <p class="max-w-md text-ink-muted">{{ $message }}</p>
    {{ $slot }}
</div>
