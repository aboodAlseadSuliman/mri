<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasMriRequestYearFilter;
use App\Models\MriRequest;
use App\Models\MriType;
use Filament\Widgets\ChartWidget;

class RequestsByMriTypeChart extends ChartWidget
{
    use HasMriRequestYearFilter;

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected ?string $pollingInterval = '60s';

    public ?string $filter = null;

    public function getHeading(): ?string
    {
        return 'عدد الطلبات لكل نوع صورة';
    }

    public function getDescription(): ?string
    {
        return 'توزيع الطلبات حسب نوع الصورة خلال سنة ' . $this->resolveSelectedYear();
    }

    protected function getFilters(): ?array
    {
        return $this->getYearFilters();
    }

    protected function getData(): array
    {
        $year = $this->resolveSelectedYear();

        $types = MriType::query()
            ->where('is_active', true)
            ->get()
            ->map(function (MriType $type) use ($year): array {
                return [
                    'label' => $type->name,
                    'count' => MriRequest::query()
                        ->where('mri_type_id', $type->id)
                        ->whereYear('created_at', $year)
                        ->count(),
                ];
            })
            ->filter(fn (array $item): bool => $item['count'] > 0)
            ->sortByDesc('count')
            ->take(8)
            ->values();

        return [
            'datasets' => [
                [
                    'label' => 'عدد الطلبات',
                    'data' => $types->pluck('count')->all(),
                    'backgroundColor' => [
                        '#f59e0b',
                        '#3b82f6',
                        '#16a34a',
                        '#dc2626',
                        '#8b5cf6',
                        '#0ea5e9',
                        '#f97316',
                        '#22c55e',
                    ],
                ],
            ],
            'labels' => $types->pluck('label')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
