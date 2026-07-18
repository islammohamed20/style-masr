<?php

namespace App\Policies;

use App\Models\User;
use App\Models\User as TargetUser;

class UserPolicy
{
    public function viewAny(User $user): bool { return $user->is_admin; }

    public function view(User $user, TargetUser $target): bool
    {
        return $user->is_admin || $user->id === $target->id;
    }

    public function update(User $user, TargetUser $target): bool
    {
        return $user->is_admin || $user->id === $target->id;
    }

    public function delete(User $user, TargetUser $target): bool
    {
        return $user->is_admin && $user->id !== $target->id;
    }

    public function block(User $user): bool { return $user->is_admin; }
}