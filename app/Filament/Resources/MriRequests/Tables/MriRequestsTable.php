<?php

namespace App\Filament\Resources\MriRequests\Tables;

use App\Models\MriRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MriRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('request_number')
                    ->label('رقم الطلب')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('patient.full_name')
                    ->label('المريض')
                    ->searchable(),
                TextColumn::make('mriType.name')
                    ->label('نوع الصورة')
                    ->searchable(),
                TextColumn::make('referring_doctor_name')
                    ->label('الطبيب المحول')
                    ->searchable(),
                TextColumn::make('receivedByUser.name')
                    ->label('الممرض المستلم')
                    ->searchable(),
                TextColumn::make('requested_at')
                    ->label('تاريخ الاستلام')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expected_turn_number')
                    ->label('رقم الدور')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('priority_level')
                    ->label('الأولوية')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'urgent' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'urgent' => 'عاجل',
                        default => 'عادي',
                    }),
                TextColumn::make('request_status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => MriRequest::getStatusColor($state))
                    ->formatStateUsing(fn (string $state): string => MriRequest::getStatusLabel($state) ?? $state),
                TextColumn::make('scheduled_at')
                    ->label('تاريخ الموعد')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('appointment_time')
                    ->label('وقت الموعد')
                    ->time('H:i')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('done_at')
                    ->label('وقت الإنجاز')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('تاريخ الإدخال')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('request_status')
                    ->label('الحالة')
                    ->options(MriRequest::getStatusOptions()),
                SelectFilter::make('priority_level')
                    ->label('الأولوية')
                    ->options([
                        'normal' => 'عادي',
                        'urgent' => 'عاجل',
                    ]),
                SelectFilter::make('mri_type_id')
                    ->label('نوع الصورة')
                    ->relationship('mriType', 'name'),
                SelectFilter::make('received_by_user_id')
                    ->label('الممرض المستلم')
                    ->relationship('receivedByUser', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('requested_at', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
