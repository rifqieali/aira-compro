<?php

it('renders the home page in Indonesian with the company name', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('lang="id"', false)
        ->assertSee('PT Aira Sagara Abadi');
});

it('renders the main menu, the partnership CTA and the Dukodu service area', function () {
    $this->get('/')
        ->assertSee('href="'.url('/kerja-sama-isp').'"', false)
        ->assertSee('href="'.url('/pengajuan?jenis=mitra').'"', false)
        ->assertSee('aria-expanded="false"', false)
        ->assertSee('Area layanan Wifi Dukodu saat ini: Kec. Banjarsari, Kab. Lebak');
});

it('marks the current page in the menu', function () {
    $this->get('/')->assertSee('aria-current="page"', false);
});

it('returns 404 for the style guide outside the local environment', function () {
    $this->get('/_styleguide')->assertNotFound();
});

it('renders the style guide in the local environment', function () {
    $this->app['env'] = 'local';

    $this->get('/_styleguide')->assertOk()->assertSee('Komponen UI dan State');
});
