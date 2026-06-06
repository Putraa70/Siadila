<?php

namespace App\Modules\Retensi\Repositories;

use App\Models\ArsipTransferLog;

class ArsipTransferRepository
{
    public function create(array $attributes): ArsipTransferLog
    {
        return ArsipTransferLog::query()->create($attributes);
    }
}
