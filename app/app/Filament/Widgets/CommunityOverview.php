<?php

namespace App\Filament\Widgets;

use App\Enums\ApplicationStatus;
use App\Enums\PostStatus;
use App\Filament\Resources\Concerts\ConcertResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\ShopApplications\ShopApplicationResource;
use App\Filament\Resources\Shops\ShopResource;
use App\Models\Concert;
use App\Models\Post;
use App\Models\Shop;
use App\Models\ShopApplication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CommunityOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->canModerate() || $user->canManageContent());
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user->canModerate()) {
            $pending = Post::query()->where('status', PostStatus::Pending)->count();
            $new = ShopApplication::query()->where('status', ApplicationStatus::New)->count();

            $stats[] = Stat::make('Publicaciones por revisar', $pending)
                ->color($pending > 0 ? 'warning' : 'gray')
                ->url(PostResource::getUrl('index'));
            $stats[] = Stat::make('Solicitudes nuevas', $new)
                ->color($new > 0 ? 'warning' : 'gray')
                ->url(ShopApplicationResource::getUrl('index'));
            $stats[] = Stat::make('Tiendas visibles', Shop::query()->active()->count())
                ->url(ShopResource::getUrl('index'));
        }

        if ($user->canManageContent()) {
            $next = Concert::query()->upcoming()->first();

            $stats[] = Stat::make('Próximos conciertos', Concert::query()->upcoming()->count())
                ->description($next ? 'Siguiente: '.$next->date->format('d/m').' · '.$next->name : 'No hay fechas cargadas')
                ->url(ConcertResource::getUrl('index'));
        }

        return $stats;
    }
}
