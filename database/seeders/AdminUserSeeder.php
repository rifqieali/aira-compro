<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Credentials come from ADMIN_EMAIL / ADMIN_PASSWORD; nothing is created without them.
     */
    public function run(): void
    {
        $email = config('asa.admin.email');
        $password = config('asa.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD kosong: akun admin tidak dibuat.');

            return;
        }

        User::query()->updateOrCreate(['email' => $email], [
            'name' => 'Admin ASA',
            'password' => $password,
            'is_admin' => true,
        ]);
    }
}
