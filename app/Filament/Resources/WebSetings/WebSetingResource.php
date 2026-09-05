<?php

namespace App\Filament\Resources\WebSetings;

use App\Filament\Resources\WebSetings\Pages\CreateWebSeting;
use App\Filament\Resources\WebSetings\Pages\EditWebSeting;
use App\Filament\Resources\WebSetings\Pages\ListWebSetings;
use App\Filament\Resources\WebSetings\Schemas\WebSetingForm;
use App\Filament\Resources\WebSetings\Tables\WebSetingsTable;
use App\Models\WebSeting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WebSetingResource extends Resource
{
    protected static ?string $model = WebSeting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'hero-title';

    public static function form(Schema $schema): Schema
    {
        return WebSetingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WebSetingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWebSetings::route('/'),
            'create' => CreateWebSeting::route('/create'),
            'edit' => EditWebSeting::route('/{record}/edit'),
        ];
    }
    // Hanya boleh membuat data jika belum ada
    public static function canCreate(): bool
    {
        return WebSeting::count() === 0;
    }

    // Tidak boleh menghapus satu data
    public static function canDelete($record): bool
    {
        return false;
    }

    // Tidak boleh menghapus banyak data
    public static function canDeleteAny(): bool
    {
        return false;
    }
}
