<?php

namespace App\Support\Search;

use App\Models\AccessRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class SearchPolicyHelper
{
    /**
     * @return array<int, string>
     */
    public function allowedAccessLevels(User $user): array
    {
        if ($user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])) {
            return ['PUBLIK', 'INTERNAL', 'RAHASIA', 'SANGAT_RAHASIA'];
        }

        if ($user->hasRole('Admin Unit')) {
            return ['PUBLIK', 'INTERNAL'];
        }

        return ['PUBLIK'];
    }

    public function canViewAllUnits(User $user): bool
    {
        return $user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan']);
    }

    public function canViewVital(User $user): bool
    {
        return $user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])
            || $user->can('arsipvital.view')
            || $user->can('arsipvital.download')
            || $user->can('arsipvital.approve')
            || $user->can('arsipvital.recover');
    }

    public function isAdminUnit(User $user): bool
    {
        return $user->hasRole('Admin Unit');
    }

    public function isRegularUser(User $user): bool
    {
        return $user->hasRole('User')
            && ! $this->canViewAllUnits($user)
            && ! $this->isAdminUnit($user);
    }

    public function applyGrantedAccess(Builder $query, User $user): Builder
    {
        return $query->orWhereHas('accessRequests', function (Builder $query) use ($user): void {
            $query->where('requested_by', $user->id)
                ->where('status', AccessRequest::STATUS_DISETUJUI)
                ->where(function (Builder $query): void {
                    $query->whereNull('expired_at')
                        ->orWhere('expired_at', '>', now());
                });
        });
    }
}
