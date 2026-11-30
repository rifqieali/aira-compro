<?php

namespace Database\Factories;

use App\Models\IspPackageSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IspPackageSetting>
 */
class IspPackageSettingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => 1,
            'disclaimer_label' => 'Contoh paket kerja sama ASA dan THC',
            'tax_notice' => 'Harga belum termasuk PPN 11%, dapat disesuaikan sewaktu-waktu.',
            'effective_date_label' => '1 Desember 2026',
            'service_area_text' => 'Kecamatan Banjarsari, Kabupaten Lebak, Banten',
        ];
    }
}
