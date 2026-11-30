@props(['name', 'label', 'id' => null, 'type' => 'text', 'value' => null, 'error' => null, 'hint' => null, 'required' => false])

@php
    $id ??= $name;
    $error ??= isset($errors) ? $errors->first($name) : null;
    $describedBy = collect([$error ? $id.'-error' : null, $hint && ! $error ? $id.'-hint' : null])->filter()->implode(' ');
    $aria = array_filter(['aria-invalid' => $error ? 'true' : null, 'aria-describedby' => $describedBy ?: null]);
@endphp

<x-field :id="$id" :label="$label" :error="$error" :hint="$hint" :required="$required">
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required) {{ $attributes->merge($aria)->class("field-control") }}>
</x-field>
