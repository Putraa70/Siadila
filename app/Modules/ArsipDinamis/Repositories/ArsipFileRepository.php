<?php

namespace App\Modules\ArsipDinamis\Repositories;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\ArsipVersion;

class ArsipFileRepository
{
    public function create(array $attributes): ArsipFile
    {
        return ArsipFile::query()->create($attributes);
    }

    public function clearPrimary(Arsip $arsip): void
    {
        $arsip->files()->update(['is_primary' => false]);
    }

    public function latestVersionNumber(Arsip $arsip): int
    {
        return (int) $arsip->versions()->max('version_number');
    }

    public function createVersion(array $attributes): ArsipVersion
    {
        return ArsipVersion::query()->create($attributes);
    }

    public function delete(ArsipFile $file): void
    {
        $file->delete();
    }
}
