@props(['variant' => 'primary', 'href' => null, 'type' => 'button', 'disabled' => false])

@php
    $classes = 'inline-flex min-h-11 items-center justify-center rounded-control px-5 py-2.5 text-center text-sm font-semibold transition-colors '.match (true) {
        $disabled => 'cursor-not-allowed border border-border bg-surface-muted text-ink-muted',
        $variant === 'accent' => 'bg-accent-cyan text-white hover:bg-brand-navy',
        $variant === 'outline' => 'border border-border-strong bg-surface text-ink hover:bg-surface-muted',
        $variant === 'outline-on-dark' => 'border border-white text-white hover:bg-white/10',
        $variant === 'subtle' => 'bg-brand-blue-soft text-brand-blue hover:bg-surface-muted',
        default => 'bg-brand-blue text-white hover:bg-brand-navy',
    };
@endphp

@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
