<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasMriRequestYearFilter;
use App\Models\MriRequest;
use App\Models\User;
use Filament\Widgets\ChartWidget;

class UsersPerformanceChart extends ChartWidget
{
    use HasMriRequestYearFilter;

    public static function canView(): bool
    {
        return false;
    }

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    public ?string $filter = null;

    public function getHeading(): ?string
    {
        return 'أداء المستخدمين';
    }

    public function getDescription(): ?string
    {
        return 'مقارنة عدد الطلبات المسجلة والمنجزة لكل مستخدم خلال سنة ' . $this->resolveSelectedYear();
    }

    protected function getFilters(): ?array
    {
        return $this->getYearFilters();
    }

    protected function getData(): array
    {
        $year = $this->resolveSelectedYear();

        $users = User::query()
            ->where('is_active', true)
            ->get()
            ->map(function (User $user) use ($year): array {
                $registeredCount = MriRequest::query()
                    ->where('received_by_user_id', $user->id)
                    ->whereYear('created_at', $year)
                    ->count();

                $completedCount = MriRequest::query()
                    ->where('received_by_user_id', $user->id)
                    ->where('request_status', MriRequest::STATUS_DONE)
                    ->whereYear('done_at', $year)
                    ->count();

                return [
                    'label' => $user->name,
                    'registered' => $registeredCount,
                    'completed' => $completedCount,
                ];
            })
            ->filter(fn (array $item): bool => ($item['registered'] + $item['completed']) > 0)
            ->sortByDesc('registered')
            ->take(8)
            ->values();

        return [
            'datasets' => [
                [
                    'label' => 'طلبات مسجلة',
                    'data' => $users->pluck('registered')->all(),
                    'backgroundColor' => '#3b82f6',
                    'borderColor' => '#2563eb',
                ],
                [
                    'label' => 'طلبات منجزة',
                    'data' => $users->pluck('completed')->all(),
                    'backgroundColor' => '#16a34a',
                    'borderColor' => '#15803d',
                ],
            ],
            'labels' => $users->pluck('label')->all(),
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
