<?php

namespace App\Filament\Resources\DailyCapacities;

use App\Filament\Resources\DailyCapacities\Pages\CreateDailyCapacity;
use App\Filament\Resources\DailyCapacities\Pages\EditDailyCapacity;
use App\Filament\Resources\DailyCapacities\Pages\ListDailyCapacities;
use App\Filament\Resources\DailyCapacities\Schemas\DailyCapacityForm;
use App\Filament\Resources\DailyCapacities\Tables\DailyCapacitiesTable;
use App\Models\DailyCapacity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DailyCapacityResource extends Resource
{
    protected static ?string $model = DailyCapacity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 9;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function getModelLabel(): string
    {
        return 'سعة يوم';
    }

    public static function getPluralModelLabel(): string
    {
        return 'سعة الأيام (استثناءات)';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'الإعدادات';
    }

    public static function form(Schema $schema): Schema
    {
        return DailyCapacityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DailyCapacitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDailyCapacities::route('/'),
            'create' => CreateDailyCapacity::route('/create'),
            'edit' => EditDailyCapacity::route('/{record}/edit'),
        ];
    }
}
