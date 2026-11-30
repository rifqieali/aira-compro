<?php

use App\Models\Article;
use Illuminate\Support\Facades\Schema;

describe('index', function () {
    it('lists only live articles, newest first', function () {
        Article::factory()->create(['title' => 'Artikel Lama', 'published_at' => now()->subDays(5)]);
        Article::factory()->create(['title' => 'Artikel Baru', 'published_at' => now()->subDay()]);
        Article::factory()->draft()->create(['title' => 'Artikel Draf']);
        Article::factory()->create(['title' => 'Artikel Terjadwal', 'published_at' => now()->addDay()]);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSeeInOrder(['Artikel Baru', 'Artikel Lama'])
            ->assertDontSee('Artikel Draf')
            ->assertDontSee('Artikel Terjadwal');
    });

    it('shows a formatted Indonesian date and a link to each article', function () {
        $article = Article::factory()->create(['published_at' => '2026-11-14 09:00:00']);

        $this->get(route('berita.index'))
            ->assertSee('14 November 2026')
            ->assertSee(route('berita.show', $article->slug));
    });

    it('paginates nine articles per page', function () {
        Article::factory()->count(10)->create();

        $this->get(route('berita.index'))->assertViewHas('articles', fn ($articles) => $articles->count() === 9 && $articles->total() === 10);
        $this->get(route('berita.index', ['page' => 2]))->assertViewHas('articles', fn ($articles) => $articles->count() === 1);
    });

    it('shows an empty state when nothing is published', function () {
        Article::factory()->draft()->create();

        $this->get(route('berita.index'))->assertOk()->assertSee('Belum ada berita');
    });

    it('shows an error state instead of crashing when the articles cannot be loaded', function () {
        Schema::drop('articles');

        $this->get(route('berita.index'))->assertOk()->assertSee('Berita belum dapat dimuat');
    });
});

describe('show', function () {
    it('renders the article with title, date and a back link', function () {
        $article = Article::factory()->create(['title' => 'Perluasan Akses', 'content_markdown' => 'Paragraf **tebal**.', 'published_at' => '2026-11-14 09:00:00']);

        $this->get(route('berita.show', $article->slug))
            ->assertOk()
            ->assertSee('Perluasan Akses')
            ->assertSee('14 November 2026')
            ->assertSee('<strong>tebal</strong>', false)
            ->assertSee('href="'.route('berita.index').'"', false);
    });

    it('returns 404 for a draft article', function () {
        $draft = Article::factory()->draft()->create();

        $this->get(route('berita.show', $draft->slug))->assertNotFound();
    });

    it('returns 404 for an article scheduled in the future', function () {
        $scheduled = Article::factory()->create(['published_at' => now()->addDay()]);

        $this->get(route('berita.show', $scheduled->slug))->assertNotFound();
    });

    it('returns 404 for an unknown slug', function () {
        $this->get(route('berita.show', 'tidak-ada'))->assertNotFound();
    });

    it('strips raw HTML and unsafe links from the markdown', function () {
        $article = Article::factory()->create([
            'content_markdown' => "<script>alert('x')</script>\n\n<b onclick=\"x()\">mentah</b>\n\n[klik](javascript:alert(1))",
        ]);

        $this->get(route('berita.show', $article->slug))
            ->assertOk()
            ->assertDontSee('<script>alert', false)
            ->assertDontSee('<b onclick', false)
            ->assertDontSee('href="javascript:', false);
    });
});
