<?php

namespace App\Support\Search;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ArsipVisibilityScope
{
    public function __construct(private readonly SearchPolicyHelper $policy) {}

    public function apply(Builder $query, User $user): Builder
    {
        if ($this->policy->canViewAllUnits($user)) {
            return $this->applyPrivilegedVisibility($query, $user);
        }

        if ($this->policy->isAdminUnit($user)) {
            return $this->applyAdminUnitVisibility($query, $user);
        }

        return $this->applyRegularUserVisibility($query, $user);
    }

    private function applyPrivilegedVisibility(Builder $query, User $user): Builder
    {
        return $query
            ->whereIn('tingkat_akses', $this->policy->allowedAccessLevels($user))
            ->when(! $this->policy->canViewVital($user), fn (Builder $query) => $query->where('tipe_arsip', '!=', 'VITAL'));
    }

    private function applyAdminUnitVisibility(Builder $query, User $user): Builder
    {
        return $query
            ->where(function (Builder $query) use ($user): void {
                $query->where(function (Builder $query) use ($user): void {
                    $query->where('unit_id', $user->unit_id)
                        ->whereIn('tingkat_akses', $this->policy->allowedAccessLevels($user));
                })->orWhere('tingkat_akses', 'PUBLIK');
            })
            ->where(function (Builder $query) use ($user): void {
                $query->where('tipe_arsip', '!=', 'VITAL');

                if ($this->policy->canViewVital($user)) {
                    $query->orWhere(function (Builder $query) use ($user): void {
                        $query->where('tipe_arsip', 'VITAL')
                            ->where('unit_id', $user->unit_id);
                    });
                }
            });
    }

    private function applyRegularUserVisibility(Builder $query, User $user): Builder
    {
        return $query
            ->where('tipe_arsip', '!=', 'VITAL')
            ->where(function (Builder $query) use ($user): void {
                $query->where('tingkat_akses', 'PUBLIK');
                $this->policy->applyGrantedAccess($query, $user);
            });
    }
}
