@extends('layouts.app')

@section('content')
    <x-preview-notice-bar />
    <section class="container-site py-12">
        <h1 class="type-display">{{ config('asa.name') }}</h1>
        <p class="type-lead mt-4 max-w-2xl text-ink-muted">{{ config('asa.description') }}</p>
    </section>
@endsection
