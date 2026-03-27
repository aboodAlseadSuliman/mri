<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasMriRequestYearFilter;
use App\Models\MriRequest;
use Filament\Widgets\ChartWidget;

class YearlyRequestStatusPieChart extends ChartWidget
{
    use HasMriRequestYearFilter;

    public static function canView(): bool
    {
        return false;
    }

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected ?string $pollingInterval = '60s';

    public ?string $filter = null;

    public function getHeading(): ?string
    {
        return 'التوزيع السنوي للحالات';
    }

    public function getDescription(): ?string
    {
        return 'توزيع طلبات MRI حسب الحالة خلال سنة ' . $this->resolveSelectedYear();
    }

    protected function getFilters(): ?array
    {
        return $this->getYearFilters();
    }

    protected function getData(): array
    {
        $year = $this->resolveSelectedYear();

        $statusCounts = MriRequest::query()
            ->whereYear('created_at', $year)
            ->selectRaw('request_status, COUNT(*) as aggregate')
            ->groupBy('request_status')
            ->pluck('aggregate', 'request_status');

        $statusLabels = [
            MriRequest::STATUS_PENDING => 'بانتظار القبول',
            MriRequest::STATUS_ACCEPTED => 'مقبولة',
            MriRequest::STATUS_DONE => 'منفذة',
            MriRequest::STATUS_REJECTED => 'مرفوضة',
            MriRequest::STATUS_CANCELLED => 'ملغاة',
        ];

        return [
            'datasets' => [
                [
                    'data' => collect(array_keys($statusLabels))
                        ->map(fn (string $status): int => (int) $statusCounts->get($status, 0))
                        ->all(),
                    'backgroundColor' => [
                        '#f59e0b',
                        '#3b82f6',
                        '#16a34a',
                        '#dc2626',
                        '#6b7280',
                    ],
                ],
            ],
            'labels' => array_values($statusLabels),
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
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
