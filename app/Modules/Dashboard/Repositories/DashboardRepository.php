<?php

namespace App\Modules\Dashboard\Repositories;

use App\Models\Arsip;
use App\Models\OCRResult;
use App\Models\Peminjaman;
use App\Models\SearchLog;
use App\Models\User;
use App\Support\Search\SearchPermissionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardRepository
{
    public function __construct(private readonly SearchPermissionService $searchPermissions) {}

    public function totalUsers(): int
    {
        return User::query()->count();
    }

    public function activeUsers(): int
    {
        return User::query()->where('status', 'active')->count();
    }

    public function totalRoles(): int
    {
        return Role::query()->count();
    }

    public function totalPermissions(): int
    {
        return Permission::query()->count();
    }

    public function totalArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->count();
    }

    public function dynamicArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->where('tipe_arsip', 'DINAMIS')->count();
    }

    public function staticArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->where('tipe_arsip', 'STATIS')->count();
    }

    public function vitalArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->where('tipe_arsip', 'VITAL')->count();
    }

    public function activeArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->where('status_arsip', 'AKTIF')->count();
    }

    public function draftArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->where('status_arsip', 'DRAFT')->count();
    }

    public function restrictedArsips(?User $user = null): int
    {
        return $this->arsipQuery($user)->whereIn('tingkat_akses', ['RAHASIA', 'SANGAT_RAHASIA'])->count();
    }

    public function pendingDisposisi(): int
    {
        return \App\Models\Disposisi::query()->where('status', 'PENDING')->count();
    }

    public function diprosesDisposisi(): int
    {
        return \App\Models\Disposisi::query()->where('status', 'DIPROSES')->count();
    }

    public function selesaiDisposisi(): int
    {
        return \App\Models\Disposisi::query()->where('status', 'SELESAI')->count();
    }

    public function overdueDisposisi(): int
    {
        return \App\Models\Disposisi::query()->where('status', 'OVERDUE')->count();
    }

    public function indexedDocuments(?User $user = null): int
    {
        return $this->arsipQuery($user)->whereNotNull('indexed_at')->count();
    }

    public function ocrCompleted(): int
    {
        return OCRResult::query()->where('status', OCRResult::STATUS_COMPLETED)->count();
    }

    public function ocrFailed(): int
    {
        return OCRResult::query()->where('status', OCRResult::STATUS_FAILED)->count();
    }

    public function searchesToday(): int
    {
        return SearchLog::query()->whereDate('created_at', today())->count();
    }

    public function topKeyword(): string
    {
        return (string) (SearchLog::query()
            ->selectRaw('keyword, count(*) as aggregate')
            ->groupBy('keyword')
            ->orderByDesc('aggregate')
            ->value('keyword') ?? '-');
    }

    public function averageSearchTime(): int
    {
        return (int) round((float) SearchLog::query()->avg('duration_ms'));
    }

    /**
     * @return array<int, array{label:string,total:int}>
     */
    public function archivesByCategory(?User $user = null): array
    {
        return $this->arsipQuery($user)
            ->selectRaw("COALESCE(kategori_arsip, 'Tanpa Kategori') as label, count(*) as total")
            ->groupBy(DB::raw("COALESCE(kategori_arsip, 'Tanpa Kategori')"))
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn ($row): array => ['label' => (string) $row->label, 'total' => (int) $row->total])
            ->all();
    }

    /**
     * @return array<int, array{label:string,total:int}>
     */
    public function archivesByUnit(?User $user = null): array
    {
        return $this->arsipQuery($user)
            ->join('units', 'units.id', '=', 'arsips.unit_id')
            ->selectRaw('units.nama as label, count(*) as total')
            ->groupBy('units.id', 'units.nama')
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn ($row): array => ['label' => (string) $row->label, 'total' => (int) $row->total])
            ->all();
    }

    public function retentionSoon(?User $user = null): int
    {
        return $this->arsipQuery($user)
            ->whereNotNull('retensi_due_at')
            ->whereBetween('retensi_due_at', [today(), today()->addMonths(6)])
            ->count();
    }

    public function physicalArchiveCompleteness(?User $user = null): int
    {
        return $this->arsipQuery($user)
            ->whereNotNull('lokasi_fisik')
            ->whereNotNull('nomor_agenda')
            ->count();
    }

    public function activeLoans(): int
    {
        return Peminjaman::query()
            ->whereIn('status', [Peminjaman::STATUS_DIPINJAM, Peminjaman::STATUS_TERLAMBAT])
            ->count();
    }

    /**
     * @return array<int, array{description:string,log_name:string,created_at:string|null}>
     */
    public function recentActivities(): array
    {
        return Activity::query()
            ->latest()
            ->limit(8)
            ->get(['description', 'log_name', 'created_at'])
            ->map(fn (Activity $activity): array => [
                'description' => $activity->description,
                'log_name' => $activity->log_name,
                'created_at' => $activity->created_at?->diffForHumans(),
            ])
            ->all();
    }

    private function arsipQuery(?User $user = null): Builder
    {
        $query = Arsip::query();

        if ($user instanceof User) {
            $this->searchPermissions->applyVisibility($query, $user);
        }

        return $query;
    }
}
