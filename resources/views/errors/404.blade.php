@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')
@section('description', 'Halaman yang Anda cari tidak ditemukan di situs PT Aira Sagara Abadi.')
@section('meta')
    <meta name="robots" content="noindex">
@endsection

@section('content')
    <div class="container-site py-12 lg:py-20">
        <x-state-error class="mx-auto max-w-2xl" title="Halaman tidak ditemukan" message="Alamat yang Anda buka tidak tersedia atau sudah dipindahkan. Periksa kembali alamatnya atau kembali ke Beranda.">
            <x-button :href="route('home')">Kembali ke Beranda</x-button>
        </x-state-error>
    </div>
@endsection
