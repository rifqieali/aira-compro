<?php

namespace Database\Factories;

use App\Models\IspPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IspPackage>
 */
class IspPackageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Dukodu '.fake()->unique()->word(),
            'price_idr' => fake()->numberBetween(100, 300) * 1000,
            'billing_period' => 'bulan',
            'device_range' => '5-6 perangkat',
            'speed_label' => fake()->randomElement([20, 30, 50]).' Mbps',
            'facilities' => 'Kuota tak terbatas, modem WiFi, gratis instalasi',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
