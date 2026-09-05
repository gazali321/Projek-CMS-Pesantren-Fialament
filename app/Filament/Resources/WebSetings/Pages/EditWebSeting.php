<?php

namespace App\Filament\Resources\WebSetings\Pages;

use App\Filament\Resources\WebSetings\WebSetingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWebSeting extends EditRecord
{
    protected static string $resource = WebSetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
