<?php

namespace App\Filament\Widgets;

use App\Models\MriRequest;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class CompletedRequestsTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    protected ?string $pollingInterval = '60s';

    public ?string $filter = 'daily';

    public function getHeading(): ?string
    {
        return 'اتجاه الطلبات المنفذة';
    }

    public function getDescription(): ?string
    {
        return $this->filter === 'monthly'
            ? 'عدد الطلبات المنفذة خلال آخر 12 شهرًا'
            : 'عدد الطلبات المنفذة خلال آخر 30 يومًا';
    }

    protected function getFilters(): ?array
    {
        return [
            'daily' => 'يومي',
            'monthly' => 'شهري',
        ];
    }

    protected function getData(): array
    {
        return $this->filter === 'monthly'
            ? $this->getMonthlyData()
            : $this->getDailyData();
    }

    protected function getDailyData(): array
    {
        $labels = [];
        $data = [];

        foreach (range(29, 0) as $daysAgo) {
            $day = now()->subDays($daysAgo);

            $labels[] = $day->format('m/d');
            $data[] = MriRequest::query()
                ->whereNotNull('done_at')
                ->whereBetween('done_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'منفذة',
                    'data' => $data,
                    'borderColor' => '#16a34a',
                    'backgroundColor' => 'rgba(22, 163, 74, 0.18)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getMonthlyData(): array
    {
        $labels = [];
        $data = [];

        foreach (range(11, 0) as $monthsAgo) {
            $month = now()->subMonths($monthsAgo);

            $labels[] = Carbon::parse($month)->translatedFormat('M Y');
            $data[] = MriRequest::query()
                ->whereNotNull('done_at')
                ->whereBetween('done_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'منفذة',
                    'data' => $data,
                    'backgroundColor' => '#16a34a',
                    'borderColor' => '#15803d',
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
        return $this->filter === 'monthly' ? 'bar' : 'line';
    }
}
