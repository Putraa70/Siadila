<?php

namespace App\Policies;

use App\Models\Arsip;
use App\Models\User;

class ArsipStatisPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('arsipstatis.view');
    }

    public function view(User $user, Arsip $arsip): bool
    {
        return $arsip->tipe_arsip === 'STATIS' && $user->can('arsipstatis.view');
    }

    public function download(User $user, Arsip $arsip): bool
    {
        return $arsip->tipe_arsip === 'STATIS' && $user->can('arsipstatis.download');
    }

    public function create(User $user): bool
    {
        return $user->can('arsipstatis.view') && $user->can('arsip.create');
    }

    public function update(User $user, Arsip $arsip): bool
    {
        return $arsip->tipe_arsip === 'STATIS'
            && $user->can('arsipstatis.view')
            && $user->can('arsip.update');
    }

    public function delete(User $user, Arsip $arsip): bool
    {
        return $arsip->tipe_arsip === 'STATIS'
            && $user->can('arsipstatis.view')
            && $user->can('arsip.delete');
    }

    public function restore(User $user): bool
    {
        return $user->can('arsipstatis.view') && $user->can('arsip.restore');
    }
}
