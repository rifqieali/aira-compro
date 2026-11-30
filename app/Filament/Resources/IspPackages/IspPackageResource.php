<?php

namespace App\Filament\Resources\IspPackages;

use App\Filament\Resources\IspPackages\Pages\CreateIspPackage;
use App\Filament\Resources\IspPackages\Pages\EditIspPackage;
use App\Filament\Resources\IspPackages\Pages\ListIspPackages;
use App\Filament\Resources\IspPackages\Schemas\IspPackageForm;
use App\Filament\Resources\IspPackages\Tables\IspPackagesTable;
use App\Models\IspPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IspPackageResource extends Resource
{
    protected static ?string $model = IspPackage::class;

    protected static ?string $slug = 'paket';

    protected static ?string $navigationLabel = 'Paket ISP';

    protected static ?string $modelLabel = 'paket ISP';

    protected static ?string $pluralModelLabel = 'paket ISP';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWifi;

    public static function form(Schema $schema): Schema
    {
        return IspPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IspPackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIspPackages::route('/'),
            'create' => CreateIspPackage::route('/create'),
            'edit' => EditIspPackage::route('/{record}/edit'),
        ];
    }
}
