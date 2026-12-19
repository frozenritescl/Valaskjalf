<?php

namespace App\Filament\Tienda\Pages;

use App\Models\Shop;
use App\Support\Uploads;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** The owner edits their own listing. Name, rubro and comuna stay with the team. */
class EditMyShop extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $navigationLabel = 'Mi ficha';

    protected static ?string $title = 'Mi ficha';

    protected static ?string $slug = 'mi-ficha';

    protected static ?int $navigationSort = 1;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public Shop $shop;

    public function mount(): void
    {
        $this->shop = auth()->user()->shop()->with(['category', 'commune'])->firstOrFail();
        $this->authorize('update', $this->shop);
        $this->form->fill($this->shop->only(['tagline', 'description', 'logo', 'address', 'opening_hours', 'instagram', 'whatsapp']));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model($this->shop)
            ->columns(3)
            ->components([
                Section::make($this->shop->name)
                    ->description($this->shop->category->name.' · '.$this->shop->commune->name)
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Text::make('Para cambiar el nombre, el rubro o la comuna, escríbenos.')->columnSpanFull(),
                        TextInput::make('tagline')->label('Bajada')->helperText('Una línea: qué vendes.')->maxLength(300)->columnSpanFull(),
                        Textarea::make('description')->label('Descripción')->rows(5)->maxLength(2000)->columnSpanFull(),
                        TextInput::make('address')->label('Dirección')->maxLength(191),
                        TextInput::make('opening_hours')->label('Horario')->maxLength(191),
                        TextInput::make('instagram')->label('Instagram')->prefix('@')->maxLength(100)
                            ->dehydrateStateUsing(fn (?string $state) => $state ? ltrim(trim($state), '@') : null),
                        TextInput::make('whatsapp')->label('WhatsApp')->tel()->placeholder('+56 9 1234 5678')->maxLength(30),
                    ]),
                Section::make('Logo')
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('logo')
                            ->hiddenLabel()
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->disk(Uploads::DISK)
                            ->directory('shops')
                            ->optimized('logo')
                            ->visibility('public')
                            ->maxSize(2048),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Guardar')->submit('save'),
                        Action::make('public')->label('Ver mi ficha pública')->color('gray')
                            ->url(fn () => $this->shop->is_active ? route('tiendas.show', $this->shop) : null, shouldOpenInNewTab: true)
                            ->visible(fn () => $this->shop->is_active),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $this->authorize('update', $this->shop);

        $this->shop->update($this->form->getState());

        Notification::make()->title('Ficha actualizada')->success()->send();
    }
}
