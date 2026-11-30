<?php

use App\Models\Article;
use App\Models\IspPackage;
use App\Models\IspPackageSetting;
use App\Models\Submission;
use Database\Seeders\DatabaseSeeder;

test('published scope returns only live articles, newest first', function () {
    $old = Article::factory()->create(['published_at' => now()->subDays(3)]);
    $new = Article::factory()->create(['published_at' => now()->subDay()]);
    Article::factory()->draft()->create();
    Article::factory()->create(['published_at' => now()->addDay()]);

    expect(Article::published()->pluck('id')->all())->toBe([$new->id, $old->id]);
});

test('active scope returns only active packages ordered by sort_order', function () {
    $second = IspPackage::factory()->create(['sort_order' => 2]);
    $first = IspPackage::factory()->create(['sort_order' => 1]);
    IspPackage::factory()->inactive()->create();

    expect(IspPackage::active()->pluck('id')->all())->toBe([$first->id, $second->id]);
});

test('settings current() returns the singleton row with id 1', function () {
    expect(IspPackageSetting::current()->id)->toBe(1)
        ->and(IspPackageSetting::current()->service_area_text)->toBe('Kecamatan Banjarsari, Kabupaten Lebak, Banten');

    IspPackageSetting::current()->update(['tax_notice' => 'Diubah']);

    expect(IspPackageSetting::count())->toBe(1)
        ->and(IspPackageSetting::current()->tax_notice)->toBe('Diubah');
});

test('reference codes are sequential per year and restart on a new year', function () {
    $this->travelTo('2026-12-30 10:00:00');
    expect(Submission::createWithReference(['type' => 'isp_partnership', 'full_name' => 'A', 'phone' => '0812'])->reference_code)->toBe('#ASA-2026-001')
        ->and(Submission::createWithReference(['type' => 'isp_partnership', 'full_name' => 'B', 'phone' => '0812'])->reference_code)->toBe('#ASA-2026-002');

    $this->travelTo('2027-01-02 10:00:00');
    expect(Submission::generateReferenceCode())->toBe('#ASA-2027-001');

    $this->travelTo('2026-12-31 10:00:00');
    expect(Submission::generateReferenceCode())->toBe('#ASA-2026-003');
});

test('reference sequence keeps counting past 999', function () {
    $this->travelTo('2026-06-01');
    Submission::factory()->create(['reference_code' => '#ASA-2026-999']);

    expect(Submission::generateReferenceCode())->toBe('#ASA-2026-1000');
});

test('the seeders populate realistic data', function () {
    $this->seed(DatabaseSeeder::class);

    expect(IspPackage::active()->count())->toBe(3)
        ->and(Article::published()->count())->toBe(3)
        ->and(Article::count())->toBe(4)
        ->and(Submission::count())->toBe(6)
        ->and(IspPackageSetting::current()->service_area_text)->toBe('Kecamatan Banjarsari, Kabupaten Lebak, Banten');
});
