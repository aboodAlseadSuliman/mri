<?php

namespace App\Filament\Resources\RequestStatusHistories\Tables;

use App\Models\MriRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RequestStatusHistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mriRequest.request_number')
                    ->label('رقم الطلب')
                    ->searchable(),
                TextColumn::make('mriRequest.patient.full_name')
                    ->label('المريض')
                    ->searchable(),
                TextColumn::make('old_status')
                    ->label('الحالة السابقة')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => MriRequest::getStatusLabel($state)),
                TextColumn::make('new_status')
                    ->label('الحالة الجديدة')
                    ->badge()
                    ->color(fn (string $state): string => MriRequest::getStatusColor($state))
                    ->formatStateUsing(fn (string $state): string => MriRequest::getStatusLabel($state) ?? $state),
                TextColumn::make('changedByUser.name')
                    ->label('تم التعديل بواسطة')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('وقت التغيير')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('old_status')
                    ->label('الحالة السابقة')
                    ->options(MriRequest::getStatusOptions()),
                SelectFilter::make('new_status')
                    ->label('الحالة الجديدة')
                    ->options(MriRequest::getStatusOptions()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
