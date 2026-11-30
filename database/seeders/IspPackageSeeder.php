<?php

namespace Database\Seeders;

use App\Models\IspPackage;
use Illuminate\Database\Seeder;

class IspPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['Dukodu Basic', 175000, '5-6 perangkat', '20 Mbps'],
            ['Dukodu Pro', 199000, '6-7 perangkat', '30 Mbps'],
            ['Dukodu Ultra', 250000, '7-8 perangkat', '50 Mbps'],
        ];

        foreach ($packages as $index => [$name, $price, $devices, $speed]) {
            IspPackage::query()->updateOrCreate(['name' => $name], [
                'price_idr' => $price,
                'billing_period' => 'bulan',
                'device_range' => $devices,
                'speed_label' => $speed,
                'facilities' => 'Kuota tak terbatas, modem WiFi, gratis instalasi',
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
