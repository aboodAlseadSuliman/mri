<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasMriRequestYearFilter;
use App\Models\MriRequest;
use Filament\Widgets\ChartWidget;

class AverageWaitingTimeChart extends ChartWidget
{
    use HasMriRequestYearFilter;

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    public ?string $filter = null;

    public function getHeading(): ?string
    {
        return 'متوسط مدة الانتظار شهريًا';
    }

    public function getDescription(): ?string
    {
        return 'متوسط الأيام بين تسجيل الطلب وتنفيذه خلال سنة ' . $this->resolveSelectedYear();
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

        $data = [];

        foreach (range(1, 12) as $monthNumber) {
            $monthStart = now()
                ->setYear($year)
                ->setMonth($monthNumber)
                ->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $averageDays = MriRequest::query()
                ->whereNotNull('done_at')
                ->whereBetween('done_at', [$monthStart, $monthEnd])
                ->get(['requested_at', 'done_at'])
                ->avg(fn (MriRequest $request): float => $request->requested_at->diffInHours($request->done_at) / 24);

            $data[] = round($averageDays ?? 0, 1);
        }

        return [
            'datasets' => [
                [
                    'label' => 'متوسط الانتظار بالأيام',
                    'data' => $data,
                    'backgroundColor' => '#0f766e',
                    'borderColor' => '#115e59',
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
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
