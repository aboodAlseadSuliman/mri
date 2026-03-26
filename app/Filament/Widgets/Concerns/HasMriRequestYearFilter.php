<?php

namespace App\Filament\Widgets\Concerns;

use App\Models\MriRequest;
use App\Models\RequestStatusHistory;
use Carbon\Carbon;

trait HasMriRequestYearFilter
{
    protected function getYearFilters(): array
    {
        $currentYear = now()->year;

        $firstYear = collect([
            MriRequest::query()->min('created_at'),
            MriRequest::query()->min('done_at'),
            RequestStatusHistory::query()
                ->where('new_status', 'rejected')
                ->min('created_at'),
        ])
            ->filter()
            ->map(fn ($date): int => Carbon::parse($date)->year)
            ->min() ?? $currentYear;

        return collect(range($firstYear, $currentYear))
            ->reverse()
            ->mapWithKeys(fn (int $year): array => [(string) $year => (string) $year])
            ->all();
    }

    protected function resolveSelectedYear(): int
    {
        $year = (int) ($this->filter ?: now()->year);

        return max(2000, min(now()->year, $year));
    }
}
