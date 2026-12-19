<?php

namespace App\Filament\Resources\ShopApplications;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\ShopApplications\Pages\EditShopApplication;
use App\Filament\Resources\ShopApplications\Pages\ListShopApplications;
use App\Filament\Resources\ShopApplications\Schemas\ShopApplicationForm;
use App\Filament\Resources\ShopApplications\Tables\ShopApplicationsTable;
use App\Models\ShopApplication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ShopApplicationResource extends Resource
{
    protected static ?string $model = ShopApplication::class;

    protected static ?string $modelLabel = 'solicitud';

    protected static ?string $pluralModelLabel = 'solicitudes';

    protected static string|UnitEnum|null $navigationGroup = 'Comunidad';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'shop_name';

    public static function form(Schema $schema): Schema
    {
        return ShopApplicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShopApplicationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShopApplications::route('/'),
            'edit' => EditShopApplication::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $new = ShopApplication::query()->where('status', ApplicationStatus::New)->count();

        return $new > 0 ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
