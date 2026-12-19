<?php

namespace App\Policies;

use App\Enums\PostStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Moderators handle every post; a shop owner sees and submits only its own, and edits it while pending. */
class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canModerate() || $this->isShopOwner($user);
    }

    public function view(User $user, Model $post): bool
    {
        return $user->canModerate() || $this->owns($user, $post);
    }

    public function create(User $user): bool
    {
        return $user->canModerate() || $this->isShopOwner($user);
    }

    public function update(User $user, Model $post): bool
    {
        return $user->canModerate() || ($this->owns($user, $post) && $post->status !== PostStatus::Approved);
    }

    public function delete(User $user, Model $post): bool
    {
        return $user->canModerate() || $this->owns($user, $post);
    }

    public function deleteAny(User $user): bool
    {
        return $user->canModerate();
    }

    public function restore(User $user, Model $post): bool
    {
        return $user->canModerate();
    }

    public function restoreAny(User $user): bool
    {
        return $user->canModerate();
    }

    public function forceDelete(User $user, Model $post): bool
    {
        return $user->isSuperAdmin();
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function moderate(User $user): bool
    {
        return $user->canModerate();
    }

    private function isShopOwner(User $user): bool
    {
        return $user->is_active && $user->role === Role::Shop && $user->shop()->exists();
    }

    private function owns(User $user, Model $post): bool
    {
        return $user->is_active && $user->role === Role::Shop && $post->shop_id === $user->shop()->value('id');
    }
}
