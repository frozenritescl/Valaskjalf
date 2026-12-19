<?php

namespace Tests\Feature;

use App\Models\Concert;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoShopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_sections_rituals_upcoming_concerts_and_shops(): void
    {
        $this->seed([DatabaseSeeder::class, DemoShopSeeder::class]);
        $past = Concert::query()->create(['date' => today()->subDays(3), 'name' => 'Concierto pasado', 'venue' => 'X']);

        $xml = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->getContent();

        $this->assertNotFalse(simplexml_load_string($xml), 'sitemap is valid XML');
        $this->assertStringContainsString(route('rituales.show', 'ix'), $xml);
        $this->assertStringContainsString(route('tiendas.show', 'boveda-negra'), $xml);
        $this->assertStringContainsString(route('conciertos.index'), $xml);
        $this->assertStringNotContainsString($past->slug, $xml);
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /', false)->assertDontSee('Sitemap:');
    }

    public function test_robots_in_production_blocks_panels_and_points_to_sitemap(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')->assertSee('Disallow: /admin', false)->assertSee('Disallow: /tienda', false)->assertSee('Sitemap:', false);
    }

    public function test_concert_page_has_music_event_structured_data(): void
    {
        $concert = Concert::query()->create(['date' => today()->addWeek(), 'time' => '21:00', 'name' => 'Blaze Bayley', 'venue' => 'Sala Metrónomo', 'tickets_url' => 'https://example.com/t']);

        $this->get(route('conciertos.show', $concert))
            ->assertOk()
            ->assertSee('"@type":"MusicEvent"', false)
            ->assertSee('"url":"https://example.com/t"', false);
    }

    public function test_unknown_page_uses_the_site_404(): void
    {
        $this->get('/no-existe')->assertNotFound()->assertSee('Esto se perdió en la niebla');
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
