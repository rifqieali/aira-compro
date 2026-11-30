@extends('layouts.app')

@section('title', 'Terlalu Banyak Percobaan')
@section('description', 'Terlalu banyak permintaan dalam waktu singkat. Silakan tunggu beberapa saat lalu coba lagi.')

@section('content')
    <div class="container-site py-12 lg:py-20">
        <x-state-error class="mx-auto max-w-2xl" title="Terlalu banyak percobaan" message="Anda mengirim terlalu banyak pengajuan dalam waktu singkat. Silakan tunggu beberapa saat, lalu coba lagi.">
            <x-button variant="outline" :href="route('pengajuan.create')">Kembali ke Formulir</x-button>
        </x-state-error>
    </div>
@endsection
