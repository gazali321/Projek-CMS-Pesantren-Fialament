<?php

namespace App\Filament\Resources\WebSetings\Pages;

use App\Filament\Resources\WebSetings\WebSetingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\WebSetings\Pages\EditWebSeting;
use App\Models\WebSeting;
class ListWebSetings extends ListRecords
{
    protected static string $resource = WebSetingResource::class;
     public function mount(): void
    {
        parent::mount();

        $webSeting = WebSeting::first();

        if ($webSeting) {
            $this->redirect(
                EditWebSeting::getUrl([
                    'record' => $webSeting,
                ])
            );
        }
    }
    protected function getHeaderActions(): array
    {
        return [
           // CreateAction::make(),
        ];
    }
}
