<?php

namespace App\Modules\ArsipVital\Services;

use App\Models\BackupLog;

class BackupService
{
    public function record(string $jenisBackup, string $lokasiFile, int $ukuranFile, string $status): BackupLog
    {
        $log = BackupLog::query()->create([
            'jenis_backup' => $jenisBackup,
            'lokasi_file' => $lokasiFile,
            'ukuran_file' => $ukuranFile,
            'status' => $status,
            'created_at' => now(),
        ]);

        activity('backup')->event('recorded')->log("Backup {$jenisBackup}: {$status}");

        return $log;
    }
}
