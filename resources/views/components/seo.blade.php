@props(['title' => '', 'description' => '', 'image' => '', 'type' => 'website'])

@php
    $fullTitle = $title !== '' ? $title.' | '.config('asa.name') : config('asa.name');
    $description = $description !== '' ? $description : config('asa.description');
    $image = $image !== '' ? $image : asset('images/hero-infra.png');
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:site_name" content="{{ config('asa.name') }}">
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $image }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
