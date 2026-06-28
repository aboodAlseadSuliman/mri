<?php

namespace App\Filament\Resources\Holidays\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HolidayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->label('يوم العطلة')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->minDate(today())
                    ->helperText('عند الحفظ تُزاح كل المواعيد المجدولة في هذا اليوم أو بعده يوماً واحداً للأمام.'),
                TextInput::make('reason')
                    ->label('السبب')
                    ->maxLength(255)
                    ->placeholder('مثال: عطلة رأس السنة'),
            ]);
    }
}
