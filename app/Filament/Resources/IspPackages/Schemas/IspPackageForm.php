<?php

namespace App\Filament\Resources\IspPackages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class IspPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama paket')->required()->maxLength(255),
                TextInput::make('price_idr')->label('Harga sebelum PPN')->required()->integer()->minValue(0)->prefix('Rp'),
                TextInput::make('billing_period')->label('Periode tagih')->required()->default('bulan')->maxLength(50),
                TextInput::make('device_range')->label('Kapasitas perangkat')->required()->maxLength(100)->placeholder('5-6 perangkat'),
                TextInput::make('speed_label')->label('Contoh kecepatan')->required()->maxLength(100)->placeholder('20 Mbps'),
                TextInput::make('sort_order')->label('Urutan')->required()->integer()->minValue(0)->default(0),
                Textarea::make('facilities')->label('Fasilitas')->required()->rows(3)->columnSpanFull(),
                Toggle::make('is_active')->label('Tampilkan di situs')->default(true),
            ]);
    }
}
