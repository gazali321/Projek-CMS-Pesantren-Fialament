<?php

namespace App\Filament\Resources\Regestrations;

use App\Filament\Resources\Regestrations\Pages\CreateRegestration;
use App\Filament\Resources\Regestrations\Pages\EditRegestration;
use App\Filament\Resources\Regestrations\Pages\ListRegestrations;
use App\Filament\Resources\Regestrations\Schemas\RegestrationForm;
use App\Filament\Resources\Regestrations\Tables\RegestrationsTable;
use App\Models\Registration;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RegestrationResource extends Resource
{
    protected static ?string $model = Registration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return RegestrationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegestrationsTable::configure($table);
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
            'index' => ListRegestrations::route('/'),
            'create' => CreateRegestration::route('/create'),
            'edit' => EditRegestration::route('/{record}/edit'),
        ];
    }
}
