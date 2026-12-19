<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Resources\Rituals\Pages\EditRitual;
use App\Models\Ritual;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RitualExtrasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_ritual_page_shows_a_privacy_friendly_youtube_player_only_when_set(): void
    {
        $ritual = Ritual::query()->where('number', 'IX')->firstOrFail();

        $this->get('/rituales/ix')->assertOk()->assertDontSee('ESCÚCHALO')->assertDontSee('youtube');

        $ritual->update(['youtube_url' => 'https://youtu.be/dQw4w9WgXcQ?si=abc']);

        $this->get('/rituales/ix')
            ->assertSee('ESCÚCHALO')
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0', false)
            ->assertSee('loading="lazy"', false);
    }

    public function test_panel_rejects_links_that_are_not_youtube(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => Role::Editor]));
        $ritual = Ritual::query()->where('number', 'IX')->firstOrFail();

        Livewire::test(EditRitual::class, ['record' => $ritual->getKey()])
            ->fillForm(['youtube_url' => 'https://vimeo.com/123'])
            ->call('save')
            ->assertHasFormErrors(['youtube_url']);

        Livewire::test(EditRitual::class, ['record' => $ritual->getKey()])
            ->fillForm(['youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $ritual->fresh()->youtube_url);
    }

    public function test_cards_show_the_spanish_image_and_stay_unchanged_without_one(): void
    {
        Ritual::query()->where('number', 'IX')->update(['image_es' => 'rituals/ritual-ix-frost-es.png']);

        $html = $this->get('/rituales')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'ritual-card-img'), 'only the ritual with an image gets one');
        $this->assertStringContainsString('/uploads/rituals/ritual-ix-frost-es.png', $html);
    }

    public function test_every_page_has_the_icy_frame_and_snow(): void
    {
        $this->get('/conciertos')
            ->assertSee('sheet fr-frame', false)
            ->assertSee('class="fr-snow" aria-hidden="true"', false);
        $this->assertSame(40, substr_count($this->get('/')->getContent(), 'class="fr-flake"'));
    }
}
