<?php

namespace App\Filament\Resources\Submissions\Tables;

use App\Enums\SubmissionType;
use App\Models\Submission;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_code')
                    ->label('Kode referensi')
                    ->searchable()
                    ->extraAttributes(['style' => "font-family:'IBM Plex Mono',ui-monospace,monospace;font-size:12px"]),
                TextColumn::make('created_at')->label('Waktu masuk')->dateTime('j M Y H:i')->sortable(),
                TextColumn::make('full_name')->label('Nama pemohon')->searchable(),
                TextColumn::make('type')->label('Jenis')->badge(),
                TextColumn::make('region')
                    ->label('Wilayah')
                    ->state(fn (Submission $record) => $record->type === SubmissionType::IspPartnership ? $record->target_area : $record->district),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordAction(ViewAction::class)
            ->recordActions([
                ViewAction::make()->label('Lihat rincian')->slideOver(),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada pengajuan masuk')
            ->emptyStateDescription('Pengajuan dari formulir di situs akan tampil di sini.');
    }
}
