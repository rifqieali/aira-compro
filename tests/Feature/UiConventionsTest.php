<?php

use Illuminate\Support\Facades\File;

/**
 * @return array<int, string>
 */
function frontendSourceFiles(): array
{
    return collect([resource_path('css'), resource_path('views'), resource_path('js'), public_path('css/asa-admin-fonts.css')])
        ->flatMap(fn (string $path) => is_dir($path) ? File::allFiles($path) : [new SplFileInfo($path)])
        ->map(fn (SplFileInfo $file) => $file->getPathname())
        ->all();
}

it('uses neither the Inter font nor the retired teal colours in the frontend sources', function () {
    foreach (frontendSourceFiles() as $file) {
        expect(file_get_contents($file))
            ->not->toMatch('/\bInter\b/')
            ->not->toMatch('/#(0D7377|5EEAD4|E3F4F4)/i');
    }
});

it('does not leak internal requirement codes into rendered pages', function () {
    foreach (publicPages() as $path) {
        expect($this->get($path)->getContent())->not->toMatch('/\b(FR|BR)-\d+|\bBRD\b|\bPRD\b/');
    }
});

it('gives every image an alt attribute and explicit dimensions', function () {
    foreach (publicPages() as $path) {
        preg_match_all('/<img\b[^>]*>/', $this->get($path)->getContent(), $images);

        foreach ($images[0] as $image) {
            expect($image)->toContain(' alt=')->toContain(' width=')->toContain(' height=');
        }
    }
});

it('associates every visible form control on the submission form with a label', function () {
    foreach (['/pengajuan', '/pengajuan?jenis=warga'] as $path) {
        $html = $this->get($path)->getContent();
        preg_match_all('/<(?:input|select|textarea)\b[^>]*>/', $html, $controls);

        foreach ($controls[0] as $control) {
            if (str_contains($control, 'type="hidden"')) {
                continue;
            }

            preg_match('/\bid="([^"]+)"/', $control, $id);
            expect($html)->toContain('for="'.$id[1].'"');
        }
    }
});

it('loads the hero image eagerly and the business-line images lazily', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toMatch('/<img[^>]+hero-infra\.png[^>]+fetchpriority="high"/')
        ->and($html)->toMatch('/<img[^>]+service-isp-wifi\.png[^>]+loading="lazy"/');
});
