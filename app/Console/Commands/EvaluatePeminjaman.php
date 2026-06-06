<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Modules\Peminjaman\Services\PeminjamanService;

class EvaluatePeminjaman extends Command
{
    protected $signature = 'peminjaman:evaluate';

    protected $description = 'Evaluate peminjaman and mark overdue items as TERLAMBAT';

    public function handle(PeminjamanService $service)
    {
        $count = $service->evaluateLate();
        $this->info("Marked {$count} peminjaman as TERLAMBAT");
        return 0;
    }
}
