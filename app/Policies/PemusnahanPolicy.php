<?php

namespace App\Policies;

use App\Models\Pemusnahan;
use App\Models\User;

class PemusnahanPolicy
{
    public function viewAny(User $user): bool { return $user->can('pemusnahan.view'); }
    public function view(User $user, Pemusnahan $pemusnahan): bool { return $user->can('pemusnahan.view'); }
    public function create(User $user): bool { return $user->can('pemusnahan.create'); }
    public function verify(User $user, Pemusnahan $pemusnahan): bool
    {
        return $user->can('pemusnahan.verify')
            && $pemusnahan->status === Pemusnahan::STATUS_DIAJUKAN
            && (int) $pemusnahan->requested_by !== (int) $user->id;
    }

    public function approve(User $user, Pemusnahan $pemusnahan): bool
    {
        return $user->can('pemusnahan.approve')
            && $pemusnahan->status === Pemusnahan::STATUS_DIVERIFIKASI
            && (int) $pemusnahan->requested_by !== (int) $user->id
            && (int) $pemusnahan->verified_by !== (int) $user->id;
    }

    public function destroyRecord(User $user, Pemusnahan $pemusnahan): bool
    {
        return $user->can('pemusnahan.destroy')
            && $pemusnahan->status === Pemusnahan::STATUS_DISETUJUI
            && ! in_array((int) $user->id, array_filter([
                (int) $pemusnahan->requested_by,
                (int) $pemusnahan->verified_by,
                (int) $pemusnahan->approved_by,
            ]), true);
    }
}
