<?php

it('renders the about page with every value taken from config', function () {
    config([
        'asa.address' => 'Jl. Uji Coba No. 1, Pandeglang',
        'asa.director' => 'Direktur Uji',
        'asa.nib' => '1234567890123',
        'asa.phone' => '0811-0000-1111',
        'asa.email' => 'uji@example.test',
        'asa.instagram' => '@akunuji',
        'asa.hours' => 'Setiap hari, 09.00 - 15.00 WIB',
    ]);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('Identitas Badan Hukum')
        ->assertSee('Kontak Resmi &amp; Jam Layanan', false)
        ->assertSee('Jl. Uji Coba No. 1, Pandeglang')
        ->assertSee('Direktur Uji')
        ->assertSee('1234567890123')
        ->assertSee('0811-0000-1111')
        ->assertSee('uji@example.test')
        ->assertSee('@akunuji')
        ->assertSee('Setiap hari, 09.00 - 15.00 WIB')
        ->assertSee('href="'.url('/pengajuan').'"', false);
});

it('renders the services page with three anchored sections', function () {
    $this->get('/layanan')
        ->assertOk()
        ->assertSee('id="isp"', false)
        ->assertSee('id="pengadaan"', false)
        ->assertSee('id="it-outsourcing"', false)
        ->assertSee('href="'.url('/kerja-sama-isp').'"', false);
});

it('has no standalone contact page', function () {
    $this->get('/kontak')->assertNotFound();
});
