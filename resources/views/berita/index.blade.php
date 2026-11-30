@extends('layouts.app')

@section('title', 'Berita dan Artikel')
@section('description', 'Berita dan artikel PT Aira Sagara Abadi tentang kemitraan ISP, pengadaan perangkat, dan layanan dukungan TI.')

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="container-site py-10 lg:py-14">
            <h1 class="type-h1">Berita dan Artikel PT Aira Sagara Abadi</h1>
            <p class="type-lead mt-3 max-w-3xl text-ink-muted">Dokumentasi kegiatan resmi perusahaan, kemitraan layanan internet, pengadaan perangkat keras, serta pemeliharaan sistem klien.</p>
        </div>
    </section>

    <section class="container-site py-10 lg:py-14">
        @if ($articles === null)
            <x-state-error title="Berita belum dapat dimuat" message="Terjadi kendala saat memuat berita. Silakan muat ulang halaman beberapa saat lagi.">
                <x-button variant="outline" :href="route('berita.index')">Muat ulang</x-button>
            </x-state-error>
        @elseif ($articles->isEmpty())
            <x-state-empty title="Belum ada berita" message="Artikel yang diterbitkan akan tampil di halaman ini." />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
            <div class="mt-10">{{ $articles->links('pagination.asa') }}</div>
        @endif
    </section>
@endsection
