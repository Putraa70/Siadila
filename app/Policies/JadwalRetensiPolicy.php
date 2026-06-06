<?php

namespace App\Policies;

use App\Models\JadwalRetensi;
use App\Models\User;

class JadwalRetensiPolicy
{
    public function viewAny(User $user): bool { return $user->can('jra.view'); }
    public function view(User $user, JadwalRetensi $jadwalRetensi): bool { return $user->can('jra.view'); }
    public function create(User $user): bool { return $user->can('jra.create'); }
    public function update(User $user, JadwalRetensi $jadwalRetensi): bool { return $user->can('jra.update'); }
    public function delete(User $user, JadwalRetensi $jadwalRetensi): bool { return $user->can('jra.delete'); }
    public function restore(User $user, JadwalRetensi $jadwalRetensi): bool { return $user->can('jra.update'); }
}
