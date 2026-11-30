@extends('layouts.app')

@section('title', 'Tentang Perusahaan')
@section('description', 'Profil PT Aira Sagara Abadi, identitas badan hukum, alamat kantor di Kabupaten Pandeglang, dan kontak resmi perusahaan.')

@php
    $identity = [
        'Nama Badan Hukum' => config('asa.name'),
        'Domisili Kantor' => config('asa.domicile'),
        'Alamat Kantor' => config('asa.address'),
        'Pimpinan Perusahaan' => config('asa.director').' (Direktur Utama)',
        'Nomor Induk Berusaha' => config('asa.nib'),
    ];
    $contact = [
        'Telepon / WhatsApp' => config('asa.phone'),
        'Email Resmi' => config('asa.email'),
        'Media Sosial' => config('asa.instagram').' (Instagram)',
        'Jam Operasional' => config('asa.hours'),
        'Pengajuan Daring' => 'Formulir Kerja Sama ISP dan Pendaftaran Warga tersedia setiap saat.',
    ];
@endphp

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="container-site grid items-center gap-10 py-10 lg:grid-cols-2 lg:py-16">
            <div>
                <h1 class="type-h1">Tentang PT Aira Sagara Abadi</h1>
                <p class="type-lead mt-4 text-ink-muted">Perusahaan layanan teknologi informasi yang berkantor pusat di Kabupaten Pandeglang, Banten.</p>
                <p class="mt-4 text-ink-muted">PT Aira Sagara Abadi menjalankan tiga bidang usaha utama secara seimbang: kerja sama penyediaan layanan ISP, pengadaan perangkat laptop dan komputer, serta penyediaan tenaga teknis melalui layanan IT outsourcing. Kami mengutamakan kejelasan komitmen layanan, transparansi kerja sama, dan keandalan operasional bagi seluruh mitra.</p>
            </div>
            <x-photo-card src="images/office-pandeglang.png" alt="Gedung kantor bertingkat dengan halaman parkir dan taman" caption="Gedung operasional kantor PT Aira Sagara Abadi di Pandeglang." radius="rounded-feature" :lazy="false" />
        </div>
    </section>

    <section class="container-site py-12 lg:py-20" aria-labelledby="identitas">
        <x-section-header id="identitas" title="Identitas Badan Hukum dan Kanal Kontak Resmi" subtitle="Informasi legalitas dan jalur komunikasi resmi PT Aira Sagara Abadi untuk kemitraan maupun pertanyaan layanan." />
        <div class="mt-8 grid items-start gap-6 lg:grid-cols-2">
            @foreach (['Identitas Badan Hukum' => $identity, 'Kontak Resmi & Jam Layanan' => $contact] as $heading => $rows)
                <section class="rounded-card border border-border bg-surface p-6 lg:p-8" aria-labelledby="kartu-{{ $loop->index }}">
                    <h3 id="kartu-{{ $loop->index }}" class="type-h3 text-brand-navy">{{ $heading }}</h3>
                    <dl class="mt-4 divide-y divide-border border-y border-border">
                        @foreach ($rows as $term => $value)
                            <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr] sm:gap-4">
                                <dt class="text-sm font-semibold text-ink-muted">{{ $term }}</dt>
                                <dd class="text-sm text-ink">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if ($loop->last)
                        <x-button :href="url('/pengajuan')" class="mt-6">Buka Formulir Pengajuan</x-button>
                    @endif
                </section>
            @endforeach
        </div>
    </section>
@endsection
