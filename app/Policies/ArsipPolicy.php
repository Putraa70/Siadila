<?php

namespace App\Policies;

use App\Models\Arsip;
use App\Models\User;
use App\Support\Search\SearchPermissionService;

class ArsipPolicy
{
    public function viewAny(User $user): bool { return $user->can('arsip.view'); }
    public function view(User $user, Arsip $arsip): bool
    {
        return $user->can('arsip.view') && $this->visibleToUser($user, $arsip);
    }

    public function create(User $user): bool { return $user->can('arsip.create'); }
    public function update(User $user, Arsip $arsip): bool { return $arsip->isVital() ? $user->can('arsipvital.approve') : $user->can('arsip.update'); }
    public function delete(User $user, Arsip $arsip): bool { return ! $arsip->isVital() && $user->can('arsip.delete'); }
    public function restore(User $user, Arsip $arsip): bool { return $user->can('arsip.restore'); }
    public function download(User $user, Arsip $arsip): bool
    {
        if (! $this->visibleToUser($user, $arsip)) {
            return false;
        }

        return $arsip->isVital()
            ? $user->can('arsipvital.download')
            : $user->can('arsip.download');
    }

    private function visibleToUser(User $user, Arsip $arsip): bool
    {
        return app(SearchPermissionService::class)
            ->applyVisibility(Arsip::query()->whereKey($arsip->getKey()), $user)
            ->exists();
    }
}
