<?php

namespace App\Filament\Resources\MriRequests\Tables;

use App\Models\MriRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class MriRequestsTable
{
    public static function configure(Table $table): Table
    {
        // عرض مبسّط للطبيب المنفّذ: يُخفي بيانات الاستقبال افتراضياً ويُبرز ما يلزم للتنفيذ.
        $isRadiologist = (bool) auth()->user()?->isRadiologist();

        return $table
            ->columns([
                TextColumn::make('request_number')
                    ->label('رقم الطلب')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('patient.full_name')
                    ->label('المريض')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('mriType.name')
                    ->label('نوع الصورة')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('referring_doctor_name')
                    ->label('الطبيب المحول')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('receivedByUser.name')
                    ->label('الممرض المستلم')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: $isRadiologist),
                TextColumn::make('requested_at')
                    ->label('تاريخ الاستلام')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: $isRadiologist),
                TextColumn::make('expected_turn_number')
                    ->label('رقم الدور')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('acceptedByUser.name')
                    ->label('قَبِل الطلب')
                    ->visible(fn (): bool => (bool) auth()->user()?->isAdmin())
                    ->toggleable(),
                TextColumn::make('doneByUser.name')
                    ->label('نفّذ الطلب')
                    ->visible(fn (): bool => (bool) auth()->user()?->isAdmin())
                    ->toggleable(),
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
                    ->formatStateUsing(fn (string $state): string => MriRequest::getStatusLabel($state) ?? $state)
                    ->toggleable(),
                TextColumn::make('scheduled_at')
                    ->label('يوم الموعد')
                    ->date()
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
                // مواعيد اليوم: مفعّل افتراضياً للطبيب المنفّذ ليرى ما عليه تنفيذه اليوم.
                Filter::make('scheduled_today')
                    ->label('مواعيد اليوم فقط')
                    ->query(fn (Builder $query): Builder => $query->whereDate('scheduled_at', today()))
                    ->default($isRadiologist),
                // فلتر مرضى يوم محدّد: يختار الأدمن/الطبيب تاريخ موعد ويرى مرضاه.
                Filter::make('scheduled_on')
                    ->label('مرضى يوم محدّد')
                    ->schema([
                        DatePicker::make('date')
                            ->label('تاريخ الموعد'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['date'] ?? null,
                        fn (Builder $q, string $date): Builder => $q->whereDate('scheduled_at', $date),
                    ))
                    ->indicateUsing(fn (array $data): ?string => filled($data['date'] ?? null)
                        ? 'موعد: ' . Carbon::parse($data['date'])->translatedFormat('Y-m-d')
                        : null),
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
            ->recordActionsColumnLabel('العمليات')
            ->recordActions([
                Action::make('markAsDone')
                    ->label('تم الإنجاز')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->button()
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد إنجاز الطلب')
                    ->modalDescription('سيتم تغيير حالة الطلب إلى "تم التنفيذ" وتسجيل وقتك واسمك كمنفّذ للصورة.')
                    ->visible(fn (MriRequest $record): bool => auth()->user()?->can('complete', $record) ?? false)
                    ->action(fn (MriRequest $record) => $record->update([
                        'request_status' => MriRequest::STATUS_DONE,
                    ])),
                EditAction::make()
                    ->label('تعديل')
                    ->icon('heroicon-o-pencil-square')
                    ->button()
                    ->color('gray'),
            ])
            ->defaultSort('requested_at', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
