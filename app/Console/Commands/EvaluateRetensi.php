<?php

namespace App\Console\Commands;

use App\Modules\Retensi\Services\RetensiEvaluationService;
use Illuminate\Console\Command;

class EvaluateRetensi extends Command
{
    protected $signature = 'retensi:evaluate';
    protected $description = 'Evaluate all retensi and update statuses';

    public function handle(RetensiEvaluationService $service): int
    {
        $service->evaluateAll();

        $this->info('Retensi evaluation completed.');

        return self::SUCCESS;
    }
}
