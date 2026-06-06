<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Peminjaman extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $table = 'peminjamans';

    protected $fillable = [
        'arsip_id',
        'requested_by',
        'approved_by',
        'status',
        'tujuan',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'catatan',
    ];

    public const STATUS_REQUESTED = 'REQUESTED';
    public const STATUS_REJECTED = 'REJECTED';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_DIPINJAM = 'DIPINJAM';
    public const STATUS_DIKEMBALIKAN = 'DIKEMBALIKAN';
    public const STATUS_TERLAMBAT = 'TERLAMBAT';

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function peminjam(): BelongsTo
    {
        return $this->requestedBy();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('peminjaman')
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
