<?php

namespace App\Filament\Resources\Holidays\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HolidaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->label('يوم العطلة')
                    ->date()
                    ->sortable(),
                TextColumn::make('date')
                    ->label('اليوم')
                    ->formatStateUsing(fn ($state): string => $state?->translatedFormat('l') ?? '—'),
                TextColumn::make('reason')
                    ->label('السبب')
                    ->limit(60)
                    ->placeholder('—'),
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
