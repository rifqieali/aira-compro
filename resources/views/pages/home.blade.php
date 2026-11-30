@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <x-preview-notice-bar />
    @include('home.hero')
    @include('home.lines')
    @include('home.partnership', ['settings' => $settings])
    @include('home.news', ['articles' => $articles])
@endsection
