<?php

namespace App\Modules\Dashboard\Services;

use App\Models\User;
use App\Modules\Dashboard\Repositories\DashboardRepository;

class DashboardService
{
    public function __construct(private readonly DashboardRepository $dashboard) {}

    /**
     * @return array<string, mixed>
     */
    public function phaseOneMetrics(?User $user = null): array
    {
        $canViewSystemMetrics = $user?->can('users.view') ?? false;

        return [
            'canViewSystemMetrics' => $canViewSystemMetrics,
            'totalUsers' => $canViewSystemMetrics ? $this->dashboard->totalUsers() : null,
            'activeUsers' => $canViewSystemMetrics ? $this->dashboard->activeUsers() : null,
            'totalRoles' => $canViewSystemMetrics ? $this->dashboard->totalRoles() : null,
            'totalPermissions' => $canViewSystemMetrics ? $this->dashboard->totalPermissions() : null,
            'totalArsips' => $this->dashboard->totalArsips($user),
            'dynamicArsips' => $this->dashboard->dynamicArsips($user),
            'staticArsips' => $this->dashboard->staticArsips($user),
            'vitalArsips' => $this->dashboard->vitalArsips($user),
            'activeArsips' => $this->dashboard->activeArsips($user),
            'draftArsips' => $this->dashboard->draftArsips($user),
            'restrictedArsips' => $this->dashboard->restrictedArsips($user),
            'pendingDisposisi' => $this->dashboard->pendingDisposisi(),
            'diprosesDisposisi' => $this->dashboard->diprosesDisposisi(),
            'selesaiDisposisi' => $this->dashboard->selesaiDisposisi(),
            'overdueDisposisi' => $this->dashboard->overdueDisposisi(),
            'indexedDocuments' => $this->dashboard->indexedDocuments($user),
            'ocrCompleted' => $this->dashboard->ocrCompleted(),
            'ocrFailed' => $this->dashboard->ocrFailed(),
            'searchesToday' => $this->dashboard->searchesToday(),
            'topKeyword' => $this->dashboard->topKeyword(),
            'averageSearchTime' => $this->dashboard->averageSearchTime(),
            'archivesByCategory' => $this->dashboard->archivesByCategory($user),
            'archivesByUnit' => $this->dashboard->archivesByUnit($user),
            'retentionSoon' => $this->dashboard->retentionSoon($user),
            'physicalArchiveCompleteness' => $this->dashboard->physicalArchiveCompleteness($user),
            'activeLoans' => $this->dashboard->activeLoans(),
            'recentActivities' => $this->dashboard->recentActivities(),
        ];
    }
}
