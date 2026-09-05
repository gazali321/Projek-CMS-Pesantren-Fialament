<?php

namespace App\Filament\Resources\Sejarahs\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SejarahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                MarkdownEditor::make('deskripsi')
                    ->required()
                     ->toolbarButtons([
                        ['bold', 'italic',  'link'],
                        ['heading'],
                        [ 'codeBlock', 'bulletList', 'orderedList'],
                        
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
