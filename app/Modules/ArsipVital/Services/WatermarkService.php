<?php

namespace App\Modules\ArsipVital\Services;

use App\Models\ArsipFile;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class WatermarkService
{
    public function watermarkedPath(ArsipFile $file, User $user): string
    {
        $source = Storage::disk($file->disk)->path($file->path);
        $target = storage_path('app/private/watermarked/'.$file->id.'-'.$user->id.'-'.now()->timestamp.'.'.$file->extension);

        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0775, true);
        }

        $watermark = "\n\n% SIADILA WATERMARK\n% Diunduh Oleh: {$user->name}\n% Unit: ".($user->unit?->nama ?? '-')."\n% Tanggal: ".now()->toDateTimeString()."\n";
        file_put_contents($target, file_get_contents($source).$watermark);

        return $target;
    }
}
