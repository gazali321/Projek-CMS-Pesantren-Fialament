<?php

namespace App\Filament\Resources\VisiMisis\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VisiMisiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Visi Misi')
                    ->description('halaman visi dan misi')
                    ->schema([
                        Textarea::make('visi')
                            ->required()
                            ->columnSpanFull(),

                        Repeater::make('misi')
                            ->label('list misi')
                            ->schema([
                            TextInput::make('list')
                            ->required(), 
                            ])
                        
                    ]),
                Section::make('Nilai Pesantren')
                    ->description('halaman Input list Niali')
                    ->schema([
                     TextInput::make('title')
                    ->required(),
                TextInput::make('deskripsi')
                    ->required(),
                 Repeater::make('point')
                            ->label('list Nilai')
                            ->schema([
                            TextInput::make('judul')
                            ->required(),
                            TextInput::make('deskripsi')
                            ->required(),
                            TextInput::make('icon')
                            ->required(), 
                            ])
                    ])
               
            ]);
    }
}
