<?php

namespace App\Filament\Pages;

use App\Models\IspPackageSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageIspPackageSettings extends Page
{
    protected const FIELDS = ['disclaimer_label', 'tax_notice', 'effective_date_label', 'service_area_text'];

    protected static ?string $slug = 'keterangan-paket';

    protected static ?string $navigationLabel = 'Keterangan Paket';

    protected static ?string $title = 'Keterangan Paket';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(IspPackageSetting::current()->only(self::FIELDS));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('disclaimer_label')->label('Label contoh paket')->required()->maxLength(255),
                Textarea::make('tax_notice')->label('Keterangan PPN')->required()->maxLength(500)->rows(2),
                TextInput::make('effective_date_label')->label('Tanggal berlaku')->required()->maxLength(100)
                    ->helperText('Ditulis apa adanya, misalnya "1 Desember 2026".'),
                TextInput::make('service_area_text')->label('Area layanan')->required()->maxLength(255),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan')->submit('save')->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        IspPackageSetting::current()->update($this->form->getState());

        Notification::make()->success()->title('Keterangan paket tersimpan')->send();
    }
}
