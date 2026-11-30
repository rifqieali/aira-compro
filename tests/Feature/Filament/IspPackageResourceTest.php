<?php

use App\Filament\Pages\ManageIspPackageSettings;
use App\Filament\Resources\IspPackages\Pages\CreateIspPackage;
use App\Filament\Resources\IspPackages\Pages\EditIspPackage;
use App\Filament\Resources\IspPackages\Pages\ListIspPackages;
use App\Models\IspPackage;
use App\Models\IspPackageSetting;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Livewire\Livewire;

function validPackageData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Dukodu Basic',
        'price_idr' => 175000,
        'billing_period' => 'bulan',
        'device_range' => '5-6 perangkat',
        'speed_label' => '20 Mbps',
        'facilities' => 'Kuota tak terbatas, modem WiFi, gratis instalasi',
        'sort_order' => 1,
        'is_active' => true,
    ], $overrides);
}

it('redirects guests away from the package pages', function () {
    $this->get('/admin/paket')->assertRedirect('/admin/login');
    $this->get('/admin/keterangan-paket')->assertRedirect('/admin/login');
});

describe('as admin', function () {
    beforeEach(function () {
        $this->actingAs(User::factory()->admin()->create());
    });

    it('lists packages with a formatted Rupiah price', function () {
        $package = IspPackage::factory()->create(['price_idr' => 175000]);

        Livewire::test(ListIspPackages::class)
            ->assertCanSeeTableRecords([$package])
            ->assertSee('Rp175.000');
    });

    it('shows an Indonesian empty state when there are no packages', function () {
        Livewire::test(ListIspPackages::class)->assertSee('Belum ada paket ISP');
    });

    it('creates a package that then shows up in the active scope', function () {
        Livewire::test(CreateIspPackage::class)
            ->fillForm(validPackageData())
            ->call('create')
            ->assertHasNoFormErrors();

        expect(IspPackage::active()->sole())
            ->name->toBe('Dukodu Basic')
            ->price_idr->toBe(175000);
    });

    it('rejects missing name and speed, and a negative or fractional price', function (array $overrides, string $field) {
        Livewire::test(CreateIspPackage::class)
            ->fillForm(validPackageData($overrides))
            ->call('create')
            ->assertHasFormErrors([$field]);
    })->with([
        'missing name' => [['name' => null], 'name'],
        'missing speed' => [['speed_label' => null], 'speed_label'],
        'negative price' => [['price_idr' => -1], 'price_idr'],
        'fractional price' => [['price_idr' => '175000.5'], 'price_idr'],
    ]);

    it('updates a package and hides it from the active scope when deactivated', function () {
        $package = IspPackage::factory()->create();

        Livewire::test(EditIspPackage::class, ['record' => $package->getKey()])
            ->fillForm(['name' => 'Dukodu Pro', 'is_active' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($package->refresh()->name)->toBe('Dukodu Pro')
            ->and(IspPackage::active()->count())->toBe(0);
    });

    it('deletes a package after confirmation', function () {
        $package = IspPackage::factory()->create();

        Livewire::test(EditIspPackage::class, ['record' => $package->getKey()])
            ->callAction(DeleteAction::class);

        $this->assertModelMissing($package);
    });

    it('saves the package notes into the singleton settings row', function () {
        Livewire::test(ManageIspPackageSettings::class)
            ->fillForm([
                'disclaimer_label' => 'Label baru',
                'tax_notice' => 'PPN diubah.',
                'effective_date_label' => '1 Januari 2027',
                'service_area_text' => 'Kecamatan Banjarsari, Kabupaten Lebak, Banten',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified('Keterangan paket tersimpan');

        expect(IspPackageSetting::count())->toBe(1)
            ->and(IspPackageSetting::current())
            ->disclaimer_label->toBe('Label baru')
            ->effective_date_label->toBe('1 Januari 2027');
    });

    it('requires every settings field', function () {
        Livewire::test(ManageIspPackageSettings::class)
            ->fillForm(['disclaimer_label' => null, 'tax_notice' => null, 'effective_date_label' => null, 'service_area_text' => null])
            ->call('save')
            ->assertHasFormErrors(['disclaimer_label' => 'required', 'tax_notice' => 'required', 'effective_date_label' => 'required', 'service_area_text' => 'required']);
    });
});
