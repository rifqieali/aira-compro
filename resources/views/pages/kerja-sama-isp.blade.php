@extends('layouts.app')

@section('title', 'Kerja Sama ISP')
@section('description', 'Skema kemitraan penyediaan ISP, area layanan, dan daftar paket referensi Wifi Dukodu dari PT Aira Sagara Abadi bersama PT Trans Hybrid Communication.')

@php
    $scheme = [
        'Bentuk Kerja Sama' => 'Penyelenggaraan akses internet berbasis kemitraan wilayah antara pengelola lokasi atau mitra usaha lokal bersama PT Aira Sagara Abadi.',
        'Peran PT Aira Sagara Abadi' => 'Menyediakan koordinasi kerja sama penyediaan ISP, rujukan teknis pemasangan, serta pendampingan administrasi kemitraan.',
        'Tahap Pengajuan Mitra' => 'Calon mitra menyampaikan profil singkat serta target wilayah layanan melalui formulir resmi untuk dijadwalkan survei dan pembahasan skema.',
    ];
@endphp

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="container-site py-10 lg:py-14">
            <h1 class="type-h1">Skema Kemitraan ISP dan Portofolio Wifi Dukodu</h1>
            <p class="type-lead mt-3 max-w-3xl text-ink-muted">Halaman ini menjelaskan skema kerja sama bagi calon mitra penyediaan ISP serta menampilkan daftar paket referensi dari portofolio layanan yang berjalan.</p>
            <div class="mt-6 rounded-card border border-brand-blue bg-brand-blue-soft p-5 text-brand-navy">
                <p class="text-[13px] font-semibold">Keterangan Portofolio Kerja Sama</p>
                <p class="mt-1 font-semibold">Layanan internet Wifi Dukodu dihadirkan oleh PT Aira Sagara Abadi bersama PT Trans Hybrid Communication.</p>
            </div>
        </div>
    </section>

    @if ($settings)
        <section class="container-site grid items-start gap-6 py-10 lg:grid-cols-[1.4fr_1fr] lg:py-16">
            <div class="rounded-card border border-border bg-surface p-6 lg:p-8">
                <h2 class="type-h3 text-brand-navy">Skema Kerja Sama untuk Calon Mitra ISP</h2>
                <ol class="mt-4 flex flex-col gap-3">
                    @foreach ($scheme as $title => $text)
                        <li class="rounded-control bg-surface-muted p-4">
                            <p class="text-sm font-bold text-ink">{{ $loop->iteration }}. {{ $title }}</p>
                            <p class="mt-1 text-sm text-ink-muted">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
                <x-button :href="url('/pengajuan?jenis=mitra')" class="mt-6">Ajukan Kerja Sama ISP</x-button>
            </div>

            <div class="rounded-card border border-border bg-surface p-6 lg:p-8">
                <h2 class="type-h3 text-brand-navy">Area Layanan Saat Ini</h2>
                <p class="type-h3 mt-3 text-accent-cyan">{{ $settings->service_area_text }}</p>
                <p class="mt-3 text-sm text-ink-muted">Layanan portofolio Wifi Dukodu saat ini tersedia secara aktif untuk wilayah tersebut. Cakupan wilayah baru akan disesuaikan dengan kesepakatan bersama calon mitra.</p>
                <div class="mt-5 border-t border-border pt-5">
                    <h3 class="text-sm font-bold">Pendaftaran untuk Warga</h3>
                    <p class="mt-1 text-sm text-ink-muted">Warga di wilayah layanan dapat mengajukan permintaan pemasangan langsung melalui formulir pendaftaran resmi ASA.</p>
                    <x-button variant="accent" :href="url('/pengajuan?jenis=warga')" class="mt-4 w-full">Daftar Pasang Wifi</x-button>
                </div>
            </div>
        </section>
    @endif

    <section class="border-t border-border bg-surface" aria-labelledby="daftar-paket">
        <div class="container-site py-10 lg:py-16">
            <h2 id="daftar-paket" class="type-h2">Daftar Paket Referensi Wifi Dukodu</h2>
            <p class="mt-2 max-w-3xl text-ink-muted">Contoh paket kerja sama ASA dan THC sebagai acuan kapasitas dan tarif layanan internet rumah maupun usaha kecil.</p>

            @if ($packages === null)
                <x-state-error class="mt-6" title="Daftar paket belum dapat dimuat" message="Terjadi kendala saat memuat daftar paket. Silakan muat ulang halaman beberapa saat lagi.">
                    <x-button variant="outline" :href="route('kerja-sama-isp')">Muat ulang</x-button>
                </x-state-error>
            @else
                <div class="mt-6 flex flex-col gap-1 rounded-card border border-warning bg-warning-soft p-4 text-sm font-semibold text-warning sm:flex-row sm:justify-between sm:gap-4">
                    <p>{{ $settings->disclaimer_label }}. {{ $settings->tax_notice }}</p>
                    @if (filled($settings->effective_date_label))
                        <p class="shrink-0 text-ink">Berlaku per {{ $settings->effective_date_label }}</p>
                    @endif
                </div>

                @if ($packages->isEmpty())
                    <x-state-empty class="mt-6" title="Daftar paket sedang diperbarui" message="Silakan kembali beberapa saat lagi atau hubungi kami melalui formulir pengajuan." />
                @else
                    <div class="package-table-wrap mt-6 overflow-hidden rounded-card border border-border">
                        <table class="package-table">
                            <caption class="sr-only">Daftar paket referensi Wifi Dukodu</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Nama Paket</th>
                                    <th scope="col">Harga (Belum PPN 11%)</th>
                                    <th scope="col">Kapasitas Perangkat</th>
                                    <th scope="col">Contoh Kecepatan</th>
                                    <th scope="col">Fasilitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($packages as $package)
                                    <tr>
                                        <th scope="row">{{ $package->name }}</th>
                                        <td data-label="Harga (Belum PPN 11%)" class="font-semibold text-brand-blue">{{ $package->formattedPrice() }} / {{ $package->billing_period }}</td>
                                        <td data-label="Kapasitas Perangkat">{{ $package->device_range }}</td>
                                        <td data-label="Contoh Kecepatan" class="font-semibold text-brand-blue">{{ $package->speed_label }}</td>
                                        <td data-label="Fasilitas" class="text-ink-muted">{{ $package->facilities }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
