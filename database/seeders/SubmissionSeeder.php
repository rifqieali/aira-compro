<?php

namespace Database\Seeders;

use App\Models\Submission;
use Illuminate\Database\Seeder;

class SubmissionSeeder extends Seeder
{
    public function run(): void
    {
        if (Submission::query()->exists()) {
            return;
        }

        Submission::unguard();

        $partners = [
            ['Siti Rahmawati', '081284502210', 'CV Nusa Jaringan', 'Direktur', 'Kecamatan Cimanggu, Kabupaten Pandeglang'],
            ['Budi Hartono', '081310002345', 'PT Karya Lintas Data', 'Manajer Operasional', 'Kecamatan Malingping, Kabupaten Lebak'],
            ['Andi Setiawan', '085711223344', 'Koperasi Warga Mandiri', 'Ketua', 'Kecamatan Cibaliung, Kabupaten Pandeglang'],
        ];

        foreach ($partners as $i => [$name, $phone, $company, $role, $area]) {
            Submission::createWithReference([
                'type' => 'isp_partnership',
                'full_name' => $name,
                'phone' => $phone,
                'email' => null,
                'company_name' => $company,
                'role_title' => $role,
                'target_area' => $area,
                'message' => 'Ingin mempelajari skema kemitraan penyediaan ISP.',
                'created_at' => now()->subDays(6 - $i),
            ]);
        }

        $residents = [
            ['Ahmad Fauzi', '081355667788', 'Kp. Cibuntu RT 03 RW 01', 'Banjarsari', 'Cibuntu', 'Dukodu Basic'],
            ['Nur Aisyah', '082199887766', 'Kp. Sukamaju RT 01 RW 02', 'Banjarsari', 'Sukamaju', 'Dukodu Pro'],
            ['Dedi Kurniawan', '087812345678', 'Kp. Cikatomas RT 05 RW 03', 'Banjarsari', 'Cikatomas', null],
        ];

        foreach ($residents as $i => [$name, $phone, $address, $district, $village, $package]) {
            Submission::createWithReference([
                'type' => 'wifi_registration',
                'full_name' => $name,
                'phone' => $phone,
                'install_address' => $address,
                'district' => $district,
                'village' => $village,
                'selected_package_name' => $package,
                'created_at' => now()->subDays(3 - $i),
            ]);
        }

        Submission::reguard();
    }
}
