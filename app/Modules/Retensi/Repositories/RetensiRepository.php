<?php

namespace App\Modules\Retensi\Repositories;

use App\Models\Arsip;
use App\Models\Retensi;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RetensiRepository
{
    public function create(array $attributes): Retensi
    {
        return Retensi::query()->create($attributes);
    }

    public function findByArsip(Arsip $arsip): ?Retensi
    {
        return Retensi::query()->where('arsip_id', $arsip->id)->first();
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Retensi::query()->with(['arsip', 'jadwalRetensi']);

        if (! empty($filters['unit_id'])) {
            $query->whereHas('arsip', fn ($q) => $q->where('unit_id', $filters['unit_id']));
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['klasifikasi_id'])) {
            $query->whereHas('arsip', fn ($q) => $q->where('klasifikasi_arsip_id', $filters['klasifikasi_id']));
        }

        if (! empty($filters['tahun'])) {
            $query->whereYear('tanggal_mulai', $filters['tahun']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function all(): \Illuminate\Database\Eloquent\Collection
    {
        return Retensi::query()->with(['arsip', 'jadwalRetensi'])->get();
    }

    public function save(Retensi $retensi, array $attributes): Retensi
    {
        $retensi->fill($attributes);
        $retensi->save();

        return $retensi;
    }
}
