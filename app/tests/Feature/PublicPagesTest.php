<?php

namespace Tests\Feature;

use App\Models\Concert;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoShopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_public_page_renders_with_seeded_content(): void
    {
        $this->seed([DatabaseSeeder::class, DemoShopSeeder::class]);

        foreach (['/', '/rituales', '/rituales/ix', '/conciertos', '/comunidad', '/tiendas/boveda-negra', '/muro', '/ferias', '/sumate'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/rituales/ix')->assertSee('Grieghallen');
        $this->get('/rituales/xx')->assertNotFound();
    }

    public function test_pages_render_when_everything_is_empty(): void
    {
        foreach (['/', '/rituales', '/conciertos', '/comunidad', '/muro', '/ferias', '/sumate'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_past_concerts_are_hidden_from_listing(): void
    {
        Concert::query()->create(['date' => today()->subDay(), 'name' => 'Ya pasó', 'venue' => 'X']);
        Concert::query()->create(['date' => today()->addDay(), 'name' => 'Se viene', 'venue' => 'Y']);

        $this->get('/conciertos')->assertSee('Se viene')->assertDontSee('Ya pasó');
    }
}
