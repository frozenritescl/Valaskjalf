<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Policies\Concerns\GatesByAbility;
use Illuminate\Database\Eloquent\Model;

class ShopPolicy
{
    use GatesByAbility {
        view as protected staffView;
        update as protected staffUpdate;
    }

    protected function allows(User $user): bool
    {
        return $user->canModerate();
    }

    public function view(User $user, Model $shop): bool
    {
        return $this->staffView($user, $shop) || $this->owns($user, $shop);
    }

    /** Owners edit their own listing from the tienda panel. */
    public function update(User $user, Model $shop): bool
    {
        return $this->staffUpdate($user, $shop) || $this->owns($user, $shop);
    }

    private function owns(User $user, Model $shop): bool
    {
        return $user->is_active && $user->role === Role::Shop && $shop->user_id === $user->id;
    }
}
