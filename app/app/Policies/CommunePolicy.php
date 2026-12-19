<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\GatesByAbility;

class CommunePolicy
{
    use GatesByAbility;

    protected function allows(User $user): bool
    {
        return $user->canModerate();
    }
}
