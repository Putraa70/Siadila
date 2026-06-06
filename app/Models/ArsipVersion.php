<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipVersion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'arsip_id',
        'arsip_file_id',
        'version_number',
        'change_note',
        'metadata_snapshot_json',
        'created_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata_snapshot_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function file(): BelongsTo
    {
        return $this->belongsTo(ArsipFile::class, 'arsip_file_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
