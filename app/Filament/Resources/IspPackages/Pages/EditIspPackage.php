<?php

namespace App\Filament\Resources\IspPackages\Pages;

use App\Filament\Resources\IspPackages\IspPackageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIspPackage extends EditRecord
{
    protected static string $resource = IspPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
