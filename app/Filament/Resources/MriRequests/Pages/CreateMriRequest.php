<?php

namespace App\Filament\Resources\MriRequests\Pages;

use App\Filament\Resources\MriRequests\MriRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMriRequest extends CreateRecord
{
    protected static string $resource = MriRequestResource::class;

    /**
     * بعد استقبال الطلب يعود المستخدم إلى القائمة (الممرض لا يملك صلاحية التعديل).
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
