<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Auth\Access\HandlesAuthorization;

class PeminjamanPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('peminjaman.view');
    }

    public function view(User $user, Peminjaman $peminjaman): bool
    {
        if (! $user->can('peminjaman.view')) {
            return false;
        }

        if ($user->hasRole(['Super Admin', 'Arsiparis'])) {
            return true;
        }

        if ($user->hasRole('Admin Unit')) {
            return (int) $peminjaman->requestedBy?->unit_id === (int) $user->unit_id
                || (int) $peminjaman->arsip?->unit_id === (int) $user->unit_id;
        }

        return (int) $peminjaman->requested_by === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('peminjaman.create');
    }

    public function approve(User $user): bool
    {
        return $user->can('peminjaman.approve');
    }

    public function reject(User $user): bool
    {
        return $user->can('peminjaman.approve');
    }

    public function return(User $user): bool
    {
        return $user->can('peminjaman.return');
    }
}
