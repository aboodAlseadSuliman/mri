<?php

namespace App\Filament\Resources\MriRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MriRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('request_number')
                    ->label('رقم الطلب')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => 'MRI-' . now()->format('YmdHisv')),
                Select::make('patient_id')
                    ->label('المريض')
                    ->relationship('patient', 'full_name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('first_name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('father_name')
                            ->label('اسم الأب')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->label('الكنية')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('national_id')
                            ->label('الرقم الوطني')
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('mobile')
                            ->label('رقم الجوال')
                            ->tel()
                            ->maxLength(50),
                        Select::make('gender')
                            ->label('الجنس')
                            ->options([
                                'male' => 'ذكر',
                                'female' => 'أنثى',
                            ])
                            ->native(false),
                        DatePicker::make('birth_date')
                            ->label('تاريخ الميلاد'),
                        Textarea::make('address')
                            ->label('العنوان')
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->label('ملاحظات')
                            ->columnSpanFull(),
                    ])
                    ->required(),
                Select::make('mri_type_id')
                    ->label('نوع الصورة')
                    ->relationship('mriType', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('referring_doctor_name')
                    ->label('الطبيب المحول')
                    ->required()
                    ->maxLength(255),
                Select::make('received_by_user_id')
                    ->label('الممرض المستلم')
                    ->relationship('receivedByUser', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn () => auth()->id())
                    ->required(),
                DateTimePicker::make('requested_at')
                    ->label('وقت استلام الطلب')
                    ->default(now())
                    ->required(),
                DatePicker::make('expected_turn_date')
                    ->label('التاريخ المتوقع للدور'),
                TextInput::make('expected_turn_number')
                    ->label('رقم الدور المتوقع')
                    ->numeric()
                    ->minValue(1),
                Select::make('priority_level')
                    ->label('الأولوية')
                    ->options([
                        'normal' => 'عادي',
                        'urgent' => 'عاجل',
                    ])
                    ->native(false)
                    ->required()
                    ->default('normal'),
                Select::make('request_status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'accepted' => 'مقبول',
                        'rejected' => 'مرفوض',
                        'scheduled' => 'مجدول',
                        'done' => 'تم التنفيذ',
                        'cancelled' => 'ملغي',
                    ])
                    ->native(false)
                    ->live()
                    ->required()
                    ->default('pending'),
                Textarea::make('rejection_reason')
                    ->label('سبب الرفض')
                    ->visible(fn (Get $get): bool => $get('request_status') === 'rejected')
                    ->columnSpanFull(),
                DateTimePicker::make('scheduled_at')
                    ->label('موعد التنفيذ'),
                DateTimePicker::make('done_at')
                    ->label('وقت الإنجاز'),
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ]);
    }
}
