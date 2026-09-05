<?php

namespace App\Filament\Resources\Keluargas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KeluargaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                Select::make('kategori')
                    ->label('Kategori ')
                    ->options([
                        'pendiri'=>'Pendiri',
                        'pengurus'=>'Pengurus'
                    ])
                    ->required(),
                TextInput::make('peran')
                    ->required(),
                TextInput::make('tahun'),
                FileUpload::make('foto')
                    ->image()
                    ->imageEditor()
                    ->required()
                    ->directory('Keluarga'),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                Textarea::make('biografi')
                    ->columnSpanFull(),
                TextInput::make('urutan')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('status')
                    ->required(),
            ]);
    }
}
