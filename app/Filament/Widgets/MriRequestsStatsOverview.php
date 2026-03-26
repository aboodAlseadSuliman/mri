<?php

namespace App\Filament\Widgets;

use App\Models\MriRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MriRequestsStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'إحصائيات الطلبات';

    protected ?string $description = 'ملخص سريع لحالة طلبات MRI في النظام';

    protected ?string $pollingInterval = '30s';

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $statusCounts = MriRequest::query()
            ->selectRaw('request_status, COUNT(*) as aggregate')
            ->groupBy('request_status')
            ->pluck('aggregate', 'request_status');

        $totalRequests = (int) $statusCounts->sum();
        $pendingRequests = (int) $statusCounts->get(MriRequest::STATUS_PENDING, 0);
        $acceptedRequests = (int) $statusCounts->get(MriRequest::STATUS_ACCEPTED, 0);
        $completedRequests = (int) $statusCounts->get(MriRequest::STATUS_DONE, 0);

        return [
            Stat::make('إجمالي الطلبات', number_format($totalRequests))
                ->description('كل طلبات MRI المسجلة')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
            Stat::make('بانتظار القبول', number_format($pendingRequests))
                ->description('طلبات تحتاج مراجعة واعتماد')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('المقبولة', number_format($acceptedRequests))
                ->description('طلبات مقبولة مع إمكانية تحديد الموعد')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),
            Stat::make('المنجزة', number_format($completedRequests))
                ->description('طلبات تم تنفيذها بنجاح')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
