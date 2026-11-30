@props(['id', 'label', 'error' => null, 'hint' => null, 'required' => false])

<div {{ $attributes->class('flex flex-col gap-1.5') }}>
    <label for="{{ $id }}" class="text-[13px] font-semibold leading-[18px] text-ink">
        {{ $label }}@if ($required) <span aria-hidden="true">*</span>@endif
    </label>
    {{ $slot }}
    @if ($hint && ! $error)
        <p id="{{ $id }}-hint" class="text-xs text-ink-subtle">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="text-xs font-semibold text-danger">{{ $error }}</p>
    @endif
</div>
