<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\SettingDefaults;
use App\Support\SiteNav;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use Throwable;
use UnitEnum;

/** Editable site texts and contact data, stored as key/value rows in `settings`. */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Sistema';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Textos y ajustes';

    protected static ?string $title = 'Textos y ajustes';

    protected static ?string $slug = 'ajustes';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('manage', Setting::class);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testMail')
                ->label('Enviar correo de prueba')
                ->icon('heroicon-o-paper-airplane')
                ->color('gray')
                ->modalDescription('Manda un correo de prueba al correo de avisos guardado. Sirve para confirmar que el servidor de correo está bien configurado.')
                ->action(function (): void {
                    $to = Setting::get('notification_email');

                    if (blank($to)) {
                        Notification::make()->title('Primero guarda el "Correo que recibe los avisos".')->warning()->send();

                        return;
                    }

                    try {
                        Mail::raw('Si lees esto, los correos de frozenrites.cl están funcionando.', function ($message) use ($to) {
                            $message->to($to)->subject('Prueba de correo · Frozen Rites');
                        });
                        Notification::make()->title('Correo enviado a '.$to)->body('Revisa también la carpeta de spam.')->success()->send();
                    } catch (Throwable $e) {
                        Notification::make()->title('No se pudo enviar')->body($e->getMessage())->danger()->persistent()->send();
                    }
                }),
        ];
    }

    public function mount(): void
    {
        $state = array_merge(SettingDefaults::ALL, Setting::allCached());

        foreach (SettingDefaults::TOGGLES as $key) {
            $state[$key] = ($state[$key] ?? '1') !== '0';
        }

        $state['nav_items'] = SiteNav::configured();

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('settings')
                    ->persistTabInQueryString()
                    ->tabs([
                        $this->generalTab(),
                        $this->menuTab(),
                        $this->homeTab(),
                        $this->sectionsTab(),
                        $this->joinTab(),
                        $this->footerTab(),
                    ]),
            ]);
    }

    private function generalTab(): Tab
    {
        return Tab::make('General')->icon(Heroicon::OutlinedEnvelope)->schema([
            Section::make('Contacto y avisos')->columns(2)->schema([
                TextInput::make('notification_email')
                    ->label('Correo que recibe los avisos')
                    ->helperText('Solicitudes de Súmate y publicaciones nuevas de las tiendas.')
                    ->email()->required(),
                TextInput::make('contact_email')->label('Correo público de contacto')->email()
                    ->helperText('Se muestra en Súmate. Vacío = no se muestra.'),
                TextInput::make('contact_instagram')->label('Instagram')->prefix('@')
                    ->dehydrateStateUsing(fn (?string $state) => ltrim((string) $state, '@ ')),
                TextInput::make('contact_facebook_label')->label('Facebook (nombre)'),
                TextInput::make('contact_facebook_url')->label('Facebook (link)')->url()->columnSpanFull(),
            ]),
            Section::make('Medición de visitas (Google Analytics 4)')
                ->description('Pega el ID de medición de tu propiedad GA4 (Administrar → Flujos de datos → Web). Solo mide a quien acepta el aviso de cookies del sitio. Vacío = sin medición.')
                ->schema([
                    TextInput::make('analytics_ga4_id')
                        ->label('ID de medición')
                        ->placeholder('G-XXXXXXXXXX')
                        ->regex('/^G-[A-Z0-9]{4,15}$/')
                        ->validationMessages(['regex' => 'Debe tener la forma G-XXXXXXXXXX.'])
                        ->dehydrateStateUsing(fn (?string $state) => strtoupper(trim((string) $state))),
                ]),
            Section::make('Buscadores')->schema([
                Textarea::make('meta_description')->label('Descripción para Google')->rows(2)->maxLength(300)
                    ->helperText('Texto que aparece bajo el título en los resultados de búsqueda.'),
            ]),
        ]);
    }

    private function menuTab(): Tab
    {
        return Tab::make('Menú')->icon(Heroicon::OutlinedBars3)->schema([
            Section::make('Cabecera')->columns(3)->schema([
                TextInput::make('site_brand')->label('Nombre del sitio')->required(),
                TextInput::make('site_tagline')->label('Bajada junto al nombre')->helperText('Vacío = no se muestra.'),
                TextInput::make('site_brand_word')->label('Palabra a la derecha del menú')->helperText('"Zine" en la maqueta. Vacío = no se muestra.'),
            ]),
            Section::make('Pestañas del menú')
                ->description('Arrastra para cambiar el orden. Puedes ocultar una pestaña sin borrarla o agregar links externos (Instagram, una tienda online, etc.).')
                ->schema([
                    Repeater::make('nav_items')
                        ->hiddenLabel()
                        ->reorderableWithDragAndDrop()
                        ->collapsible()
                        ->cloneable()
                        ->defaultItems(0)
                        ->minItems(1)
                        ->addActionLabel('Agregar pestaña')
                        ->itemLabel(fn (array $state): string => self::navItemLabel($state))
                        ->columns(['default' => 1, 'sm' => 2, 'xl' => 4])
                        ->schema([
                            Select::make('type')->label('Tipo')
                                ->options(['section' => 'Sección del sitio', 'link' => 'Link externo'])
                                ->default('section')->required()->live()->selectablePlaceholder(false),
                            Select::make('section')->label('Sección')
                                ->options(collect(SiteNav::SECTIONS)->map(fn (array $s) => $s['name'])->all())
                                ->required(fn (Get $get) => $get('type') !== 'link')
                                ->visible(fn (Get $get) => $get('type') !== 'link'),
                            TextInput::make('url')->label('Link')
                                ->placeholder('https://...')
                                ->url()
                                ->required(fn (Get $get) => $get('type') === 'link')
                                ->visible(fn (Get $get) => $get('type') === 'link'),
                            TextInput::make('label')->label('Texto de la pestaña')
                                ->required(fn (Get $get) => $get('type') === 'link')
                                ->helperText(fn (Get $get) => $get('type') === 'link' ? null : 'Vacío = nombre por defecto.'),
                            Toggle::make('visible')->label('Visible')->default(true)->inline(false),
                        ]),
                ]),
        ]);
    }

    private function homeTab(): Tab
    {
        return Tab::make('Inicio')->icon(Heroicon::OutlinedHome)->schema([
            Section::make('Portada')->description('Lo primero que se ve.')->collapsible()->columns(2)->schema([
                TextInput::make('home_kicker')->label('Antetítulo'),
                TextInput::make('home_title')->label('Título'),
                Textarea::make('home_intro')->label('Texto')->rows(2)->columnSpanFull(),
                TextInput::make('home_btn_primary')->label('Botón principal (va a Rituales)')->helperText('Vacío = sin botón.'),
                TextInput::make('home_btn_secondary')->label('Botón secundario (va a Comunidad)')->helperText('Vacío = sin botón.'),
                TextInput::make('home_stamp_top')->label('Sello del último Ritual: arriba'),
                TextInput::make('home_stamp_bottom')->label('Sello del último Ritual: abajo'),
            ]),
            $this->homeBlock('Tienda destacada', 'home_show_featured', [
                TextInput::make('home_featured_tag')->label('Etiqueta'),
                TextInput::make('home_banner_caption')->label('Texto junto a la etiqueta')->helperText('Opcional.'),
                TextInput::make('home_featured_button')->label('Botón de cada tienda'),
                TextInput::make('home_featured_empty_title')->label('Título si no hay tiendas destacadas'),
                TextInput::make('home_featured_empty_button')->label('Botón si no hay tiendas destacadas'),
            ]),
            $this->homeBlock('Último Ritual', 'home_show_ritual', [
                TextInput::make('home_ritual_tag')->label('Etiqueta'),
                TextInput::make('home_ritual_link')->label('Link para leerlo'),
                TextInput::make('home_ritual_empty')->label('Texto si aún no hay Rituales')->columnSpanFull(),
            ]),
            $this->homeBlock('Próximos conciertos', 'home_show_concerts', [
                TextInput::make('home_concerts_tag')->label('Etiqueta'),
                TextInput::make('home_concerts_link')->label('Link a todos')->helperText(':count se reemplaza por la cantidad de fechas. Vacío = sin link.'),
                TextInput::make('home_concerts_empty')->label('Texto si no hay conciertos')->columnSpanFull(),
            ]),
            $this->homeBlock('Grilla de Rituales', 'home_show_rituals_grid', [
                TextInput::make('home_rituals_tag')->label('Etiqueta'),
            ]),
            $this->homeBlock('Muro de la comunidad', 'home_show_wall', [
                TextInput::make('home_wall_tag')->label('Etiqueta'),
                TextInput::make('home_wall_link')->label('Link al muro')->helperText('Vacío = sin link.'),
                TextInput::make('home_wall_empty')->label('Texto si no hay publicaciones')->columnSpanFull(),
            ]),
            $this->homeBlock('Invitación a las tiendas', 'home_show_cta', [
                TextInput::make('home_cta_title')->label('Título'),
                TextInput::make('home_cta_button')->label('Botón')->helperText('Vacío = sin botón.'),
                Textarea::make('home_cta_text')->label('Texto')->rows(2)->columnSpanFull(),
                Grid::make(3)->columnSpanFull()->schema(collect([1, 2, 3])->map(fn (int $i) => Section::make("Recuadro {$i}")->compact()->schema([
                    TextInput::make("home_tier_{$i}_label")->label('Etiqueta'),
                    TextInput::make("home_tier_{$i}_title")->label('Título'),
                    Textarea::make("home_tier_{$i}_text")->label('Detalle')->rows(2),
                ]))->all()),
            ]),
        ]);
    }

    /** @param array<int, Component> $fields */
    private function homeBlock(string $title, string $toggle, array $fields): Section
    {
        return Section::make($title)
            ->collapsible()
            ->collapsed()
            ->columns(2)
            ->schema([
                Toggle::make($toggle)->label('Mostrar este bloque en el inicio')->live()->columnSpanFull(),
                Grid::make(2)->columnSpanFull()->schema($fields)->visible(fn (Get $get) => (bool) $get($toggle)),
            ]);
    }

    private function sectionsTab(): Tab
    {
        $page = fn (string $name, string $prefix, bool $kicker = false) => Section::make($name)->compact()->collapsible()->columns(2)->schema(array_values(array_filter([
            TextInput::make("{$prefix}_title")->label('Título')->required()->helperText('También es el título de la pestaña del navegador.'),
            $kicker ? TextInput::make("{$prefix}_kicker")->label('Antetítulo')->helperText('Vacío = no se muestra.') : null,
            Textarea::make("{$prefix}_intro")->label('Bajada')->rows(2)->columnSpanFull()
                ->helperText($prefix === 'concerts' ? 'El conteo de fechas se agrega solo.' : null),
        ])));

        return Tab::make('Secciones')->icon(Heroicon::OutlinedRectangleStack)->schema([
            $page('Rituales', 'rituals', kicker: true),
            $page('Conciertos', 'concerts'),
            $page('Comunidad', 'community'),
            $page('Muro', 'wall'),
            $page('Ferias', 'fairs'),
            Section::make('Ferias: otras juntas')->compact()->collapsible()->schema([
                TextInput::make('fairs_other_title')->label('Título'),
                Textarea::make('fairs_other_text')->label('Texto')->rows(2)->helperText('Vacío = no se muestra el bloque.'),
                TextInput::make('fairs_other_note')->label('Nota'),
            ]),
        ]);
    }

    private function joinTab(): Tab
    {
        return Tab::make('Súmate')->icon(Heroicon::OutlinedUserPlus)->schema([
            TextInput::make('join_title')->label('Título')->required()->helperText('También es el título de la pestaña del navegador.'),
            Textarea::make('join_intro')->label('Bajada')->rows(2),
            Grid::make(3)->schema(collect([1, 2, 3])->map(fn (int $i) => Section::make("Paso {$i}")->compact()->schema([
                TextInput::make("join_step_{$i}_title")->label('Título'),
                Textarea::make("join_step_{$i}_text")->label('Texto')->rows(2),
            ]))->all()),
        ]);
    }

    private function footerTab(): Tab
    {
        return Tab::make('Pie de página')->icon(Heroicon::OutlinedBars3BottomLeft)->schema([
            Section::make('Textos del pie')->description('Vacío = no se muestra.')->columns(3)->schema([
                TextInput::make('footer_left')->label('Izquierda'),
                TextInput::make('footer_center')->label('Centro'),
                TextInput::make('footer_right')->label('Derecha'),
            ]),
        ]);
    }

    /** @param array<string, mixed> $state */
    private static function navItemLabel(array $state): string
    {
        $hidden = ($state['visible'] ?? true) ? '' : ' (oculta)';

        if (($state['type'] ?? 'section') === 'link') {
            return ($state['label'] ?: 'Link externo').' ↗'.$hidden;
        }

        $section = SiteNav::SECTIONS[$state['section'] ?? ''] ?? null;

        return ($state['label'] ?: ($section['label'] ?? 'Nueva pestaña')).$hidden;
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Guardar cambios')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $known = array_intersect_key($state, SettingDefaults::ALL);

        $known['nav_items'] = json_encode(array_values(array_map(fn (array $item) => [
            'type' => $item['type'] ?? 'section',
            'section' => ($item['type'] ?? 'section') === 'link' ? null : ($item['section'] ?? null),
            'label' => trim((string) ($item['label'] ?? '')),
            'url' => ($item['type'] ?? 'section') === 'link' ? trim((string) ($item['url'] ?? '')) : null,
            'visible' => (bool) ($item['visible'] ?? true),
        ], $state['nav_items'] ?? [])), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        foreach (SettingDefaults::TOGGLES as $key) {
            $known[$key] = ($state[$key] ?? true) ? '1' : '0';
        }

        Setting::putMany(array_map(fn ($v) => $v === null ? '' : (string) $v, $known));

        Notification::make()->title('Cambios guardados')->success()->send();
    }
}
