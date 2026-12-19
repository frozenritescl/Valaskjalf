<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CatalogSeeder::class, SettingSeeder::class]);
    }

    private function userWith(Role $role, bool $active = true): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => $active]);
    }

    public static function matrix(): array
    {
        $content = ['/admin/rituals', '/admin/concerts', '/admin/fairs', '/admin/ajustes'];
        $community = ['/admin/shops', '/admin/posts', '/admin/shop-applications', '/admin/categories', '/admin/communes'];
        $system = ['/admin/users'];

        return [
            'super admin' => [Role::SuperAdmin, [...$content, ...$community, ...$system], []],
            'editor' => [Role::Editor, $content, [...$community, ...$system]],
            'moderator' => [Role::Moderator, $community, [...$content, ...$system]],
        ];
    }

    #[DataProvider('matrix')]
    public function test_staff_roles_see_only_their_sections(Role $role, array $allowed, array $denied): void
    {
        $this->actingAs($this->userWith($role));

        $this->get('/admin')->assertOk();

        foreach ($allowed as $url) {
            $this->get($url)->assertOk();
        }

        foreach ($denied as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_shop_owner_cannot_enter_admin_but_can_enter_tienda(): void
    {
        $owner = $this->userWith(Role::Shop);
        Shop::query()->create(['name' => 'Bóveda Negra', 'category_id' => 1, 'commune_id' => 1, 'user_id' => $owner->id]);

        $this->actingAs($owner)->get('/admin')->assertForbidden();
        $this->actingAs($owner)->get('/tienda')->assertOk();
    }

    public function test_inactive_staff_is_locked_out(): void
    {
        $this->actingAs($this->userWith(Role::SuperAdmin, active: false))->get('/admin')->assertForbidden();
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }
}
