<?php

namespace App\Filament\Resources\RequestStatusHistories\Pages;

use App\Filament\Resources\RequestStatusHistories\RequestStatusHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRequestStatusHistory extends EditRecord
{
    protected static string $resource = RequestStatusHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
