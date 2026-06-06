<?php

namespace App\Modules\Search\Repositories;

use App\Models\Arsip;
use App\Models\User;
use App\Support\Search\SearchPermissionService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SearchRepository
{
    public function __construct(private readonly SearchPermissionService $permissions) {}

    public function search(array $filters, int $perPage = 10, ?User $user = null): LengthAwarePaginator
    {
        return $this->applySorting($this->baseQuery($filters, $user), $filters)
            ->with(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama'])
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function searchByIds(array $ids, array $filters, int $perPage = 10, ?User $user = null): LengthAwarePaginator
    {
        return $this->applyFilters($this->applyVisibility(Arsip::query()->whereIn('id', $ids), $user), $filters)
            ->with(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama'])
            ->when(($filters['sort'] ?? 'relevance') === 'newest', fn (Builder $query) => $query->latest())
            ->when(($filters['sort'] ?? 'relevance') === 'oldest', fn (Builder $query) => $query->oldest())
            ->when(($filters['sort'] ?? 'relevance') === 'relevance', fn (Builder $query) => $this->orderBySearchRank($query, $ids))
            ->paginate($perPage)
            ->withQueryString();
    }

    public function count(array $filters, ?User $user = null): int
    {
        return $this->baseQuery($filters, $user)->count();
    }

    public function suggestions(string $keyword, int $limit = 8, ?User $user = null): Collection
    {
        return $this->applyVisibility(Arsip::query(), $user)
            ->where(function (Builder $query) use ($keyword): void {
                    $query->where('nomor_arsip', 'like', "%{$keyword}%")
                        ->orWhere('nomor_surat', 'like', "%{$keyword}%")
                        ->orWhere('nomor_agenda', 'like', "%{$keyword}%")
                        ->orWhere('judul', 'like', "%{$keyword}%")
                        ->orWhere('perihal', 'like', "%{$keyword}%")
                        ->orWhere('unit_pengolah', 'like', "%{$keyword}%")
                        ->orWhere('penyimpan_arsip', 'like', "%{$keyword}%")
                        ->orWhere('lokasi_fisik', 'like', "%{$keyword}%")
                        ->orWhereHas('files.ocrResult', fn (Builder $query) => $query->where('text_content', 'like', "%{$keyword}%"));
            })
            ->latest()
            ->limit($limit)
            ->get(['id', 'nomor_arsip', 'judul']);
    }

    private function baseQuery(array $filters, ?User $user = null): Builder
    {
        $keyword = $filters['keyword'] ?? '';

        return $this->applyFilters($this->applyVisibility(Arsip::query(), $user), $filters)
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                foreach (preg_split('/\s+/', trim($keyword)) ?: [] as $term) {
                    $query->where(function (Builder $query) use ($term): void {
                        $query->where('nomor_arsip', 'like', "%{$term}%")
                            ->orWhere('nomor_surat', 'like', "%{$term}%")
                            ->orWhere('nomor_agenda', 'like', "%{$term}%")
                            ->orWhere('judul', 'like', "%{$term}%")
                            ->orWhere('perihal', 'like', "%{$term}%")
                            ->orWhere('deskripsi', 'like', "%{$term}%")
                            ->orWhere('pengirim', 'like', "%{$term}%")
                            ->orWhere('penerima', 'like', "%{$term}%")
                            ->orWhere('unit_pengolah', 'like', "%{$term}%")
                            ->orWhere('penyimpan_arsip', 'like', "%{$term}%")
                            ->orWhere('media_arsip', 'like', "%{$term}%")
                            ->orWhere('gedung', 'like', "%{$term}%")
                            ->orWhere('ruangan', 'like', "%{$term}%")
                            ->orWhere('lemari', 'like', "%{$term}%")
                            ->orWhere('rak', 'like', "%{$term}%")
                            ->orWhere('box', 'like', "%{$term}%")
                            ->orWhere('folder', 'like', "%{$term}%")
                            ->orWhere('lokasi_fisik', 'like', "%{$term}%")
                            ->orWhereHas('files.ocrResult', fn (Builder $query) => $query->where('text_content', 'like', "%{$term}%"));
                    });
                }
            });
    }

    private function applyFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['unit_id'] ?? null, fn (Builder $query, string $unit) => $query->where('unit_id', $unit))
            ->when($filters['klasifikasi_arsip_id'] ?? null, fn (Builder $query, string $klasifikasi) => $query->where('klasifikasi_arsip_id', $klasifikasi))
            ->when($filters['tahun'] ?? null, fn (Builder $query, string $tahun) => $query->whereYear('tanggal_surat', $tahun))
            ->when($filters['status_arsip'] ?? null, fn (Builder $query, string $status) => $query->where('status_arsip', $status))
            ->when($filters['tipe_arsip'] ?? null, fn (Builder $query, string $tipe) => $query->where('tipe_arsip', $tipe));
    }

    private function applyVisibility(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->where('tingkat_akses', 'PUBLIK')->where('tipe_arsip', '!=', 'VITAL');
        }

        return $this->permissions->applyVisibility($query, $user);
    }

    private function applySorting(Builder $query, array $filters): Builder
    {
        return $query
            ->when(($filters['sort'] ?? 'relevance') === 'newest', fn (Builder $query) => $query->latest())
            ->when(($filters['sort'] ?? 'relevance') === 'oldest', fn (Builder $query) => $query->oldest())
            ->when(($filters['sort'] ?? 'relevance') === 'relevance', fn (Builder $query) => $query->latest('updated_at'));
    }

    /**
     * @param  array<int, int>  $ids
     */
    private function orderBySearchRank(Builder $query, array $ids): Builder
    {
        if ($query->getConnection()->getDriverName() !== 'mysql') {
            return $query->latest('updated_at');
        }

        return $query->orderByRaw('FIELD(id, '.implode(',', array_map('intval', $ids)).')');
    }
}
