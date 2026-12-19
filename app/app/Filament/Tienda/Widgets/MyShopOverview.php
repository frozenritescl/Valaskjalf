<?php

namespace App\Filament\Tienda\Widgets;

use App\Enums\PostStatus;
use App\Filament\Tienda\Resources\Posts\MyPostResource;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MyShopOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $shop = auth()->user()->shop()->first();

        if ($shop === null) {
            return [];
        }

        $counts = $shop->posts()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $url = MyPostResource::getUrl('index');

        return [
            Stat::make('En el muro', (int) ($counts[PostStatus::Approved->value] ?? 0))->color('success')->url($url),
            Stat::make('Esperando revisión', (int) ($counts[PostStatus::Pending->value] ?? 0))->color('warning')->url($url),
            Stat::make('Necesitan cambios', (int) ($counts[PostStatus::Rejected->value] ?? 0))
                ->description('Edítalas y vuelve a enviarlas')
                ->color('danger')
                ->url($url),
        ];
    }
}
