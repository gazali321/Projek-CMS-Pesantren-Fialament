<?php

namespace App\Filament\Resources\Regestrations\Pages;

use App\Filament\Resources\Regestrations\RegestrationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRegestrations extends ListRecords
{
    protected static string $resource = RegestrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
