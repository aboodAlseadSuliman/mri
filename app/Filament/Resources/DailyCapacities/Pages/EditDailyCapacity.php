<?php

namespace App\Filament\Resources\DailyCapacities\Pages;

use App\Filament\Resources\DailyCapacities\DailyCapacityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDailyCapacity extends EditRecord
{
    protected static string $resource = DailyCapacityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
