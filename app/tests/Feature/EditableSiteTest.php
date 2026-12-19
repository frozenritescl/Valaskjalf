<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Pages\ManageSettings;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditableSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_keys_never_saved_fall_back_to_defaults_without_reseeding(): void
    {
        Setting::query()->whereIn('key', ['home_btn_primary', 'nav_items'])->delete();
        Setting::putMany(['footer_right' => '']);

        $this->get('/')
            ->assertOk()
            ->assertSee('ENTRAR A LOS RITUALES')
            ->assertSee('CONCIERTOS')
            ->assertDontSee('#FrozenRites');
    }

    public function test_admin_edits_menu_order_labels_visibility_and_external_links(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::SuperAdmin]));

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'notification_email' => 'avisos@frozenrites.test',
                'site_brand' => 'FROZEN RITES ZINE',
                'nav_items' => [
                    ['type' => 'section', 'section' => 'concerts', 'label' => 'FECHAS', 'url' => null, 'visible' => true],
                    ['type' => 'section', 'section' => 'home', 'label' => '', 'url' => null, 'visible' => true],
                    ['type' => 'section', 'section' => 'fairs', 'label' => '', 'url' => null, 'visible' => false],
                    ['type' => 'link', 'section' => null, 'label' => 'TIENDA ONLINE', 'url' => 'https://tienda.example.com', 'visible' => true],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $html = $this->get('/')->assertOk()->getContent();
        $nav = substr($html, strpos($html, '<nav'), strpos($html, '</nav>') - strpos($html, '<nav'));

        $this->assertStringContainsString('FROZEN RITES ZINE', $html);
        $this->assertLessThan(strpos($nav, 'INICIO'), strpos($nav, 'FECHAS'), 'custom order is kept');
        $this->assertStringNotContainsString('FERIAS', $nav, 'hidden tab is not rendered');
        $this->assertMatchesRegularExpression('~href="https://tienda\.example\.com"\s+target="_blank"~', $nav);
        $this->get('/ferias')->assertOk();
    }

    public function test_admin_edits_home_texts_and_hides_blocks(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Editor]));

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'notification_email' => 'avisos@frozenrites.test',
                'home_btn_primary' => 'VER LOS DISCOS',
                'home_concerts_tag' => 'LO QUE VIENE',
                'home_concerts_link' => 'TODAS LAS FECHAS (:count) →',
                'home_show_wall' => false,
                'home_show_rituals_grid' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('0', Setting::get('home_show_wall'));

        $this->get('/')
            ->assertSee('VER LOS DISCOS')
            ->assertDontSee('ENTRAR A LOS RITUALES')
            ->assertSee('LO QUE VIENE')
            ->assertSeeText('TODAS LAS FECHAS (')
            ->assertDontSee(':count')
            ->assertDontSee('MURO DE LA COMUNIDAD')
            ->assertDontSee('LOS RITUALES</span>', false);
    }

    public function test_section_titles_are_editable_and_used_as_browser_title(): void
    {
        Setting::putMany(['concerts_title' => 'Fechas en vivo', 'community_title' => 'La escena']);

        $this->get('/conciertos')->assertSee('<title>Fechas en vivo · Frozen Rites</title>', false)->assertSee('Fechas en vivo');
        $this->get('/comunidad')->assertSee('<title>La escena · Frozen Rites</title>', false);
    }
}
