<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Hash;

it('creates one admin with a hashed password from the configured credentials', function () {
    config(['asa.admin.email' => 'admin@example.test', 'asa.admin.password' => 'rahasia-kuat-123']);

    $this->seed(AdminUserSeeder::class);
    $this->seed(AdminUserSeeder::class);

    $admin = User::where('email', 'admin@example.test')->sole();
    expect($admin->is_admin)->toBeTrue()
        ->and($admin->password)->not->toBe('rahasia-kuat-123')
        ->and(Hash::check('rahasia-kuat-123', $admin->password))->toBeTrue();
});

it('creates no account when the credentials are not configured', function () {
    config(['asa.admin.email' => null, 'asa.admin.password' => null]);

    $this->seed(AdminUserSeeder::class);

    expect(User::count())->toBe(0);
});
