<?php

namespace App\Filament\Resources\MriRequests\Schemas;

use App\Models\MriRequest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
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
                        \Filament\Forms\Components\DatePicker::make('birth_date')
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
                \Filament\Forms\Components\DateTimePicker::make('requested_at')
                    ->label('وقت استلام الطلب')
                    ->default(now())
                    ->required(),
                TextInput::make('expected_turn_number')
                    ->label('رقم الدور المتوقع')
                    ->numeric()
                    ->minValue(1)
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('يتم توليد رقم الدور تلقائيًا عند تحديد تاريخ الموعد والحفظ.'),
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
                    ->options(MriRequest::getStatusOptions())
                    ->native(false)
                    ->live()
                    ->required()
                    ->default(MriRequest::STATUS_PENDING),
                Textarea::make('rejection_reason')
                    ->label('سبب الرفض')
                    ->visible(fn (Get $get): bool => $get('request_status') === MriRequest::STATUS_REJECTED)
                    ->columnSpanFull(),
                \Filament\Forms\Components\DatePicker::make('scheduled_at')
                    ->label('تاريخ الموعد المحدد')
                    ->visible(fn (Get $get): bool => in_array($get('request_status'), [MriRequest::STATUS_ACCEPTED, MriRequest::STATUS_DONE], true)),
                TimePicker::make('appointment_time')
                    ->label('وقت الموعد')
                    ->seconds(false)
                    ->visible(fn (Get $get): bool => in_array($get('request_status'), [MriRequest::STATUS_ACCEPTED, MriRequest::STATUS_DONE], true)),
                \Filament\Forms\Components\DateTimePicker::make('done_at')
                    ->label('وقت الإنجاز'),
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ]);
    }
}
