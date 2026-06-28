<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable([
    'key',
    'value',
])]
class Setting extends Model
{
    public const DAILY_REQUEST_CAPACITY = 'daily_request_capacity';

    public const DEFAULT_DAILY_REQUEST_CAPACITY = 40;

    public const WEEKLY_HOLIDAYS = 'weekly_holidays';

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            return static::query()->where('key', $key)->value('value') ?? $default;
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);

        Cache::forget("setting.{$key}");
    }

    public static function dailyRequestCapacity(): int
    {
        return (int) static::get(static::DAILY_REQUEST_CAPACITY, static::DEFAULT_DAILY_REQUEST_CAPACITY);
    }

    /**
     * أيام العطلة الأسبوعية المتكررة، بترميز Carbon (0=الأحد ... 6=السبت).
     *
     * @return array<int, int>
     */
    public static function weeklyHolidays(): array
    {
        $value = static::get(static::WEEKLY_HOLIDAYS, []);

        if (is_string($value)) {
            $value = json_decode($value, true) ?: [];
        }

        return array_values(array_unique(array_map('intval', (array) $value)));
    }

    public static function setWeeklyHolidays(array $days): void
    {
        $clean = array_values(array_unique(array_map('intval', $days)));

        static::set(static::WEEKLY_HOLIDAYS, json_encode($clean));
    }

    protected static function booted(): void
    {
        static::saved(fn (Setting $setting) => Cache::forget("setting.{$setting->key}"));
        static::deleted(fn (Setting $setting) => Cache::forget("setting.{$setting->key}"));
    }
}
