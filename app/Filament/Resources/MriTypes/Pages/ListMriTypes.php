<?php

namespace App\Filament\Resources\MriTypes\Pages;

use App\Filament\Resources\MriTypes\MriTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMriTypes extends ListRecords
{
    protected static string $resource = MriTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
