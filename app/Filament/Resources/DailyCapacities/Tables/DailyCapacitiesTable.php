<?php

namespace App\Filament\Resources\DailyCapacities\Tables;

use App\Models\MriRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DailyCapacitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->label('اليوم')
                    ->date()
                    ->sortable(),
                TextColumn::make('capacity')
                    ->label('السعة القصوى')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('booked')
                    ->label('المحجوز حالياً')
                    ->state(fn ($record): int => MriRequest::scheduledCountForDate($record->date))
                    ->badge()
                    ->color(fn ($state, $record): string => $state >= $record->capacity ? 'danger' : 'success'),
                TextColumn::make('note')
                    ->label('ملاحظة')
                    ->limit(40)
                    ->toggleable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('date', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
