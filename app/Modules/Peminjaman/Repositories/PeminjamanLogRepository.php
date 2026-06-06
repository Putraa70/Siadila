<?php

namespace App\Modules\Peminjaman\Repositories;

use App\Models\PeminjamanLog;

class PeminjamanLogRepository
{
    public function create(array $data): PeminjamanLog
    {
        return PeminjamanLog::query()->create($data);
    }
}
