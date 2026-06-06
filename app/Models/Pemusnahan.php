<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pemusnahan extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_DIAJUKAN = 'DIAJUKAN';
    public const STATUS_DIVERIFIKASI = 'DIVERIFIKASI';
    public const STATUS_DISETUJUI = 'DISETUJUI';
    public const STATUS_DIMUSNAHKAN = 'DIMUSNAHKAN';

    protected $fillable = [
        'arsip_id',
        'requested_by',
        'verified_by',
        'approved_by',
        'status',
        'alasan',
        'nomor_berita_acara',
        'berita_acara_path',
        'verified_at',
        'approved_at',
        'destroyed_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'destroyed_at' => 'datetime',
        ];
    }

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('pemusnahan')
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
