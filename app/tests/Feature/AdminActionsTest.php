<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Enums\Role;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\SettingSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminActionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, SettingSeeder::class]);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_editor_saves_site_texts_and_they_show_on_the_site(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Editor]));

        Livewire::test(ManageSettings::class)
            ->fillForm(['home_kicker' => 'BLACK METAL DESDE CHILE', 'notification_email' => 'avisos@frozenrites.test'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('avisos@frozenrites.test', Setting::get('notification_email'));
        $this->get('/')->assertSee('BLACK METAL DESDE CHILE');
    }

    public function test_moderator_approves_and_rejects_posts(): void
    {
        $moderator = User::factory()->create(['role' => Role::Moderator]);
        $shop = Shop::query()->create(['name' => 'Cripta Textil', 'category_id' => 1, 'commune_id' => 1]);
        $ok = $shop->posts()->create(['body' => 'Parches nuevos']);
        $bad = $shop->posts()->create(['body' => 'Spam']);

        $this->actingAs($moderator);

        Livewire::test(ListPosts::class)
            ->callAction(TestAction::make('approve')->table($ok))
            ->callAction(TestAction::make('reject')->table($bad), ['reason' => 'No es de la escena']);

        $this->assertSame(PostStatus::Approved, $ok->fresh()->status);
        $this->assertSame($moderator->id, $ok->fresh()->reviewed_by);
        $this->assertNotNull($ok->fresh()->published_at);
        $this->assertSame(PostStatus::Rejected, $bad->fresh()->status);
        $this->assertSame('No es de la escena', $bad->fresh()->rejection_reason);

        $this->get('/muro')->assertSee('Parches nuevos')->assertDontSee('Spam');
    }
}
