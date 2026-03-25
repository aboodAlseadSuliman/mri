<?php

namespace App\Filament\Resources\Patients\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                    ->maxLength(50),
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
            ]);
    }
}
