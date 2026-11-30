<?php

use App\Models\Article;
use App\Models\IspPackageSetting;

it('renders exactly three equal business-line cards', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Kerja Sama Penyediaan ISP')
        ->assertSee('Pengadaan Laptop &amp; Komputer', false)
        ->assertSee('IT Outsourcing')
        ->assertSee('data-line', false);

    expect(substr_count($this->get('/')->getContent(), 'data-line'))->toBe(3);
});

it('points every call to action at the right URL', function (string $href) {
    $this->get('/')->assertSee('href="'.url($href).'"', false);
})->with([
    'partner form' => '/pengajuan?jenis=mitra',
    'resident form' => '/pengajuan?jenis=warga',
    'all services' => '/layanan',
    'isp scheme' => '/kerja-sama-isp',
    'procurement detail' => '/layanan#pengadaan',
    'outsourcing detail' => '/layanan#it-outsourcing',
]);

it('shows the three newest published articles and never a draft', function () {
    Article::factory()->create(['title' => 'Berita Satu', 'published_at' => now()->subDays(4)]);
    Article::factory()->create(['title' => 'Berita Dua', 'published_at' => now()->subDays(3)]);
    Article::factory()->create(['title' => 'Berita Tiga', 'published_at' => now()->subDays(2)]);
    Article::factory()->create(['title' => 'Berita Empat', 'published_at' => now()->subDay()]);
    Article::factory()->draft()->create(['title' => 'Berita Draf']);

    $this->get('/')
        ->assertSeeInOrder(['Berita Empat', 'Berita Tiga', 'Berita Dua'])
        ->assertDontSee('Berita Satu')
        ->assertDontSee('Berita Draf')
        ->assertSee(route('berita.index'));
});

it('shows an empty state when there are no articles', function () {
    $this->get('/')->assertSee('Belum ada berita');
});

it('prints the service area from the package settings', function () {
    IspPackageSetting::factory()->create(['service_area_text' => 'Kecamatan Contoh, Kabupaten Uji']);

    $this->get('/')->assertSee('Area layanan portofolio Wifi Dukodu saat ini: Kecamatan Contoh, Kabupaten Uji');
});

it('shows the preview notice bar and example captions while the preview flag is on', function () {
    config(['asa.show_preview_notice' => true]);

    $this->get('/')->assertSee('Pratinjau Desain Website')->assertSee('Ilustrasi contoh:');
});

it('hides the preview notice bar and example captions when the preview flag is off', function () {
    config(['asa.show_preview_notice' => false]);

    $this->get('/')->assertDontSee('Pratinjau Desain Website')->assertDontSee('Ilustrasi contoh');
});
