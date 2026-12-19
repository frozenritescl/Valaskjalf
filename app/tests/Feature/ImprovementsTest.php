<?php

namespace Tests\Feature;

use App\Models\Concert;
use App\Models\Ritual;
use App\Models\Setting;
use App\Support\ConcertCalendar;
use App\Support\ImageOptimizer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImprovementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function bigJpeg(int $w = 3000, int $h = 3750): string
    {
        $im = imagecreatetruecolor($w, $h);
        for ($i = 0; $i < 400; $i++) {
            imagefilledellipse($im, random_int(0, $w), random_int(0, $h), random_int(20, 400), random_int(20, 400), imagecolorallocate($im, random_int(0, 255), random_int(0, 255), random_int(0, 255)));
        }
        ob_start();
        imagejpeg($im, null, 95);

        return (string) ob_get_clean();
    }

    public function test_optimizer_shrinks_to_the_bounding_box_as_webp(): void
    {
        $original = $this->bigJpeg();
        $webp = ImageOptimizer::toWebp($original, 'cover');

        $this->assertNotNull($webp);
        $this->assertStringStartsWith('RIFF', $webp);
        $this->assertLessThan(strlen($original), strlen($webp));
        [$w, $h] = getimagesizefromstring($webp);
        $this->assertSame([1440, 1800], [$w, $h]);
    }

    public function test_uploads_from_the_panel_are_stored_as_webp(): void
    {
        Storage::fake('uploads');
        \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
        $this->actingAs(\App\Models\User::factory()->create(['role' => \App\Enums\Role::Editor]));
        $ritual = Ritual::query()->where('number', 'IX')->firstOrFail();
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('lamina.jpg', $this->bigJpeg());

        \Livewire\Livewire::test(\App\Filament\Resources\Rituals\Pages\EditRitual::class, ['record' => $ritual->getKey()])
            ->fillForm(['image_es' => $file])
            ->call('save')
            ->assertHasNoFormErrors();

        $path = $ritual->fresh()->image_es;
        $this->assertStringStartsWith('rituals/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('uploads')->assertExists($path);
    }

    public function test_optimizer_leaves_files_it_cannot_improve(): void
    {
        $this->assertNull(ImageOptimizer::toWebp('not an image', 'logo'));
    }

    public function test_command_converts_existing_uploads_and_updates_records(): void
    {
        Storage::fake('uploads');
        Storage::disk('uploads')->put('rituals/ix.jpg', $this->bigJpeg());
        Storage::disk('uploads')->put('concerts/poster.jpg', $this->bigJpeg(2000, 2800));
        Ritual::query()->where('number', 'IX')->update(['image_es' => 'rituals/ix.jpg']);
        // Two concerts sharing one poster (ReplicateAction copies the path).
        Concert::query()->create(['date' => today()->addDay(), 'name' => 'A', 'venue' => 'X', 'image' => 'concerts/poster.jpg']);
        Concert::query()->create(['date' => today()->addDays(2), 'name' => 'B', 'venue' => 'X', 'image' => 'concerts/poster.jpg']);

        $this->artisan('images:optimize')->assertSuccessful();

        $this->assertSame('rituals/ix.webp', Ritual::query()->where('number', 'IX')->value('image_es'));
        $this->assertSame(['concerts/poster.webp'], Concert::query()->whereIn('name', ['A', 'B'])->pluck('image')->unique()->values()->all());
        Storage::disk('uploads')->assertExists(['rituals/ix.webp', 'concerts/poster.webp']);
        Storage::disk('uploads')->assertMissing(['rituals/ix.jpg', 'concerts/poster.jpg']);
    }

    public function test_dry_run_changes_nothing(): void
    {
        Storage::fake('uploads');
        Storage::disk('uploads')->put('rituals/ix.jpg', $this->bigJpeg());
        Ritual::query()->where('number', 'IX')->update(['image_es' => 'rituals/ix.jpg']);

        $this->artisan('images:optimize --dry-run')->assertSuccessful();

        $this->assertSame('rituals/ix.jpg', Ritual::query()->where('number', 'IX')->value('image_es'));
        Storage::disk('uploads')->assertExists('rituals/ix.jpg');
    }

    public function test_concert_calendar_links_and_ics_file(): void
    {
        $concert = Concert::query()->create(['date' => '2027-01-15', 'time' => '20:00', 'name' => 'Avatar', 'venue' => 'Teatro Cariola', 'city' => 'Santiago', 'tickets_url' => 'https://example.com/t']);
        $this->travelTo('2027-01-01 12:00');

        $google = ConcertCalendar::googleUrl($concert);
        $this->assertStringContainsString('dates=20270115T200000%2F20270115T230000', $google);
        $this->assertStringContainsString('ctz=America%2FSantiago', $google);

        $this->get(route('conciertos.show', $concert))->assertSee('AGREGAR A MI CALENDARIO')->assertSee('calendar.google.com', false);

        $ics = $this->get(route('conciertos.calendar', $concert))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->getContent();

        // 20:00 in Santiago (summer, UTC-3) is 23:00 UTC.
        $this->assertStringContainsString("DTSTART:20270115T230000Z\r\n", $ics);
        $this->assertStringContainsString('SUMMARY:Avatar', $ics);
        $this->assertStringContainsString('LOCATION:Teatro Cariola\, Santiago\, Chile', $ics);
    }

    public function test_concerts_filter_by_month_and_city(): void
    {
        $this->travelTo('2027-01-01 12:00');
        Concert::query()->delete();
        Concert::query()->create(['date' => '2027-01-10', 'name' => 'Enero Stgo', 'venue' => 'X', 'city' => 'Santiago']);
        Concert::query()->create(['date' => '2027-02-10', 'name' => 'Febrero Stgo', 'venue' => 'X', 'city' => 'Santiago']);
        Concert::query()->create(['date' => '2027-02-12', 'name' => 'Febrero Conce', 'venue' => 'X', 'city' => 'Concepción']);

        $this->get('/conciertos')->assertSee('Febrero 2027')->assertSee('Concepción')->assertSee('Enero Stgo')->assertSee('Febrero Conce');
        $this->get('/conciertos?mes=2027-02')->assertDontSee('Enero Stgo')->assertSee('Febrero Stgo')->assertSee('2 fechas con este filtro');
        $this->get('/conciertos?mes=2027-02&ciudad=Concepción')->assertDontSee('Febrero Stgo')->assertSee('Febrero Conce');
        $this->get('/conciertos?mes=1999-01&ciudad=Marte')->assertOk()->assertSee('Enero Stgo')->assertDontSee('con este filtro');
    }

    public function test_analytics_only_after_consent_and_only_in_production(): void
    {
        $this->get('/')->assertDontSee('fr-consent');

        Setting::putMany(['analytics_ga4_id' => 'G-TEST12345']);
        $this->get('/')->assertDontSee('fr-consent');

        $this->app['env'] = 'production';
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('id="fr-consent"', $html);
        $this->assertStringContainsString('"G-TEST12345"', $html);
        $this->assertStringNotContainsString('<script async src="https://www.googletagmanager.com', $html, 'gtag is injected only after consent');
        $this->assertStringContainsString('Preferencias de cookies', $html);
    }
}
