<?php

namespace App\Filament\Resources\Posts\Schemas;

use DateTime;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Select::make('category')
                    ->label('Kategori Post')
                    ->options([
                        'Pengumuman'=>'pengumuman',
                        'Kegiatan'=>'kegiatan',
                        'Prestasi'=>'prestasi',
                    ])
                    ->required(),
                Textarea::make('summary')
                    ->required(),
                Textarea::make('content')
                    ->required()
                    ->autosize(),
                DateTimePicker::make('published_at')
                    ->required()
                    ->seconds(false),
                FileUpload::make('image')
                    ->image()
                    ->required()
                    ->directory('Post'),
            ]);
    }
}
