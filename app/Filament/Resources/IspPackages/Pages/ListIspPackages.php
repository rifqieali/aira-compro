<?php

namespace App\Filament\Resources\IspPackages\Pages;

use App\Filament\Resources\IspPackages\IspPackageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIspPackages extends ListRecords
{
    protected static string $resource = IspPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
