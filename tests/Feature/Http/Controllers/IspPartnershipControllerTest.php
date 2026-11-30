<?php

use App\Models\IspPackage;
use App\Models\IspPackageSetting;
use Illuminate\Support\Facades\Schema;

it('shows the ASA and THC relationship sentence exactly', function () {
    IspPackageSetting::factory()->create();

    $this->get('/kerja-sama-isp')
        ->assertOk()
        ->assertSee('Layanan internet Wifi Dukodu dihadirkan oleh PT Aira Sagara Abadi bersama PT Trans Hybrid Communication.');
});

it('lists only active packages in sort order with a formatted price', function () {
    IspPackage::factory()->create(['name' => 'Paket Kedua', 'sort_order' => 2, 'price_idr' => 199000, 'billing_period' => 'bulan']);
    IspPackage::factory()->create(['name' => 'Paket Pertama', 'sort_order' => 1, 'price_idr' => 175000]);
    IspPackage::factory()->inactive()->create(['name' => 'Paket Mati']);

    $this->get('/kerja-sama-isp')
        ->assertSeeInOrder(['Paket Pertama', 'Rp175.000 / bulan', 'Paket Kedua', 'Rp199.000 / bulan'])
        ->assertDontSee('Paket Mati');
});

it('prints the disclaimer, tax notice, effective date and service area from the settings', function () {
    IspPackage::factory()->create();
    IspPackageSetting::factory()->create([
        'disclaimer_label' => 'Label Uji',
        'tax_notice' => 'PPN uji berlaku.',
        'effective_date_label' => '1 Januari 2027',
        'service_area_text' => 'Kecamatan Uji, Kabupaten Contoh',
    ]);

    $this->get('/kerja-sama-isp')
        ->assertSee('Label Uji. PPN uji berlaku.')
        ->assertSee('Berlaku per 1 Januari 2027')
        ->assertSee('Kecamatan Uji, Kabupaten Contoh');
});

it('points both calls to action at the right form mode', function () {
    $this->get('/kerja-sama-isp')
        ->assertSee('href="'.url('/pengajuan?jenis=mitra').'"', false)
        ->assertSee('href="'.url('/pengajuan?jenis=warga').'"', false);
});

it('never claims a Kominfo licence or shows Dukodu or THC logos', function () {
    IspPackage::factory()->create();

    $this->get('/kerja-sama-isp')
        ->assertDontSee('Kominfo', false)
        ->assertDontSee('logo-dukodu', false)
        ->assertDontSee('logo-thc', false);
});

it('shows an empty state when no package is active', function () {
    IspPackage::factory()->inactive()->create();

    $this->get('/kerja-sama-isp')->assertOk()->assertSee('Daftar paket sedang diperbarui');
});

it('shows an error state instead of crashing when packages cannot be loaded', function () {
    Schema::drop('isp_packages');

    $this->get('/kerja-sama-isp')->assertOk()->assertSee('Daftar paket belum dapat dimuat');
});
