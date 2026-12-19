<?php

namespace App\Filament\Tienda\Resources\Posts;

use App\Filament\Tienda\Resources\Posts\Pages\CreateMyPost;
use App\Filament\Tienda\Resources\Posts\Pages\EditMyPost;
use App\Filament\Tienda\Resources\Posts\Pages\ListMyPosts;
use App\Filament\Tienda\Resources\Posts\Schemas\MyPostForm;
use App\Filament\Tienda\Resources\Posts\Tables\MyPostsTable;
use App\Models\Post;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** The shop's own posts only; everything is scoped to the logged-in owner's shop. */
class MyPostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $slug = 'publicaciones';

    protected static ?string $modelLabel = 'publicación';

    protected static ?string $pluralModelLabel = 'publicaciones';

    protected static ?string $navigationLabel = 'Mis publicaciones';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('shop_id', auth()->user()?->shop()->value('id') ?? 0);
    }

    public static function form(Schema $schema): Schema
    {
        return MyPostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MyPostsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMyPosts::route('/'),
            'create' => CreateMyPost::route('/create'),
            'edit' => EditMyPost::route('/{record}/edit'),
        ];
    }
}
