<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->status === UserStatus::Active;
    }

    public function create(User $actor): bool
    {
        return $this->viewAny($actor) && $actor->role === UserRole::Admin;
    }

    public function update(User $actor, User $user): bool
    {
        return $this->viewAny($actor) && ($actor->is($user) || $actor->role === UserRole::Admin);
    }

    public function delete(User $actor, User $user): bool
    {
        return $this->create($actor) && ! $actor->is($user);
    }
}
