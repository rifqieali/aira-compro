<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            IspPackageSeeder::class,
            IspPackageSettingSeeder::class,
            ArticleSeeder::class,
            SubmissionSeeder::class,
        ]);
    }
}
