<?php

namespace App\Filament\Resources\MriRequests\Pages;

use App\Filament\Resources\MriRequests\MriRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMriRequest extends EditRecord
{
    protected static string $resource = MriRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
