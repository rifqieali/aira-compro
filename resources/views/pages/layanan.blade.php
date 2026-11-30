@extends('layouts.app')

@section('title', 'Layanan')
@section('description', 'Tiga lini layanan PT Aira Sagara Abadi: kerja sama penyediaan ISP, pengadaan laptop dan komputer, serta IT outsourcing.')

@php
    $services = [
        [
            'id' => 'isp',
            'title' => 'Kerja Sama Penyediaan ISP',
            'description' => 'Menghadirkan kerja sama penyelenggaraan layanan internet bagi mitra lokal maupun kawasan permukiman melalui koordinasi operasional bersama PT Aira Sagara Abadi. Portofolio yang sedang berjalan meliputi layanan Wifi Dukodu bersama PT Trans Hybrid Communication.',
            'points' => [
                'Skema kemitraan terbuka untuk pelaku usaha dan pengelola wilayah lokal',
                'Pendampingan koordinasi teknis, pengoperasian, dan penyiapan perangkat akses',
                'Portofolio layanan berjalan di Kecamatan Banjarsari, Kabupaten Lebak',
            ],
            'image' => 'images/service-isp-wifi.png',
            'alt' => 'Perangkat router dengan kabel jaringan biru di atas meja kayu',
            'caption' => 'Perangkat router dan koneksi jaringan',
            'href' => '/kerja-sama-isp',
            'action' => 'Pelajari Skema Kerja Sama ISP',
        ],
        [
            'id' => 'pengadaan',
            'title' => 'Pengadaan Laptop & Komputer',
            'description' => 'Melayani pengadaan perangkat keras laptop bisnis, komputer desktop, monitor, dan kelengkapan kerja kantor sesuai kebutuhan proyek perusahaan, sekolah, maupun instansi di wilayah Banten.',
            'points' => [
                'Unit laptop kerja sesuai kebutuhan operasional',
                'Komputer desktop dan monitor',
                'Perangkat pendukung siap pakai',
            ],
            'image' => 'images/service-hardware.png',
            'alt' => 'Deretan laptop dan komputer desktop di meja kerja kantor',
            'caption' => 'Unit laptop dan workstation perkantoran',
        ],
        [
            'id' => 'it-outsourcing',
            'title' => 'IT Outsourcing',
            'description' => 'Menyediakan tenaga teknis teknologi informasi yang siap mendukung operasional harian perusahaan mitra, mulai dari dukungan meja layanan pengguna, pemeliharaan perangkat kerja, hingga pengawasan jaringan internal.',
            'points' => [
                'Penempatan teknisi di lokasi klien',
                'Perawatan perangkat komputer kantor',
                'Pemeliharaan jaringan di lokasi klien',
            ],
            'image' => 'images/service-outsourcing.png',
            'alt' => 'Teknisi TI membantu seorang pegawai di depan laptop',
            'caption' => 'Tenaga teknis TI mendampingi operasional kantor',
        ],
    ];
@endphp

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="container-site py-10 lg:py-14">
            <h1 class="type-h1">Tiga Lini Layanan PT Aira Sagara Abadi</h1>
            <p class="type-lead mt-3 max-w-3xl text-ink-muted">Solusi infrastruktur jaringan, perangkat kerja, dan dukungan SDM teknologi informasi yang disajikan seimbang untuk kebutuhan mitra usaha maupun institusi.</p>
        </div>
    </section>

    <div class="container-site flex flex-col gap-8 py-10 lg:py-16">
        @foreach ($services as $service)
            <section id="{{ $service['id'] }}" aria-labelledby="judul-{{ $service['id'] }}" class="grid items-center gap-8 rounded-card border border-border bg-surface p-6 lg:grid-cols-2 lg:p-10">
                <div class="{{ $loop->even ? 'lg:order-2' : '' }}">
                    <h2 id="judul-{{ $service['id'] }}" class="type-h2">{{ $service['title'] }}</h2>
                    <p class="mt-3 text-ink-muted">{{ $service['description'] }}</p>
                    <ul class="mt-4 list-disc space-y-1.5 ps-5 text-sm text-ink">
                        @foreach ($service['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    @isset($service['href'])
                        <x-button :href="url($service['href'])" class="mt-6">{{ $service['action'] }}</x-button>
                    @endisset
                </div>
                <x-photo-card :src="$service['image']" :alt="$service['alt']" :caption="$service['caption']" :lazy="! $loop->first" />
            </section>
        @endforeach
    </div>
@endsection
