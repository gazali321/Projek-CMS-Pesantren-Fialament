<?php

namespace App\Filament\Resources\WebSetings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WebSetingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema

            ->components([
                Section::make('Hero Seting')
                    ->description('halaman yang akan muncul di paling atas')
                    ->schema([
                        TextInput::make('hero-title')
                            ->required(),
                        TextInput::make('hero_tahun')
                            ->required(),
                        TextInput::make('hero_deskripsi')
                            ->required(),
                        FileUpload::make('image_hero')
                            ->image()
                            ->directory('Hero')
                            ->imageEditor()
                            ->required(),
                        TextInput::make('tombol_texs')
                            ->label('Hubungi Pimpinan')
                            ->default('Hubungi')
                            ->required(),
                        TextInput::make('tombol_url')
                            
                            ->prefix('https://wa.me/62')
                            ->label('No Wa Pimpinan')
                            ->columnSpanFull()
                            ->required(),
                    ])->columns(2),
                Section::make('navigasi seting')
                    ->description('navigasi yang mengatur logo dan nama yayasan ')
                    ->schema([
                        TextInput::make('nav_title')
                            ->required(),
                        FileUpload::make('image_logo')
                            ->image()
                            ->directory('Logo')
                            ->imageEditor()
                            ->avatar()
                            ->required(),
                    ])->columns(2),

                Section::make('Footer Seting')
                    ->description('halaman yang mengatur tampilan di bawah')
                    ->schema([
                        TextInput::make('footer_title')
                            ->required(),
                        TextInput::make('footer_lokasi')
                            ->required(),
                        TextInput::make('footer_link')
                            ->required(),
                        TextInput::make('footer_kontak')
                            ->required(),
                        TextInput::make('footer_addres')
                            ->required(),
                        TextInput::make('footer_facbok')
                            ->required(),
                        TextInput::make('footer_tiktok')
                            ->required(),
                        TextInput::make('footer_instagram')
                            ->required(),
                        TextInput::make('footer_yutube')
                            ->required(),
                        TextInput::make('footer_hakcipta')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Repeater::make('stats')
                    ->label('Daftar Statistik Hero')
                    ->schema([
                        TextInput::make('angka')
                            ->label('Angka (Contoh: 200)')
                            ->required(),

                        TextInput::make('label')
                            ->label('Label (Contoh: Santri Aktif)')
                            ->required(),
                    ])
                    ->columns(2)
                    ->addActionLabel('Tambah Statistik Baru')
                    ->defaultItems(3)
                    ->columnSpanFull(), // Agar repeater-nya memanjang penuh ke samping

            ]);
    }
}
