<?php

namespace App\Filament\Widgets;

use App\Models\MriRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MriRequestsStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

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
        $rejectedRequests = (int) $statusCounts->get(MriRequest::STATUS_REJECTED, 0);
        $completedToday = MriRequest::query()
            ->whereNotNull('done_at')
            ->whereBetween('done_at', [now()->startOfDay(), now()->endOfDay()])
            ->count();
        $completedThisMonth = MriRequest::query()
            ->whereNotNull('done_at')
            ->whereBetween('done_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();
        $rejectionRate = $totalRequests > 0
            ? round(($rejectedRequests / $totalRequests) * 100, 1)
            : 0;
        $averageWaitingDays = round(
            MriRequest::query()
                ->whereNotNull('done_at')
                ->get(['requested_at', 'done_at'])
                ->avg(fn (MriRequest $request): float => $request->requested_at->diffInHours($request->done_at) / 24) ?? 0,
            1,
        );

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
                ->description('إجمالي الطلبات المنفذة')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('نسبة الرفض', $rejectionRate . '%')
                ->description('نسبة الطلبات المرفوضة من إجمالي الطلبات')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color($rejectionRate >= 30 ? 'danger' : 'warning'),
            Stat::make('متوسط مدة الانتظار', $averageWaitingDays . ' يوم')
                ->description('المدة بين تسجيل الطلب وتنفيذه')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('gray'),
            Stat::make('المنفذة اليوم', number_format($completedToday))
                ->description('طلبات تم إنجازها اليوم')
                ->descriptionIcon('heroicon-m-sun')
                ->color('success'),
            Stat::make('المنفذة هذا الشهر', number_format($completedThisMonth))
                ->description('طلبات تم إنجازها خلال الشهر الحالي')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
        ];
    }
}
