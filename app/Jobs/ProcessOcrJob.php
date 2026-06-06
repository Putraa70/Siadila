<?php

namespace App\Jobs;

use App\Models\ArsipFile;
use App\Modules\Search\Services\OCRService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessOcrJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 240;

    public function __construct(public int $arsipFileId, public string $language = 'ind')
    {
        $this->onQueue('ocr');
    }

    public function handle(OCRService $ocr): void
    {
        $file = ArsipFile::query()->findOrFail($this->arsipFileId);

        if (! $ocr->shouldProcess($file)) {
            return;
        }

        $ocr->process($ocr->createPending($file, $this->language));
    }
}
