<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable([
    'date',
    'reason',
])]
class Holiday extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // عند إضافة عطلة جديدة على يوم فيه مواعيد: نزيح كل المواعيد القادمة يوماً
        // واحداً (مع تخطّي أيام العطل)، فيصبح يوم العطلة فارغاً.
        static::created(function (Holiday $holiday): void {
            MriRequest::shiftAppointmentsForHoliday($holiday->date);
        });
    }

    /**
     * هل اليوم عطلة؟ (عطلة أسبوعية متكررة أو عطلة طارئة مسجّلة).
     */
    public static function isHoliday(mixed $date): bool
    {
        $day = Carbon::parse($date);

        if (in_array($day->dayOfWeek, Setting::weeklyHolidays(), true)) {
            return true;
        }

        return static::query()->whereDate('date', $day->toDateString())->exists();
    }
}
