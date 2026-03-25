<?php

namespace App\Filament\Resources\MriTypes;

use App\Filament\Resources\MriTypes\Pages\CreateMriType;
use App\Filament\Resources\MriTypes\Pages\EditMriType;
use App\Filament\Resources\MriTypes\Pages\ListMriTypes;
use App\Filament\Resources\MriTypes\Schemas\MriTypeForm;
use App\Filament\Resources\MriTypes\Tables\MriTypesTable;
use App\Models\MriType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MriTypeResource extends Resource
{
    protected static ?string $model = MriType::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return 'نوع صورة';
    }

    public static function getPluralModelLabel(): string
    {
        return 'أنواع صور MRI';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'إدارة MRI';
    }

    public static function form(Schema $schema): Schema
    {
        return MriTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MriTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMriTypes::route('/'),
            'create' => CreateMriType::route('/create'),
            'edit' => EditMriType::route('/{record}/edit'),
        ];
    }
}
