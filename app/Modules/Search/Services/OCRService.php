<?php

namespace App\Modules\Search\Services;

use App\Jobs\IndexOpenSearchJob;
use App\Models\ArsipFile;
use App\Models\OCRResult;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Throwable;

class OCRService
{
    /**
     * @var array<int, string>
     */
    private array $supportedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'tif', 'tiff'];

    public function shouldProcess(ArsipFile $file): bool
    {
        return in_array(strtolower((string) $file->extension), $this->supportedExtensions, true);
    }

    public function createPending(ArsipFile $file, string $language = 'ind'): OCRResult
    {
        $result = OCRResult::query()->firstOrNew(['arsip_file_id' => $file->id]);
        $result->fill([
            'status' => OCRResult::STATUS_PENDING,
            'language' => $language,
            'error_message' => null,
        ])->save();

        return $result;
    }

    public function process(OCRResult $result): OCRResult
    {
        $result->loadMissing('arsipFile.arsip');
        $started = microtime(true);

        $result->update([
            'status' => OCRResult::STATUS_PROCESSING,
            'error_message' => null,
        ]);

        activity('ocr')
            ->performedOn($result->arsipFile->arsip)
            ->event('started')
            ->log('OCR Started');

        try {
            $text = $this->extractText($result->arsipFile, $result->language);
            $duration = (int) round((microtime(true) - $started) * 1000);

            $result->update([
                'status' => OCRResult::STATUS_COMPLETED,
                'text_content' => $text,
                'processing_time' => $duration,
                'error_message' => null,
            ]);

            $result->arsipFile->arsip?->forceFill(['ocr_status' => 'COMPLETED'])->saveQuietly();

            activity('ocr')
                ->performedOn($result->arsipFile->arsip)
                ->event('completed')
                ->withProperties(['processing_time' => $duration])
                ->log('OCR Completed');

            if ($result->arsipFile->arsip) {
                IndexOpenSearchJob::dispatch($result->arsipFile->arsip->id)->onQueue('indexing');
            }
        } catch (Throwable $exception) {
            $duration = (int) round((microtime(true) - $started) * 1000);
            $result->update([
                'status' => OCRResult::STATUS_FAILED,
                'processing_time' => $duration,
                'error_message' => $exception->getMessage(),
            ]);

            $result->arsipFile->arsip?->forceFill(['ocr_status' => 'FAILED'])->saveQuietly();

            activity('ocr')
                ->performedOn($result->arsipFile->arsip)
                ->event('failed')
                ->withProperties(['error' => $exception->getMessage()])
                ->log('OCR Failed');
        }

        return $result->refresh();
    }

    /**
     * @return array<string, int>
     */
    public function counts(): array
    {
        $counts = OCRResult::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return [
            'pending' => (int) ($counts[OCRResult::STATUS_PENDING] ?? 0),
            'processing' => (int) ($counts[OCRResult::STATUS_PROCESSING] ?? 0),
            'completed' => (int) ($counts[OCRResult::STATUS_COMPLETED] ?? 0),
            'failed' => (int) ($counts[OCRResult::STATUS_FAILED] ?? 0),
        ];
    }

    public function recent(int $limit = 20): array
    {
        return OCRResult::query()
            ->with('arsipFile.arsip:id,nomor_arsip,judul')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (OCRResult $result): array => [
                'id' => $result->id,
                'status' => $result->status,
                'language' => $result->language,
                'processing_time' => $result->processing_time,
                'error_message' => $result->error_message,
                'file' => $result->arsipFile?->original_name,
                'arsip' => $result->arsipFile?->arsip?->only(['id', 'nomor_arsip', 'judul']),
                'created_at' => $result->created_at?->toDateTimeString(),
            ])
            ->all();
    }

    private function extractText(ArsipFile $file, string $language): string
    {
        if (! $this->shouldProcess($file)) {
            throw new \RuntimeException('File type is not supported for OCR.');
        }

        $path = Storage::disk($file->disk)->path($file->path);
        $process = new Process(['tesseract', $path, 'stdout', '-l', $language]);
        $process->setTimeout(180);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \RuntimeException(trim($process->getErrorOutput()) ?: 'Tesseract OCR failed.');
        }

        return trim($process->getOutput());
    }
}
