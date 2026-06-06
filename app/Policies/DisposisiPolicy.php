<?php

namespace App\Policies;

use App\Models\Disposisi;
use App\Models\User;

class DisposisiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('disposisi.view');
    }

    public function view(User $user, Disposisi $disposisi): bool
    {
        if (! $user->can('disposisi.view')) {
            return (int) $user->id === (int) $disposisi->from_user_id
                || (int) $user->id === (int) $disposisi->to_user_id;
        }

        if ($user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])) {
            return true;
        }

        if ($user->hasRole('Admin Unit')) {
            return (int) $disposisi->from_unit_id === (int) $user->unit_id
                || (int) $disposisi->to_unit_id === (int) $user->unit_id;
        }

        return (int) $user->id === (int) $disposisi->from_user_id
            || (int) $user->id === (int) $disposisi->to_user_id;
    }

    public function create(User $user): bool
    {
        return $user->can('disposisi.create');
    }

    public function update(User $user, Disposisi $disposisi): bool
    {
        return $user->can('disposisi.update')
            && $disposisi->status === Disposisi::STATUS_PENDING;
    }

    public function approve(User $user, Disposisi $disposisi): bool
    {
        return $user->can('disposisi.approve')
            && $disposisi->status === Disposisi::STATUS_PENDING;
    }

    public function reject(User $user, Disposisi $disposisi): bool
    {
        return $user->can('disposisi.reject')
            && $disposisi->status === Disposisi::STATUS_PENDING;
    }

    public function complete(User $user, Disposisi $disposisi): bool
    {
        return $user->can('disposisi.complete')
            && $user->id === $disposisi->to_user_id
            && $disposisi->status === Disposisi::STATUS_DIPROSES;
    }
}
