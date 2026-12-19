<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Resources\Rituals\Pages\EditRitual;
use App\Models\Concert;
use App\Models\Ritual;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LogosAndFactSheetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_band_logos_show_next_to_the_date_in_order_everywhere(): void
    {
        $concert = Concert::query()->create([
            'date' => today()->addDays(2), 'name' => 'Ellende + Thyrfing', 'venue' => 'Sala X',
            'band_logos' => ['concerts/logos/ellende.png', 'concerts/logos/thyrfing.png'],
        ]);

        foreach (['/conciertos', '/', route('conciertos.show', $concert)] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $first = strpos($html, '/uploads/concerts/logos/ellende.png');
            $second = strpos($html, '/uploads/concerts/logos/thyrfing.png');

            $this->assertNotFalse($first, "logos on {$url}");
            $this->assertGreaterThan($first, $second, "logo order kept on {$url}");
        }
    }

    public function test_concerts_without_logos_render_as_before(): void
    {
        $this->get('/conciertos')->assertOk()->assertDontSee('/uploads/concerts/logos/');
    }

    public function test_fact_sheet_switches_language_with_spanish_fallback(): void
    {
        Ritual::query()->where('number', 'IX')->update(['origin_en' => 'Haugesund, Norway · 1991']);

        $html = $this->get('/rituales/ix')->assertOk()->getContent();

        $this->assertStringContainsString('ORIGEN', $html);
        $this->assertStringContainsString('ORIGIN', $html);
        $this->assertStringContainsString('Haugesund, Norway · 1991', $html);
        $this->assertStringContainsString('LINE-UP', $html);
        $this->assertStringContainsString("x-show=\"lang === 'en'\"", $html);
        // Line-up has no English value, so the English sheet repeats the Spanish one.
        $lineup = Ritual::query()->where('number', 'IX')->value('lineup');
        $this->assertSame(2, substr_count($html, e($lineup)));
    }

    public function test_without_english_values_only_the_spanish_sheet_is_rendered(): void
    {
        $this->get('/rituales/ix')->assertSee('ORIGEN')->assertDontSee('ORIGIN<');
    }

    public function test_panel_saves_the_english_fact_sheet(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => Role::Editor]));
        $ritual = Ritual::query()->where('number', 'IX')->firstOrFail();

        Livewire::test(EditRitual::class, ['record' => $ritual->getKey()])
            ->fillForm(['released_en' => 'August 4, 1994 · Osmose Productions'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('August 4, 1994 · Osmose Productions', $ritual->fresh()->released_en);
    }
}
