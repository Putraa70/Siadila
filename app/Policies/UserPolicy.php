<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    public function view(User $user, User $target): bool
    {
        return $user->can('users.view');
    }

    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    public function update(User $user, User $target): bool
    {
        return $user->can('users.update');
    }

    public function delete(User $user, User $target): bool
    {
        return $user->id !== $target->id && $user->can('users.delete');
    }

    public function resetPassword(User $user, User $target): bool
    {
        return $user->id !== $target->id && $user->can('users.reset-password');
    }

    public function assignRole(User $user, User $target): bool
    {
        return $user->can('users.assign-role');
    }
}
