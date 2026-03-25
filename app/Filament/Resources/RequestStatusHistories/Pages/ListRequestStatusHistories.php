<?php

namespace App\Filament\Resources\RequestStatusHistories\Pages;

use App\Filament\Resources\RequestStatusHistories\RequestStatusHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRequestStatusHistories extends ListRecords
{
    protected static string $resource = RequestStatusHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
