<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\GatesByAbility;

class CategoryPolicy
{
    use GatesByAbility;

    protected function allows(User $user): bool
    {
        return $user->canModerate();
    }
}
