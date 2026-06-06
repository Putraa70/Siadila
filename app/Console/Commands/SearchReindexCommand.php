<?php

namespace App\Console\Commands;

use App\Modules\Search\Services\SearchIndexService;
use Illuminate\Console\Command;

class SearchReindexCommand extends Command
{
    protected $signature = 'search:reindex {--no-fresh : Keep the existing index and update documents in place}';

    protected $description = 'Rebuild SIADILA Arsip OpenSearch index.';

    public function handle(SearchIndexService $index): int
    {
        $this->info('Reindexing SIADILA arsip documents...');

        $summary = $index->reindexAll(! $this->option('no-fresh'));

        $this->components->info(sprintf(
            'Reindex complete. Total: %d, Indexed: %d, Failed: %d',
            $summary['total'],
            $summary['indexed'],
            $summary['failed'],
        ));

        return self::SUCCESS;
    }
}
