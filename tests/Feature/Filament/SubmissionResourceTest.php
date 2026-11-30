<?php

use App\Filament\Resources\Submissions\Pages\ListSubmissions;
use App\Models\Submission;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

it('redirects guests away from the inbox', function () {
    $this->get('/admin/pengajuan')->assertRedirect('/admin/login');
});

describe('as admin', function () {
    beforeEach(function () {
        $this->actingAs(User::factory()->admin()->create());
    });

    it('lands on the inbox when opening the panel', function () {
        $this->get('/admin')->assertRedirect('/admin/pengajuan');
    });

    it('filters submissions by type with the tabs', function () {
        $partners = Submission::factory()->count(2)->create();
        $residents = Submission::factory()->wifiRegistration()->count(3)->create();

        Livewire::test(ListSubmissions::class)
            ->assertCanSeeTableRecords($partners->concat($residents))
            ->set('activeTab', 'mitra')
            ->assertCanSeeTableRecords($partners)
            ->assertCanNotSeeTableRecords($residents)
            ->set('activeTab', 'warga')
            ->assertCanSeeTableRecords($residents)
            ->assertCountTableRecords(3);
    });

    it('shows the target area for partners and the district for residents', function () {
        Submission::factory()->create(['target_area' => 'Kecamatan Cikulur']);
        Submission::factory()->wifiRegistration()->create(['district' => 'Banjarsari']);

        Livewire::test(ListSubmissions::class)
            ->assertSee('Kecamatan Cikulur')
            ->assertSee('Banjarsari');
    });

    it('lists the newest submission first', function () {
        $older = Submission::factory()->create(['created_at' => now()->subDay()]);
        $newer = Submission::factory()->create();

        Livewire::test(ListSubmissions::class)->assertCanSeeTableRecords([$newer, $older], inOrder: true);
    });

    it('opens the detail panel with only the fields of the submission type', function () {
        $resident = Submission::factory()->wifiRegistration()->create(['install_address' => 'Kp. Cibuntu RT 03']);

        Livewire::test(ListSubmissions::class)
            ->mountAction(TestAction::make('view')->table($resident))
            ->assertMountedActionModalSee(['Kp. Cibuntu RT 03', 'Pendaftaran Warga'])
            ->assertMountedActionModalDontSee('Nama perusahaan');
    });

    it('shows an Indonesian empty state when there are no submissions', function () {
        Livewire::test(ListSubmissions::class)->assertSee('Belum ada pengajuan masuk');
    });

    it('deletes a submission after confirmation', function () {
        $submission = Submission::factory()->create();

        Livewire::test(ListSubmissions::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($submission));

        $this->assertModelMissing($submission);
    });

    it('offers neither create nor edit', function () {
        $submission = Submission::factory()->create();

        $this->get('/admin/pengajuan/create')->assertNotFound();
        $this->get("/admin/pengajuan/{$submission->getKey()}/edit")->assertNotFound();
    });
});
