<?php

namespace App\Actions;

use App\Models\Shop;
use App\Notifications\ShopInvitation;
use Illuminate\Support\Facades\Password;

/** Sends (or re-sends) the "create your password" mail to the shop's account. */
class InviteShopOwner
{
    public function handle(Shop $shop): void
    {
        $user = $shop->user ?? throw new \LogicException('La tienda no tiene una cuenta asociada.');

        $token = Password::broker('shops')->createToken($user);

        $user->notify(new ShopInvitation($shop, $token));
    }
}
