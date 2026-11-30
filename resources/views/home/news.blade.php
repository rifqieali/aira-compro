<section class="container-site py-12 lg:py-20" aria-labelledby="berita-terbaru">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-3xl">
            <h2 id="berita-terbaru" class="type-h2">Berita dan Artikel Terbaru</h2>
            <p class="mt-2 text-ink-muted">Publikasi kegiatan, kemitraan infrastruktur internet, pengadaan perangkat, dan layanan dukungan TI PT Aira Sagara Abadi.</p>
        </div>
        <x-button variant="outline" :href="route('berita.index')" class="self-start">Semua Berita</x-button>
    </div>

    <div class="mt-8">
        @if ($articles->isEmpty())
            <x-state-empty title="Belum ada berita" message="Artikel yang diterbitkan akan tampil di sini." />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        @endif
    </div>
</section>
