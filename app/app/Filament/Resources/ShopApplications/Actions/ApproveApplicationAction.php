<?php

namespace App\Filament\Resources\ShopApplications\Actions;

use App\Actions\ApproveShopApplication;
use App\Enums\ApplicationStatus;
use App\Filament\Resources\Shops\ShopResource;
use App\Models\Category;
use App\Models\Commune;
use App\Models\ShopApplication;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** "Crear tienda e invitar": prefilled from the application, editable before confirming. */
class ApproveApplicationAction
{
    public static function make(): Action
    {
        return Action::make('approveApplication')
            ->label('Crear tienda e invitar')
            ->icon('heroicon-o-building-storefront')
            ->color('success')
            ->visible(fn (ShopApplication $record) => $record->shop_id === null && $record->status !== ApplicationStatus::Discarded)
            ->modalHeading(fn (ShopApplication $record) => 'Crear '.$record->shop_name)
            ->modalDescription('Se crea la ficha (visible de inmediato) y la cuenta de la tienda, y le llega un correo para crear su contraseña.')
            ->modalSubmitActionLabel('Crear e invitar')
            ->fillForm(fn (ShopApplication $record) => [
                'name' => $record->shop_name,
                'contact_name' => $record->contact_name,
                'email' => $record->email,
                'instagram' => $record->instagram ? ltrim($record->instagram, '@') : null,
                'category_id' => Category::query()->where('name', $record->category)->value('id'),
                'commune_id' => self::matchCommune($record->commune),
            ])
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('name')->label('Nombre de la tienda')->required()->maxLength(191),
                    TextInput::make('tagline')->label('Bajada')->maxLength(300),
                    Select::make('category_id')->label('Rubro')->options(fn () => Category::query()->ordered()->pluck('name', 'id'))->required(),
                    Select::make('commune_id')->label('Comuna')->options(fn () => Commune::query()->ordered()->pluck('name', 'id'))->searchable()->required()
                        ->createOptionForm([TextInput::make('name')->label('Nombre')->required()->maxLength(100)])
                        ->createOptionUsing(fn (array $data) => Commune::query()->create($data)->id)
                        ->helperText(fn (ShopApplication $record) => 'Escribieron: '.$record->commune),
                    TextInput::make('contact_name')->label('Nombre de la persona')->required()->maxLength(191),
                    TextInput::make('email')->label('Correo de la cuenta')->email()->required()->maxLength(191)
                        ->rules([Rule::unique('users', 'email')])->validationMessages(['unique' => 'Ya existe una cuenta con ese correo.']),
                    TextInput::make('instagram')->label('Instagram')->prefix('@')->maxLength(100),
                ]),
            ])
            ->action(function (ShopApplication $record, array $data, Action $action): void {
                $approve = app(ApproveShopApplication::class);
                $shop = $approve->handle($record, $data);

                $approve->invited
                    ? Notification::make()->title('Tienda creada')->body('Le enviamos la invitación a '.$data['email'].'.')->success()->send()
                    : Notification::make()->title('Tienda creada, pero el correo falló')->body('Revisa la configuración de correo y usa "Reenviar invitación" en la ficha.')->warning()->persistent()->send();

                $action->redirect(ShopResource::getUrl('edit', ['record' => $shop]));
            });
    }

    /** Free-text comuna from the form → existing commune, ignoring case and accents. */
    private static function matchCommune(?string $typed): ?int
    {
        $needle = Str::slug((string) $typed);

        return $needle === '' ? null : Commune::query()->where('slug', $needle)->value('id');
    }
}
