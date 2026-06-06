<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Disposisi extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_DIPROSES = 'DIPROSES';
    public const STATUS_DITOLAK = 'DITOLAK';
    public const STATUS_SELESAI = 'SELESAI';
    public const STATUS_OVERDUE = 'OVERDUE';

    public const PRIORITY_RENDAH = 'RENDAH';
    public const PRIORITY_NORMAL = 'NORMAL';
    public const PRIORITY_TINGGI = 'TINGGI';
    public const PRIORITY_URGENT = 'URGENT';

    protected $fillable = [
        'arsip_id',
        'from_user_id',
        'to_user_id',
        'from_unit_id',
        'to_unit_id',
        'status',
        'prioritas',
        'instruksi',
        'catatan',
        'due_at',
        'completed_at',
    ];

    protected $casts = [
        'due_at' => 'date',
        'completed_at' => 'datetime',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function fromUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'from_unit_id');
    }

    public function toUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'to_unit_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DisposisiLog::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('disposisi')
            ->logOnly([
                'arsip_id',
                'from_user_id',
                'to_user_id',
                'from_unit_id',
                'to_unit_id',
                'status',
                'prioritas',
                'instruksi',
                'catatan',
                'due_at',
                'completed_at',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function scopeAssignedTo($query, int $userId)
    {
        return $query->where('to_user_id', $userId);
    }

    public function scopeStatus($query, ?string $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }

        return $query;
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_OVERDUE);
    }

    public function isFinal(): bool
    {
        return in_array($this->status, [self::STATUS_DITOLAK, self::STATUS_SELESAI, self::STATUS_OVERDUE], true);
    }
}
