<?php

namespace App\Filament\Resources\WebSetings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WebSetingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('hero-title')
                    ->searchable(),
                TextColumn::make('hero_tahun')
                    ->searchable(),
                TextColumn::make('hero_deskripsi')
                    ->searchable(),
                ImageColumn::make('image_hero'),
                TextColumn::make('tombol_texs')
                    ->searchable(),
                TextColumn::make('tombol_url')
                    ->searchable(),
                TextColumn::make('nav_title')
                    ->searchable(),
                ImageColumn::make('image_logo'),
                TextColumn::make('footer_title')
                    ->searchable(),
                TextColumn::make('footer_lokasi')
                    ->searchable(),
                TextColumn::make('footer_link')
                    ->searchable(),
                TextColumn::make('footer_kontak')
                    ->searchable(),
                TextColumn::make('footer_addres')
                    ->searchable(),
                TextColumn::make('footer_facbok')
                    ->searchable(),
                TextColumn::make('footer_tiktok')
                    ->searchable(),
                TextColumn::make('footer_instagram')
                    ->searchable(),
                TextColumn::make('footer_yutube')
                    ->searchable(),
                TextColumn::make('footer_hakcipta')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
           
    }
}
