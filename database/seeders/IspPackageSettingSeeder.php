<?php

namespace Database\Seeders;

use App\Models\IspPackageSetting;
use Illuminate\Database\Seeder;

class IspPackageSettingSeeder extends Seeder
{
    public function run(): void
    {
        IspPackageSetting::query()->updateOrCreate(['id' => 1], [
            'disclaimer_label' => 'Contoh paket kerja sama ASA dan THC',
            'tax_notice' => 'Harga belum termasuk PPN 11%, dapat disesuaikan sewaktu-waktu.',
            'effective_date_label' => '1 Desember 2026',
            'service_area_text' => 'Kecamatan Banjarsari, Kabupaten Lebak, Banten',
        ]);
    }
}
