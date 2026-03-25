<?php

namespace App\Filament\Resources\RequestStatusHistories;

use App\Filament\Resources\RequestStatusHistories\Pages\CreateRequestStatusHistory;
use App\Filament\Resources\RequestStatusHistories\Pages\EditRequestStatusHistory;
use App\Filament\Resources\RequestStatusHistories\Pages\ListRequestStatusHistories;
use App\Filament\Resources\RequestStatusHistories\Schemas\RequestStatusHistoryForm;
use App\Filament\Resources\RequestStatusHistories\Tables\RequestStatusHistoriesTable;
use App\Models\RequestStatusHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RequestStatusHistoryResource extends Resource
{
    protected static ?string $model = RequestStatusHistory::class;

    protected static ?string $recordTitleAttribute = 'new_status';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return 'سجل حالة';
    }

    public static function getPluralModelLabel(): string
    {
        return 'سجل حالات الطلبات';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'إدارة MRI';
    }

    public static function form(Schema $schema): Schema
    {
        return RequestStatusHistoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RequestStatusHistoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRequestStatusHistories::route('/'),
            'create' => CreateRequestStatusHistory::route('/create'),
            'edit' => EditRequestStatusHistory::route('/{record}/edit'),
        ];
    }
}
