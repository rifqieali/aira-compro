<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Enums\ArticleStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    private const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                        if (($get('slug') ?? '') === Str::slug($old ?? '')) {
                            $set('slug', Str::slug($state ?? ''));
                        }
                    }),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->unique(ignoreRecord: true)
                    ->helperText('Dipakai pada alamat artikel, misalnya /berita/judul-artikel.'),
                Textarea::make('excerpt')
                    ->label('Ringkasan')
                    ->required()
                    ->maxLength(500)
                    ->rows(3)
                    ->columnSpanFull(),
                MarkdownEditor::make('content_markdown')
                    ->label('Isi artikel')
                    ->required()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('articles/content')
                    ->fileAttachmentsAcceptedFileTypes(self::IMAGE_TYPES)
                    ->fileAttachmentsMaxSize(2048)
                    ->columnSpanFull(),
                FileUpload::make('cover_image_path')
                    ->label('Gambar sampul')
                    ->disk('public')
                    ->directory('articles')
                    ->visibility('public')
                    ->acceptedFileTypes(self::IMAGE_TYPES)
                    ->maxSize(2048)
                    ->imagePreviewHeight('160')
                    ->helperText('JPG, PNG, atau WebP. Maksimal 2 MB.'),
                Select::make('status')
                    ->label('Status')
                    ->options(ArticleStatus::class)
                    ->default(ArticleStatus::Draft)
                    ->required()
                    ->native(false),
                DateTimePicker::make('published_at')
                    ->label('Tanggal terbit')
                    ->helperText('Kosongkan untuk memakai waktu saat artikel diterbitkan.'),
            ]);
    }
}
