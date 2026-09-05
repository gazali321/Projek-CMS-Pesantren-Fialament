<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('origin')
                    ->required(),
                Textarea::make('quote')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('photo')
                    ->required()
                    ->imageEditor()
                    ->directory('Testimoni'),
            ]);
    }
}
