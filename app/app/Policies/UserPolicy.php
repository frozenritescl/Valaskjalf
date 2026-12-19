<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\GatesByAbility;
use Illuminate\Database\Eloquent\Model;

class UserPolicy
{
    use GatesByAbility {
        delete as protected baseDelete;
    }

    protected function allows(User $user): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    /** Nobody deletes their own account, so there is always a super admin left. */
    public function delete(User $user, Model $target): bool
    {
        return $this->baseDelete($user, $target) && $user->id !== $target->id;
    }
}
