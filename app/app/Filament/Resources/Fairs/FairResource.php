<?php

namespace App\Filament\Resources\Fairs;

use App\Filament\Resources\Fairs\Pages\CreateFair;
use App\Filament\Resources\Fairs\Pages\EditFair;
use App\Filament\Resources\Fairs\Pages\ListFairs;
use App\Filament\Resources\Fairs\Schemas\FairForm;
use App\Filament\Resources\Fairs\Tables\FairsTable;
use App\Models\Fair;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class FairResource extends Resource
{
    protected static ?string $model = Fair::class;

    protected static ?string $modelLabel = 'feria';

    protected static ?string $pluralModelLabel = 'ferias';

    protected static string|UnitEnum|null $navigationGroup = 'Contenido';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FairForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FairsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFairs::route('/'),
            'create' => CreateFair::route('/create'),
            'edit' => EditFair::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
