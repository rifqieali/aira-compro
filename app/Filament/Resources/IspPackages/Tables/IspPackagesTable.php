<?php

namespace App\Filament\Resources\IspPackages\Tables;

use App\Models\IspPackage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class IspPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama paket')->searchable(),
                TextColumn::make('price_idr')->label('Harga')->state(fn (IspPackage $record) => $record->formattedPrice()),
                TextColumn::make('billing_period')->label('Periode'),
                TextColumn::make('device_range')->label('Kapasitas perangkat'),
                TextColumn::make('speed_label')->label('Kecepatan'),
                ToggleColumn::make('is_active')->label('Aktif'),
                TextColumn::make('sort_order')->label('Urutan'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada paket ISP')
            ->emptyStateDescription('Tambahkan paket agar tampil di halaman Kerja Sama ISP.');
    }
}
