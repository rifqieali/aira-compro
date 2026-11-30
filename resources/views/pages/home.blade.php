@extends('layouts.app')

@section('title', 'Beranda')
@section('description', 'PT Aira Sagara Abadi di Pandeglang, Banten: kerja sama penyediaan ISP, pengadaan laptop dan komputer, serta IT outsourcing.')

@section('meta')
    <x-json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('asa.name'),
        'url' => url('/'),
        'logo' => asset('images/logo-asa-full.png'),
        'telephone' => config('asa.phone'),
        'email' => config('asa.email'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('asa.address'),
            'addressLocality' => 'Pandeglang',
            'addressRegion' => 'Banten',
            'addressCountry' => 'ID',
        ],
    ]" />
@endsection

@section('content')
    <x-preview-notice-bar />
    @include('home.hero')
    @include('home.lines')
    @include('home.partnership', ['settings' => $settings])
    @include('home.news', ['articles' => $articles])
@endsection
