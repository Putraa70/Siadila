<?php

namespace App\Policies;

use App\Models\Arsip;
use App\Models\User;

class ArsipVitalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('arsipvital.view') || $user->can('arsipvital.request');
    }

    public function view(User $user, Arsip $arsip): bool
    {
        if (! $arsip->isVital()) {
            return false;
        }

        if ($user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])) {
            return $user->can('arsipvital.view');
        }

        if ($user->hasRole('Admin Unit')) {
            return $user->can('arsipvital.view') && (int) $user->unit_id === (int) $arsip->unit_id;
        }

        return $user->can('arsipvital.request');
    }

    public function request(User $user, Arsip $arsip): bool
    {
        return $arsip->isVital()
            && $user->can('arsipvital.request')
            && ! $user->hasRole(['Super Admin', 'Arsiparis'])
            && ! $user->can('arsipvital.download');
    }

    public function approve(User $user): bool
    {
        return $user->can('arsipvital.approve');
    }

    public function download(User $user, Arsip $arsip): bool
    {
        return $arsip->isVital()
            && (
                $user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])
                || ($user->hasRole('Admin Unit') && (int) $user->unit_id === (int) $arsip->unit_id && $user->can('arsipvital.download'))
            );
    }

    public function recover(User $user, Arsip $arsip): bool
    {
        return $arsip->isVital() && $user->can('arsipvital.recover');
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['Super Admin', 'Arsiparis'])
            && $user->can('arsipvital.view')
            && $user->can('arsip.create');
    }

    public function update(User $user, Arsip $arsip): bool
    {
        return $arsip->isVital()
            && $user->hasRole(['Super Admin', 'Arsiparis'])
            && $user->can('arsipvital.approve');
    }

    public function archive(User $user, Arsip $arsip): bool
    {
        return $arsip->isVital()
            && $user->hasRole(['Super Admin', 'Arsiparis'])
            && $user->can('arsipvital.approve');
    }

    public function restore(User $user): bool
    {
        return $user->hasRole(['Super Admin', 'Arsiparis'])
            && $user->can('arsipvital.approve');
    }
}
