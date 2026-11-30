@extends('layouts.app')

@section('title', $article->title)
@section('description', \Illuminate\Support\Str::limit($article->excerpt, 160))
@section('og_type', 'article')
@if ($article->coverUrl())
    @section('og_image', $article->coverUrl())
@endif

@section('meta')
    <x-json-ld :data="array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->excerpt,
        'image' => $article->coverUrl(),
        'datePublished' => $article->published_at->toIso8601String(),
        'dateModified' => $article->updated_at->toIso8601String(),
        'mainEntityOfPage' => url()->current(),
        'author' => ['@type' => 'Organization', 'name' => config('asa.name')],
        'publisher' => ['@type' => 'Organization', 'name' => config('asa.name')],
    ])" />
@endsection

@section('content')
    <div class="container-site py-10 lg:py-14">
        <div class="mx-auto max-w-[760px]">
            <x-button variant="subtle" :href="route('berita.index')">Kembali ke Berita</x-button>

            <article class="mt-6 rounded-card border border-border bg-surface p-5 sm:p-10">
                <x-tag variant="info">Terbit | <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->publishedDateLabel() }}</time></x-tag>
                <h1 class="type-h1 mt-4 text-brand-navy">{{ $article->title }}</h1>

                @if ($article->coverUrl())
                    <x-photo-card :src="$article->coverUrl()" :alt="'Gambar sampul: '.$article->title" caption="Dokumentasi kegiatan perusahaan" :lazy="false" class="mt-6" />
                @endif

                <div class="article-body mt-6">{!! $article->contentHtml() !!}</div>

                <div class="mt-8 flex flex-col gap-4 border-t border-border pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm font-semibold text-ink">Ingin menanyakan layanan atau kerja sama terkait artikel ini?</p>
                    <x-button :href="url('/pengajuan?jenis=mitra')">Ajukan Kerja Sama ISP</x-button>
                </div>
            </article>
        </div>
    </div>
@endsection
