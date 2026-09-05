<?php

namespace App\Filament\Resources\Regestrations\Pages;

use App\Filament\Resources\Regestrations\RegestrationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRegestration extends EditRecord
{
    protected static string $resource = RegestrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
