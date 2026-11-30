<?php

namespace App\Filament\Resources\Submissions\Pages;

use App\Enums\SubmissionType;
use App\Filament\Resources\Submissions\SubmissionResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListSubmissions extends ListRecords
{
    protected static string $resource = SubmissionResource::class;

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua Pengajuan'),
            'mitra' => Tab::make('Kerja Sama ISP')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', SubmissionType::IspPartnership)),
            'warga' => Tab::make('Pendaftaran Warga')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', SubmissionType::WifiRegistration)),
        ];
    }
}
