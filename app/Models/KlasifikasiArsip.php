<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KlasifikasiArsip extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'jadwal_retensi_id',
        'kode',
        'nama',
        'deskripsi',
        'status',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    public function jadwalRetensi(): BelongsTo
    {
        return $this->belongsTo(JadwalRetensi::class);
    }

    public function arsips(): HasMany
    {
        return $this->hasMany(Arsip::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('klasifikasi-arsip')
            ->logOnly(['parent_id', 'jadwal_retensi_id', 'kode', 'nama', 'deskripsi', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
