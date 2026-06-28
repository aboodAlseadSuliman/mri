<?php

namespace App\Filament\Resources\DailyCapacities\Schemas;

use App\Models\Setting;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DailyCapacityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->label('اليوم')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('اليوم الذي تريد تخصيص سعة مختلفة له.'),
                TextInput::make('capacity')
                    ->label('السعة القصوى لهذا اليوم')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->default(fn () => Setting::dailyRequestCapacity())
                    ->helperText('عدد الحالات المسموح بقبولها في هذا اليوم. ضع 0 لإغلاق اليوم.'),
                Textarea::make('note')
                    ->label('ملاحظة')
                    ->columnSpanFull(),
            ]);
    }
}
