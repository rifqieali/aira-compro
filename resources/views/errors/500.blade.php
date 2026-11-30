@extends('layouts.app')

@section('title', 'Terjadi Kendala')
@section('description', 'Terjadi kendala pada server PT Aira Sagara Abadi. Silakan coba lagi beberapa saat lagi.')
@section('meta')
    <meta name="robots" content="noindex">
@endsection

@section('content')
    <div class="container-site py-12 lg:py-20">
        <x-state-error class="mx-auto max-w-2xl" title="Terjadi kendala pada server" message="Kami sedang mengalami gangguan. Silakan coba lagi beberapa saat lagi.">
            <x-button :href="route('home')">Kembali ke Beranda</x-button>
        </x-state-error>
    </div>
@endsection
