<?php

namespace App\Modules\Disposisi\Repositories;

use App\Models\DisposisiLog;
use Illuminate\Database\Eloquent\Collection;

class DisposisiLogRepository
{
    public function save(array $attributes): DisposisiLog
    {
        return DisposisiLog::query()->create($attributes);
    }

    public function forDisposisi(int $disposisiId): Collection
    {
        return DisposisiLog::query()
            ->with('actor:id,name')
            ->where('disposisi_id', $disposisiId)
            ->orderBy('created_at')
            ->get();
    }
}
