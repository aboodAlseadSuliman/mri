<?php

namespace App\Filament\Resources\DailyCapacities\Pages;

use App\Filament\Resources\DailyCapacities\DailyCapacityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDailyCapacities extends ListRecords
{
    protected static string $resource = DailyCapacityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
