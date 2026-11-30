<?php

namespace Database\Factories;

use App\Enums\SubmissionType;
use App\Models\Submission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_code' => '#ASA-'.now()->year.'-'.fake()->unique()->numerify('####'),
            'type' => SubmissionType::IspPartnership,
            'full_name' => fake()->name(),
            'phone' => '0812'.fake()->numerify('########'),
            'email' => fake()->safeEmail(),
            'company_name' => fake()->company(),
            'role_title' => fake()->jobTitle(),
            'target_area' => 'Kecamatan Cikulur, Kabupaten Lebak',
            'message' => fake()->sentence(12),
        ];
    }

    public function wifiRegistration(): static
    {
        return $this->state([
            'type' => SubmissionType::WifiRegistration,
            'company_name' => null,
            'role_title' => null,
            'target_area' => null,
            'message' => null,
            'install_address' => 'Kp. '.fake()->word().' RT 02 RW 01',
            'district' => 'Banjarsari',
            'village' => fake()->word(),
            'selected_package_name' => 'Dukodu Basic',
            'notes' => null,
        ]);
    }
}
