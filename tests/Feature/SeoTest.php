<?php

use App\Models\Article;
use Illuminate\Support\Facades\Route;

function publicPages(): array
{
    $article = Article::factory()->create(['title' => 'Artikel Uji', 'excerpt' => 'Ringkasan artikel uji.']);

    return ['/', '/tentang', '/layanan', '/kerja-sama-isp', '/pengajuan', '/berita', '/berita/'.$article->slug];
}

function metaDescription(string $html): string
{
    preg_match('/<meta name="description" content="([^"]*)"/', $html, $matches);

    return html_entity_decode($matches[1] ?? '');
}

it('gives every public page a branded title and a meta description', function () {
    foreach (publicPages() as $path) {
        $html = $this->get($path)->assertOk()->getContent();

        expect($html)->toMatch('/<title>[^<|]+ \| PT Aira Sagara Abadi<\/title>/')
            ->and(metaDescription($html))->not->toBe('', "description missing on {$path}");
    }
});

it('gives every public page its own meta description', function () {
    $descriptions = array_map(fn (string $path) => metaDescription($this->get($path)->getContent()), publicPages());

    expect(array_unique($descriptions))->toHaveCount(count($descriptions));
});

it('renders canonical, OpenGraph and Twitter tags with the default image', function () {
    $this->get('/tentang')
        ->assertSee('<link rel="canonical" href="'.url('/tentang').'">', false)
        ->assertSee('<meta property="og:locale" content="id_ID">', false)
        ->assertSee('<meta property="og:image" content="'.asset('images/hero-infra.png').'">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
});

it('uses the article title, excerpt and cover on the news detail page', function () {
    $article = Article::factory()->create([
        'title' => 'Perluasan Akses',
        'excerpt' => 'Ringkasan perluasan akses.',
        'cover_image_path' => 'images/news-banjarsari-wifi.png',
    ]);

    $this->get(route('berita.show', $article->slug))
        ->assertSee('<title>Perluasan Akses | PT Aira Sagara Abadi</title>', false)
        ->assertSee('<meta name="description" content="Ringkasan perluasan akses.">', false)
        ->assertSee('<meta property="og:image" content="'.asset('images/news-banjarsari-wifi.png').'">', false)
        ->assertSee('<meta property="og:type" content="article">', false);
});

it('embeds Organization JSON-LD on the home page without licence or brand claims', function () {
    $html = $this->get('/')->getContent();
    preg_match('/<script type="application\/ld\+json">(.+?)<\/script>/s', $html, $matches);
    $data = json_decode($matches[1], true);

    expect($data)->toMatchArray(['@type' => 'Organization', 'name' => 'PT Aira Sagara Abadi', 'email' => config('asa.email'), 'telephone' => config('asa.phone')])
        ->and($data['address']['addressLocality'])->toBe('Pandeglang')
        ->and($matches[1])->not->toContain('Dukodu')->not->toContain('Kominfo');
});

it('embeds Article JSON-LD on the news detail page', function () {
    $article = Article::factory()->create(['title' => 'Judul Artikel', 'published_at' => '2026-11-14 09:00:00']);
    $html = $this->get(route('berita.show', $article->slug))->getContent();
    preg_match('/<script type="application\/ld\+json">(.+?)<\/script>/s', $html, $matches);

    expect(json_decode($matches[1], true))->toMatchArray(['@type' => 'Article', 'headline' => 'Judul Artikel'])
        ->and(json_decode($matches[1], true)['datePublished'])->toStartWith('2026-11-14');
});

it('cannot be broken out of the JSON-LD script by an article title', function () {
    $article = Article::factory()->create(['title' => '</script><script>alert(1)</script>']);

    $this->get(route('berita.show', $article->slug))->assertDontSee('<script>alert(1)', false);
});

it('blocks the admin area in robots.txt and points to the sitemap', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: '.url('/sitemap.xml'));
});

it('lists public pages and published articles but not drafts in the sitemap', function () {
    $published = Article::factory()->create();
    $draft = Article::factory()->draft()->create();

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee(url('/kerja-sama-isp'))
        ->assertSee(route('berita.show', $published->slug))
        ->assertDontSee($draft->slug);
});

it('renders a themed 404 page with a way back home', function () {
    $this->get('/halaman-yang-tidak-ada')
        ->assertNotFound()
        ->assertSee('Halaman tidak ditemukan')
        ->assertSee('href="'.route('home').'"', false);
});

it('renders a themed 500 page when the server fails', function () {
    config(['app.debug' => false]);
    Route::get('/_boom', fn () => throw new RuntimeException('boom'));

    $this->get('/_boom')
        ->assertStatus(500)
        ->assertSee('Terjadi kendala pada server')
        ->assertSee('Kembali ke Beranda');
});
