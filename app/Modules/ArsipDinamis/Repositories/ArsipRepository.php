<?php

namespace App\Modules\ArsipDinamis\Repositories;

use App\Models\Arsip;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ArsipRepository
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Arsip::query()
            ->with(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama,jadwal_retensi_id', 'primaryFile:id,arsip_id,original_name,size'])
            ->when(($filters['trashed'] ?? '') === 'with', fn (Builder $query) => $query->withTrashed())
            ->when(($filters['trashed'] ?? '') === 'only', fn (Builder $query) => $query->onlyTrashed())
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('nomor_arsip', 'like', "%{$search}%")
                        ->orWhere('nomor_surat', 'like', "%{$search}%")
                        ->orWhere('nomor_agenda', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('perihal', 'like', "%{$search}%")
                        ->orWhere('pengirim', 'like', "%{$search}%")
                        ->orWhere('unit_pengolah', 'like', "%{$search}%")
                        ->orWhere('penyimpan_arsip', 'like', "%{$search}%")
                        ->orWhere('lokasi_fisik', 'like', "%{$search}%");
                });
            })
            ->when($filters['unit_id'] ?? null, fn (Builder $query, string $unit) => $query->where('unit_id', $unit))
            ->when($filters['klasifikasi_arsip_id'] ?? null, fn (Builder $query, string $klasifikasi) => $query->where('klasifikasi_arsip_id', $klasifikasi))
            ->when($filters['kategori_arsip'] ?? null, fn (Builder $query, string $kategori) => $query->where('kategori_arsip', $kategori))
            ->when($filters['status_arsip'] ?? null, fn (Builder $query, string $status) => $query->where('status_arsip', $status))
            ->when($filters['tingkat_akses'] ?? null, fn (Builder $query, string $akses) => $query->where('tingkat_akses', $akses))
            ->when($filters['tahun'] ?? null, function (Builder $query, string $tahun): void {
                $query->whereYear('tanggal_surat', $tahun);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): Arsip
    {
        return Arsip::query()->create($attributes);
    }

    public function update(Arsip $arsip, array $attributes): Arsip
    {
        $arsip->update($attributes);

        return $arsip->refresh();
    }

    public function delete(Arsip $arsip): void
    {
        $arsip->delete();
    }

    public function restore(int $id): Arsip
    {
        $arsip = Arsip::withTrashed()->findOrFail($id);
        $arsip->restore();

        return $arsip->refresh();
    }

    public function nextNumberForPrefix(string $prefix): int
    {
        return Arsip::withTrashed()
            ->where('nomor_arsip', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->count() + 1;
    }
}
