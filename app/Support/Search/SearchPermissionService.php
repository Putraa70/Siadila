<?php

namespace App\Support\Search;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class SearchPermissionService
{
    public function __construct(
        private readonly ArsipVisibilityScope $visibility,
        private readonly SearchPolicyHelper $policy,
    ) {}

    public function applyVisibility(Builder $query, User $user): Builder
    {
        return $this->visibility->apply($query, $user);
    }

    /**
     * @return array<int, string>
     */
    public function allowedAccessLevels(User $user): array
    {
        return $this->policy->allowedAccessLevels($user);
    }

    public function canViewVital(User $user): bool
    {
        return $this->policy->canViewVital($user);
    }

    public function canViewAllUnits(User $user): bool
    {
        return $this->policy->canViewAllUnits($user);
    }

    public function isAdminUnit(User $user): bool
    {
        return $this->policy->isAdminUnit($user);
    }
}
