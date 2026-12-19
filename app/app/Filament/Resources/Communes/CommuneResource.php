<?php

namespace App\Filament\Resources\Communes;

use App\Filament\Resources\Communes\Pages\ListCommunes;
use App\Filament\Resources\Communes\Schemas\CommuneForm;
use App\Filament\Resources\Communes\Tables\CommunesTable;
use App\Models\Commune;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CommuneResource extends Resource
{
    protected static ?string $model = Commune::class;

    protected static ?string $modelLabel = 'comuna';

    protected static ?string $pluralModelLabel = 'comunas';

    protected static string|UnitEnum|null $navigationGroup = 'Comunidad';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CommuneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommunesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommunes::route('/'),
        ];
    }
}
