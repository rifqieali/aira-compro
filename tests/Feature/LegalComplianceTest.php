<?php

use App\Models\IspPackage;

const ALLOWED_IMAGES = [
    'logo-asa-mark.png', 'logo-asa-full.png', 'hero-infra.png', 'office-pandeglang.png',
    'service-isp-wifi.png', 'service-hardware.png', 'service-outsourcing.png',
    'news-banjarsari-wifi.png', 'news-procurement.png', 'news-support.png',
];

it('never claims a Kominfo licence on any public page', function () {
    IspPackage::factory()->create();

    foreach (publicPages() as $path) {
        expect($this->get($path)->getContent())->not->toContain('Kominfo');
    }
});

it('shows no Dukodu or THC logo, only the approved ASA images', function () {
    foreach (publicPages() as $path) {
        preg_match_all('/<img[^>]+src="([^"]+)"/', $this->get($path)->getContent(), $matches);

        foreach ($matches[1] as $src) {
            expect(ALLOWED_IMAGES)->toContain(basename($src));
        }
    }
});

it('states the Dukodu service area only as Banjarsari in Lebak', function () {
    foreach (['/', '/kerja-sama-isp'] as $path) {
        $html = $this->get($path)->getContent();
        preg_match_all('/[Aa]rea layanan [^<:]*saat ini: [^<]*/', $html, $matches);

        expect($matches[0])->not->toBeEmpty();
        foreach ($matches[0] as $statement) {
            expect($statement)->toContain('Banjarsari')->not->toContain('Pandeglang');
        }
    }
});

it('returns 404 for routes outside the project scope', function (string $path) {
    $this->get($path)->assertNotFound();
})->with(['/kontak', '/keranjang', '/cek-jangkauan', '/tagihan']);
