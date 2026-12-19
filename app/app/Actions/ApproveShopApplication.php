<?php

namespace App\Actions;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\Shop;
use App\Models\ShopApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Turns an application into a live shop: creates the owner account (random password,
 * replaced through the invitation), the shop listing, and marks the application approved.
 */
class ApproveShopApplication
{
    /** False when the shop was created but the invitation mail could not be sent. */
    public bool $invited = false;

    public function __construct(private InviteShopOwner $invite)
    {
    }

    /**
     * @param  array{name: string, email: string, contact_name: string, category_id: int, commune_id: int, instagram: ?string, tagline: ?string}  $data
     */
    public function handle(ShopApplication $application, array $data): Shop
    {
        if (User::query()->where('email', $data['email'])->exists()) {
            throw ValidationException::withMessages(['email' => 'Ya existe una cuenta con ese correo.']);
        }

        $shop = DB::transaction(function () use ($application, $data) {
            $user = User::query()->create([
                'name' => $data['contact_name'],
                'email' => $data['email'],
                'password' => Str::password(32),
                'role' => Role::Shop,
                'is_active' => true,
            ]);

            $shop = Shop::query()->create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'category_id' => $data['category_id'],
                'commune_id' => $data['commune_id'],
                'instagram' => filled($data['instagram'] ?? null) ? ltrim($data['instagram'], '@ ') : null,
                'tagline' => $data['tagline'] ?? null,
                'is_active' => true,
            ]);

            $application->update(['status' => ApplicationStatus::Approved, 'shop_id' => $shop->id]);

            return $shop;
        });

        try {
            $this->invite->handle($shop->load('user'));
            $this->invited = true;
        } catch (Throwable $e) {
            Log::error('No se pudo enviar la invitación de tienda', ['shop_id' => $shop->id, 'error' => $e->getMessage()]);
        }

        return $shop;
    }
}
