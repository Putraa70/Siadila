<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OCRResult extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'PENDING';

    public const STATUS_PROCESSING = 'PROCESSING';

    public const STATUS_COMPLETED = 'COMPLETED';

    public const STATUS_FAILED = 'FAILED';

    protected $table = 'ocr_results';

    protected $fillable = [
        'arsip_file_id',
        'status',
        'language',
        'text_content',
        'processing_time',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'processing_time' => 'integer',
        ];
    }

    public function arsipFile(): BelongsTo
    {
        return $this->belongsTo(ArsipFile::class);
    }
}
