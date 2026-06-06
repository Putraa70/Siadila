<?php

namespace App\Modules\Pemusnahan\Repositories;

use App\Models\Pemusnahan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PemusnahanRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Pemusnahan::query()
            ->with(['arsip:id,nomor_arsip,judul', 'requester:id,name', 'verifier:id,name', 'approver:id,name'])
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): Pemusnahan
    {
        return Pemusnahan::query()->create($attributes);
    }

    public function update(Pemusnahan $pemusnahan, array $attributes): Pemusnahan
    {
        $pemusnahan->update($attributes);

        return $pemusnahan->refresh();
    }
}
