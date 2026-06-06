<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArsipFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'arsip_id',
        'uploaded_by',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'extension',
        'size',
        'checksum_sha256',
        'is_primary',
        'encrypted',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'encrypted' => 'boolean',
            'size' => 'integer',
        ];
    }

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ArsipVersion::class);
    }

    public function ocrResult(): HasOne
    {
        return $this->hasOne(OCRResult::class);
    }
}
