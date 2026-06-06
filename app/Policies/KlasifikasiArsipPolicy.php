<?php

namespace App\Policies;

use App\Models\KlasifikasiArsip;
use App\Models\User;

class KlasifikasiArsipPolicy
{
    public function viewAny(User $user): bool { return $user->can('klasifikasi.view'); }
    public function view(User $user, KlasifikasiArsip $klasifikasiArsip): bool { return $user->can('klasifikasi.view'); }
    public function create(User $user): bool { return $user->can('klasifikasi.create'); }
    public function update(User $user, KlasifikasiArsip $klasifikasiArsip): bool { return $user->can('klasifikasi.update'); }
    public function delete(User $user, KlasifikasiArsip $klasifikasiArsip): bool { return $user->can('klasifikasi.delete'); }
    public function restore(User $user, KlasifikasiArsip $klasifikasiArsip): bool { return $user->can('klasifikasi.update'); }
}
