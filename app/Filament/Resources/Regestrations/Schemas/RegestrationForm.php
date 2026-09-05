<?php

namespace App\Filament\Resources\Regestrations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RegestrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('school_origin')
                    ->required(),
                TextInput::make('level')
                    ->required(),
                TextInput::make('whatsapp_number')
                    ->required(),
                TextInput::make('message')
                    ->required(),
                    //->autosize(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'dihubungi' => 'Di Hubungi',
                        'diterima' => 'Di Terima'
                    ])
                    ->required(),
            ]);
    }
}
