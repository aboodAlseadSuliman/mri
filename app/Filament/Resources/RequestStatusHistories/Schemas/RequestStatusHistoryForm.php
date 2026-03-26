<?php

namespace App\Filament\Resources\RequestStatusHistories\Schemas;

use App\Models\MriRequest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RequestStatusHistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('mri_request_id')
                    ->label('الطلب')
                    ->relationship('mriRequest', 'request_number')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('old_status')
                    ->label('الحالة السابقة')
                    ->options(MriRequest::getStatusOptions())
                    ->native(false),
                Select::make('new_status')
                    ->label('الحالة الجديدة')
                    ->options(MriRequest::getStatusOptions())
                    ->native(false)
                    ->required(),
                Select::make('changed_by_user_id')
                    ->label('تم التعديل بواسطة')
                    ->relationship('changedByUser', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn () => auth()->id()),
                Textarea::make('change_note')
                    ->label('ملاحظة')
                    ->columnSpanFull(),
            ]);
    }
}
