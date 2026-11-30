<?php

namespace App\Filament\Resources\Submissions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SubmissionInfolist
{
    /**
     * Columns of the other mode are empty, so hiding blank entries leaves only what is relevant.
     */
    public static function configure(Schema $schema): Schema
    {
        $entries = [
            'reference_code' => 'Kode referensi',
            'created_at' => 'Waktu masuk',
            'type' => 'Jenis',
            'full_name' => 'Nama pemohon',
            'phone' => 'Telepon / WhatsApp',
            'email' => 'Email',
            'company_name' => 'Nama perusahaan',
            'role_title' => 'Jabatan',
            'target_area' => 'Wilayah sasaran',
            'message' => 'Pesan',
            'install_address' => 'Alamat pemasangan',
            'district' => 'Kecamatan',
            'village' => 'Desa / Kelurahan',
            'selected_package_name' => 'Paket dipilih',
            'notes' => 'Catatan',
            'ip_address' => 'Alamat IP',
        ];

        return $schema->components(
            collect($entries)->map(
                fn (string $label, string $name) => TextEntry::make($name)
                    ->label($label)
                    ->visible(fn (mixed $state) => filled($state))
                    ->when($name === 'type', fn (TextEntry $entry) => $entry->badge())
                    ->when($name === 'created_at', fn (TextEntry $entry) => $entry->dateTime('j F Y H:i'))
            )->values()->all()
        );
    }
}
