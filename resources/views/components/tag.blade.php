@props(['variant' => 'neutral'])

@php
    $classes = match ($variant) {
        'published' => 'bg-success-soft text-success',
        'draft' => 'bg-warning-soft text-warning',
        'danger' => 'bg-danger-soft text-danger',
        'info' => 'bg-accent-cyan-soft text-accent-cyan-text-on-soft',
        default => 'bg-surface-muted text-ink-muted',
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-tag px-2.5 py-1 text-xs font-semibold', $classes]) }}>{{ $slot }}</span>
