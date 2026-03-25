<?php

namespace App\Filament\Resources\MriRequests\Pages;

use App\Filament\Resources\MriRequests\MriRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMriRequests extends ListRecords
{
    protected static string $resource = MriRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
