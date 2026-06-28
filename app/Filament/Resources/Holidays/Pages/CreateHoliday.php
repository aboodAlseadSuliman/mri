<?php

namespace App\Filament\Resources\Holidays\Pages;

use App\Filament\Resources\Holidays\HolidayResource;
use App\Models\MriRequest;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Carbon;

class CreateHoliday extends CreateRecord
{
    protected static string $resource = HolidayResource::class;

    /**
     * عدد المواعيد التي ستتأثر — يُحسب قبل الحفظ، لأن الإزاحة تجري ضمن حدث
     * إنشاء النموذج (Holiday::created) فلا يبقى ما يُحصى بعده.
     */
    protected int $affectedCount = 0;

    protected function beforeCreate(): void
    {
        $date = $this->data['date'] ?? null;

        if (blank($date)) {
            return;
        }

        $this->affectedCount = MriRequest::query()
            ->where('request_status', MriRequest::STATUS_ACCEPTED)
            ->whereNotNull('scheduled_at')
            ->whereDate('scheduled_at', '>=', Carbon::parse($date)->toDateString())
            ->count();
    }

    protected function afterCreate(): void
    {
        if ($this->affectedCount > 0) {
            Notification::make()
                ->title("تمت إضافة يوم العطلة وإزاحة {$this->affectedCount} موعداً يوماً واحداً للأمام.")
                ->success()
                ->send();
        }
    }
}
