<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class CapacitySettings extends Page
{
    /**
     * أيام الأسبوع بترميز Carbon (0=الأحد ... 6=السبت).
     */
    public const WEEKDAYS = [
        6 => 'السبت',
        0 => 'الأحد',
        1 => 'الإثنين',
        2 => 'الثلاثاء',
        3 => 'الأربعاء',
        4 => 'الخميس',
        5 => 'الجمعة',
    ];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 8;

    protected string $view = 'filament.pages.capacity-settings';

    public static function getNavigationGroup(): ?string
    {
        return 'الإعدادات';
    }

    public static function getNavigationLabel(): string
    {
        return 'السعة اليومية الافتراضية';
    }

    public function getTitle(): string
    {
        return 'السعة اليومية الافتراضية';
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function getDailyCapacity(): int
    {
        return Setting::dailyRequestCapacity();
    }

    /**
     * أسماء أيام العطلة الأسبوعية المختارة، أو لا شيء.
     */
    public function getWeeklyHolidayLabels(): string
    {
        $days = Setting::weeklyHolidays();

        if (empty($days)) {
            return 'لا يوجد';
        }

        return collect($days)
            ->map(fn (int $day): string => self::WEEKDAYS[$day] ?? (string) $day)
            ->implode('، ');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('editWeeklyHolidays')
                ->label('أيام العطل الأسبوعية')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->color('gray')
                ->fillForm(fn (): array => [
                    'weekly_holidays' => Setting::weeklyHolidays(),
                ])
                ->schema([
                    CheckboxList::make('weekly_holidays')
                        ->label('الأيام التي لا يعمل فيها الرنين أسبوعياً')
                        ->options(self::WEEKDAYS)
                        ->columns(2)
                        ->helperText('تُستثنى هذه الأيام تلقائياً من جدولة المواعيد ولا يمكن قبول حالات فيها.'),
                ])
                ->action(function (array $data): void {
                    Setting::setWeeklyHolidays($data['weekly_holidays'] ?? []);

                    Notification::make()
                        ->title('تم تحديث أيام العطل الأسبوعية')
                        ->success()
                        ->send();
                }),
            Action::make('edit')
                ->label('تعديل الحد الأقصى')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->fillForm(fn (): array => [
                    'daily_request_capacity' => Setting::dailyRequestCapacity(),
                ])
                ->schema([
                    TextInput::make('daily_request_capacity')
                        ->label('الحد الأقصى لعدد الحالات يومياً')
                        ->numeric()
                        ->minValue(0)
                        ->required()
                        ->helperText('يُطبّق على كل الأيام ما لم يُحدَّد استثناء ليوم معيّن.'),
                ])
                ->action(function (array $data): void {
                    Setting::set(Setting::DAILY_REQUEST_CAPACITY, (int) $data['daily_request_capacity']);

                    Notification::make()
                        ->title('تم تحديث السعة اليومية الافتراضية')
                        ->success()
                        ->send();
                }),
        ];
    }
}
