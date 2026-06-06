<?php

namespace App\Jobs;

use App\Models\Arsip;
use App\Modules\Search\Services\SearchIndexService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class IndexOpenSearchJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public int $arsipId)
    {
        $this->onQueue('indexing');
    }

    public function handle(SearchIndexService $index): void
    {
        $arsip = Arsip::query()->find($this->arsipId);

        if ($arsip) {
            $index->index($arsip);
        }
    }
}
