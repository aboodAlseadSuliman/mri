<?php

namespace App\Filament\Resources\MriRequests\Pages;

use App\Filament\Resources\MriRequests\MriRequestResource;
use App\Models\MriRequest;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListMriRequests extends ListRecords
{
    protected static string $resource = MriRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('كل الطلبات')
                ->badge(MriRequest::query()->count()),
            'pending' => Tab::make('بانتظار القبول')
                ->badge(MriRequest::query()->where('request_status', MriRequest::STATUS_PENDING)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('request_status', MriRequest::STATUS_PENDING))
                ->excludeQueryWhenResolvingRecord(),
            'accepted' => Tab::make('المقبولة')
                ->badge(MriRequest::query()->where('request_status', MriRequest::STATUS_ACCEPTED)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('request_status', MriRequest::STATUS_ACCEPTED))
                ->excludeQueryWhenResolvingRecord(),
            'done' => Tab::make('المنجزة')
                ->badge(MriRequest::query()->where('request_status', MriRequest::STATUS_DONE)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('request_status', MriRequest::STATUS_DONE))
                ->excludeQueryWhenResolvingRecord(),
            'rejected_cancelled' => Tab::make('المرفوضة والملغاة')
                ->badge(MriRequest::query()->whereIn('request_status', [MriRequest::STATUS_REJECTED, MriRequest::STATUS_CANCELLED])->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('request_status', [MriRequest::STATUS_REJECTED, MriRequest::STATUS_CANCELLED]))
                ->excludeQueryWhenResolvingRecord(),
        ];
    }
}
