<?php

namespace App\Filament\Resources\MriRequests;

use App\Filament\Resources\MriRequests\Pages\CreateMriRequest;
use App\Filament\Resources\MriRequests\Pages\EditMriRequest;
use App\Filament\Resources\MriRequests\Pages\ListMriRequests;
use App\Filament\Resources\MriRequests\Schemas\MriRequestForm;
use App\Filament\Resources\MriRequests\Tables\MriRequestsTable;
use App\Models\MriRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MriRequestResource extends Resource
{
    protected static ?string $model = MriRequest::class;

    protected static ?string $recordTitleAttribute = 'request_number';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'طلب MRI';
    }

    public static function getPluralModelLabel(): string
    {
        return 'طلبات MRI';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'إدارة MRI';
    }

    public static function form(Schema $schema): Schema
    {
        return MriRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MriRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMriRequests::route('/'),
            'create' => CreateMriRequest::route('/create'),
            'edit' => EditMriRequest::route('/{record}/edit'),
        ];
    }
}
