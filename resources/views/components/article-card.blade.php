@props(['article'])

<article {{ $attributes->class('flex flex-col overflow-hidden rounded-card border border-border bg-surface') }}>
    @if ($article->coverUrl())
        <x-photo-card :src="$article->coverUrl()" alt="" caption="Dokumentasi kegiatan perusahaan" radius="rounded-none" :framed="false" class="border-b border-border" />
    @endif
    <div class="flex flex-1 flex-col gap-2 p-5">
        <time datetime="{{ $article->published_at->toDateString() }}" class="text-xs font-semibold text-ink-subtle">{{ $article->publishedDateLabel() }}</time>
        <h3 class="type-h3 text-ink">
            <a href="{{ route('berita.show', $article->slug) }}" class="hover:text-brand-blue">{{ $article->title }}</a>
        </h3>
        <p class="text-sm text-ink-muted">{{ $article->excerpt }}</p>
        <a href="{{ route('berita.show', $article->slug) }}" aria-label="Baca Artikel: {{ $article->title }}" class="mt-auto inline-flex min-h-11 items-center pt-2 text-sm font-semibold text-brand-blue hover:underline">Baca Artikel</a>
    </div>
</article>
