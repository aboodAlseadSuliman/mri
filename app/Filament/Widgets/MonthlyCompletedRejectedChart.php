<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasMriRequestYearFilter;
use App\Models\MriRequest;
use App\Models\RequestStatusHistory;
use Filament\Widgets\ChartWidget;

class MonthlyCompletedRejectedChart extends ChartWidget
{
    use HasMriRequestYearFilter;

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    protected ?string $pollingInterval = '60s';

    public ?string $filter = null;

    public function getHeading(): ?string
    {
        return 'المنفذة والمرفوضة حسب الشهر';
    }

    public function getDescription(): ?string
    {
        return 'عدد الطلبات المنفذة والمرفوضة خلال سنة ' . $this->resolveSelectedYear();
    }

    protected function getFilters(): ?array
    {
        return $this->getYearFilters();
    }

    protected function getData(): array
    {
        $year = $this->resolveSelectedYear();

        $labels = [
            'كانون الثاني',
            'شباط',
            'آذار',
            'نيسان',
            'أيار',
            'حزيران',
            'تموز',
            'آب',
            'أيلول',
            'تشرين الأول',
            'تشرين الثاني',
            'كانون الأول',
        ];

        $completedData = [];
        $rejectedData = [];

        foreach (range(1, 12) as $monthNumber) {
            $monthStart = now()
                ->setYear($year)
                ->setMonth($monthNumber)
                ->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $completedData[] = MriRequest::query()
                ->whereNotNull('done_at')
                ->whereBetween('done_at', [$monthStart, $monthEnd])
                ->count();

            $rejectedHistoryCount = RequestStatusHistory::query()
                ->where('new_status', 'rejected')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            $rejectedFallbackCount = MriRequest::query()
                ->where('request_status', 'rejected')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->whereDoesntHave('statusHistories', fn ($query) => $query->where('new_status', 'rejected'))
                ->count();

            $rejectedData[] = $rejectedHistoryCount + $rejectedFallbackCount;
        }

        return [
            'datasets' => [
                [
                    'label' => 'منفذة',
                    'data' => $completedData,
                    'backgroundColor' => '#16a34a',
                    'borderColor' => '#15803d',
                ],
                [
                    'label' => 'مرفوضة',
                    'data' => $rejectedData,
                    'backgroundColor' => '#dc2626',
                    'borderColor' => '#b91c1c',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
