<?php

namespace App\Filament\Resources\MriTypes\Pages;

use App\Filament\Resources\MriTypes\MriTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMriType extends EditRecord
{
    protected static string $resource = MriTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
