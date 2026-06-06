<?php

namespace App\Modules\ArsipDinamis\Services;

use App\Jobs\IndexOpenSearchJob;
use App\Jobs\ProcessOcrJob;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Modules\ArsipDinamis\Repositories\ArsipFileRepository;
use App\Modules\Search\Services\OCRService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipFileService
{
    public function __construct(private readonly ArsipFileRepository $files) {}

    public function upload(Arsip $arsip, UploadedFile $uploadedFile, ?string $changeNote = null, bool $isPrimary = false): ArsipFile
    {
        $file = DB::transaction(function () use ($arsip, $uploadedFile, $changeNote, $isPrimary): ArsipFile {
            $hasPrimary = $arsip->files()->where('is_primary', true)->exists();
            $makePrimary = $isPrimary || ! $hasPrimary;

            if ($makePrimary) {
                $this->files->clearPrimary($arsip);
            }

            $path = $uploadedFile->store("arsip/{$arsip->uuid}", 'local');
            $file = $this->files->create([
                'arsip_id' => $arsip->id,
                'uploaded_by' => auth()->id(),
                'disk' => 'local',
                'path' => $path,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'mime_type' => $uploadedFile->getMimeType(),
                'extension' => $uploadedFile->getClientOriginalExtension(),
                'size' => $uploadedFile->getSize(),
                'checksum_sha256' => hash_file('sha256', $uploadedFile->getRealPath()),
                'is_primary' => $makePrimary,
                'encrypted' => false,
            ]);

            $this->files->createVersion([
                'arsip_id' => $arsip->id,
                'arsip_file_id' => $file->id,
                'version_number' => $this->files->latestVersionNumber($arsip) + 1,
                'change_note' => $changeNote,
                'metadata_snapshot_json' => $arsip->fresh()->toArray(),
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);

            $this->audit($arsip, 'file_uploaded', 'Upload File Arsip Dinamis');

            return $file->refresh();
        });

        $ocr = app(OCRService::class);
        if ($ocr->shouldProcess($file)) {
            $ocr->createPending($file);
            ProcessOcrJob::dispatch($file->id)->onQueue('ocr');
        } else {
            IndexOpenSearchJob::dispatch($arsip->id)->onQueue('indexing');
        }

        return $file;
    }

    public function download(ArsipFile $file): StreamedResponse
    {
        $this->audit($file->arsip, 'file_downloaded', 'Download File Arsip Dinamis');

        return Storage::disk($file->disk)->download($file->path, $file->original_name);
    }

    public function delete(ArsipFile $file): void
    {
        DB::transaction(function () use ($file): void {
            $arsip = $file->arsip;
            $this->files->delete($file);
            $this->audit($arsip, 'file_deleted', 'Delete File Arsip Dinamis');
        });
    }

    private function audit(Arsip $arsip, string $event, string $message): void
    {
        activity('arsip-dinamis')
            ->performedOn($arsip)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($message);
    }
}
