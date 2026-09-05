<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                FileUpload::make('image')
                    ->image()
                    ->required()
                    ->directory('Gallery'),
                TextInput::make('kategori')
                    ->required(),
                Select::make('span')
                    ->label('Ukuran Gambar di Galeri')
                    ->options([
                        '' => 'Kecil / Standar (1x1)',
                        'col-span-2' => 'Lebar ke Samping (2x1)',
                        'row-span-2' => 'Panjang ke Bawah (1x2)',
                        'col-span-2 row-span-2' => 'Sangat Besar (2x2)',
                    ])
                    ->nullable(),
                
            ]);
    }
}
