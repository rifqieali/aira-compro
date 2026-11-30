<?php

use App\Models\User;
use Filament\Auth\Pages\Login;
use Livewire\Livewire;

it('redirects guests from the admin panel to the login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/berita')->assertRedirect('/admin/login');
});

it('returns 403 for authenticated users who are not admins', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/berita')
        ->assertForbidden();
});

it('lets admins into the panel', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get('/admin/berita')
        ->assertOk();
});

it('shows a validation error for wrong login credentials', function () {
    $admin = User::factory()->admin()->create();

    Livewire::test(Login::class)
        ->fillForm(['email' => $admin->email, 'password' => 'salah-password'])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

it('does not offer public registration or password reset', function () {
    $this->get('/admin/register')->assertNotFound();
    $this->get('/admin/password-reset/request')->assertNotFound();
});
