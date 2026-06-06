<?php

namespace App\Policies;

use App\Models\Retensi;
use App\Models\User;

class RetensiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('retensi.view');
    }

    public function view(User $user, Retensi $retensi): bool
    {
        return $user->can('retensi.view') || $user->can('arsip.view');
    }

    public function evaluate(User $user): bool
    {
        return $user->can('retensi.evaluate');
    }

    public function transfer(User $user): bool
    {
        return $user->can('retensi.transfer');
    }
}
