<?php

namespace App\Filament\Resources\AboutMes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AboutMeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->directory('About')
                    ->imageEditor()
                    ->required(),
                TextInput::make('about_title')
                    ->required(),
                Textarea::make('about_deskripsi')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('about_tahun_ngabdi')
                    ->required(),
                TextInput::make('about_kata')
                    ->required(),
                Section::make('Fasilitas')
                    ->description('halaman yang akan muncul di about')
                    ->schema([
                        Repeater::make('stats')
                        ->label('daftar status')
                        ->schema([
                            TextInput::make('fitur')
                            ->required(),
                    ])
                        
                    ])
            ]);
    }
}
