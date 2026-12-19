<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\PostStatus;
use App\Enums\Role;
use App\Filament\Resources\ShopApplications\Pages\ListShopApplications;
use App\Filament\Tienda\Pages\EditMyShop;
use App\Filament\Tienda\Resources\Posts\Pages\CreateMyPost;
use App\Filament\Tienda\Resources\Posts\Pages\EditMyPost;
use App\Filament\Tienda\Resources\Posts\Pages\ListMyPosts;
use App\Mail\PostSubmitted;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\ShopApplication;
use App\Models\User;
use App\Notifications\PostReviewed;
use App\Notifications\ShopInvitation;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\SettingSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, SettingSeeder::class]);
        Setting::putMany(['notification_email' => 'equipo@frozenrites.test']);
        Mail::fake();
        Notification::fake();
    }

    private function ownerWithShop(string $email = 'dueno@tienda.test'): array
    {
        $owner = User::factory()->create(['role' => Role::Shop, 'email' => $email]);
        $shop = Shop::query()->create(['name' => 'Cripta Textil '.$email, 'category_id' => 1, 'commune_id' => 1, 'user_id' => $owner->id]);

        return [$owner, $shop];
    }

    public function test_moderator_turns_an_application_into_a_shop_and_invites_the_owner(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $application = ShopApplication::query()->create([
            'contact_name' => 'Ana', 'email' => 'ana@boveda.test', 'shop_name' => 'Bóveda Negra',
            'category' => 'Discos', 'commune' => 'ñuñoa', 'instagram' => '@bovedanegra',
        ]);

        $this->actingAs(User::factory()->create(['role' => Role::Moderator]));

        Livewire::test(ListShopApplications::class)
            ->callAction(TestAction::make('approveApplication')->table($application))
            ->assertHasNoFormErrors();

        $shop = Shop::query()->where('name', 'Bóveda Negra')->firstOrFail();
        $owner = $shop->user;

        $this->assertSame('Discos', $shop->category->name);
        $this->assertSame('Ñuñoa', $shop->commune->name, 'free-text comuna is matched ignoring case/accents');
        $this->assertSame('bovedanegra', $shop->instagram);
        $this->assertSame(Role::Shop, $owner->role);
        $this->assertSame('ana@boveda.test', $owner->email);
        $this->assertSame(ApplicationStatus::Approved, $application->fresh()->status);
        $this->assertSame($shop->id, $application->fresh()->shop_id);

        Notification::assertSentTo($owner, ShopInvitation::class, function (ShopInvitation $n) use ($owner) {
            return str_contains($n->toMail($owner)->actionUrl, '/tienda/password-reset/reset');
        });
    }

    public function test_application_with_an_existing_email_is_rejected(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        User::factory()->create(['email' => 'ana@boveda.test']);
        $application = ShopApplication::query()->create([
            'contact_name' => 'Ana', 'email' => 'ana@boveda.test', 'shop_name' => 'Bóveda Negra', 'category' => 'Discos', 'commune' => 'Ñuñoa',
        ]);

        $this->actingAs(User::factory()->create(['role' => Role::Moderator]));

        Livewire::test(ListShopApplications::class)
            ->callAction(TestAction::make('approveApplication')->table($application))
            ->assertHasFormErrors(['email' => 'unique']);

        $this->assertSame(0, Shop::query()->count());
    }

    public function test_owner_submits_a_post_which_stays_pending_and_alerts_the_team(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('tienda'));
        [$owner, $shop] = $this->ownerWithShop();
        $this->actingAs($owner);

        Livewire::test(CreateMyPost::class)
            ->fillForm(['body' => 'Llegaron parches nuevos'])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::query()->sole();
        $this->assertSame($shop->id, $post->shop_id);
        $this->assertSame(PostStatus::Pending, $post->status);
        Mail::assertSent(PostSubmitted::class, fn ($m) => $m->hasTo('equipo@frozenrites.test'));

        $this->get('/muro')->assertDontSee('Llegaron parches nuevos');
    }

    public function test_owner_is_told_about_the_review_and_can_resubmit_after_rejection(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('tienda'));
        [$owner, $shop] = $this->ownerWithShop();
        $moderator = User::factory()->create(['role' => Role::Moderator]);
        $post = $shop->posts()->create(['body' => 'Texto con error']);

        $post->reject($moderator, 'Falta el precio');
        Notification::assertSentTo($owner, PostReviewed::class);

        $this->actingAs($owner);
        Livewire::test(EditMyPost::class, ['record' => $post->getKey()])
            ->fillForm(['body' => 'Texto corregido, $10.000'])
            ->call('save')
            ->assertHasNoFormErrors();

        $post->refresh();
        $this->assertSame(PostStatus::Pending, $post->status);
        $this->assertNull($post->rejection_reason);
        Mail::assertSent(PostSubmitted::class);
    }

    public function test_owner_only_sees_and_edits_their_own_posts(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('tienda'));
        [$owner, $shop] = $this->ownerWithShop();
        [, $other] = $this->ownerWithShop('otra@tienda.test');
        $mine = $shop->posts()->create(['body' => 'Mía']);
        $theirs = $other->posts()->create(['body' => 'Ajena']);
        $approved = $shop->posts()->create(['body' => 'Ya aprobada', 'status' => PostStatus::Approved, 'published_at' => now()]);

        $this->actingAs($owner);

        Livewire::test(ListMyPosts::class)
            ->assertCanSeeTableRecords([$mine, $approved])
            ->assertCanNotSeeTableRecords([$theirs]);

        $this->get('/tienda/publicaciones/'.$theirs->id.'/edit')->assertNotFound();
        $this->get('/tienda/publicaciones/'.$approved->id.'/edit')->assertForbidden();
    }

    public function test_owner_edits_their_listing_but_not_name_or_category(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('tienda'));
        [$owner, $shop] = $this->ownerWithShop();
        $this->actingAs($owner);

        Livewire::test(EditMyShop::class)
            ->fillForm(['tagline' => 'Parches y poleras', 'instagram' => '@criptatextil', 'name' => 'Otro nombre'])
            ->call('save')
            ->assertHasNoFormErrors();

        $shop->refresh();
        $this->assertSame('Parches y poleras', $shop->tagline);
        $this->assertSame('criptatextil', $shop->instagram);
        $this->assertStringStartsWith('Cripta Textil', $shop->name);
    }
}
