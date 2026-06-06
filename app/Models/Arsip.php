<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Arsip extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'uuid',
        'unit_id',
        'klasifikasi_arsip_id',
        'created_by',
        'nomor_arsip',
        'nomor_surat',
        'nomor_agenda',
        'judul',
        'perihal',
        'deskripsi',
        'tipe_arsip',
        'kategori_arsip',
        'unit_pengolah',
        'penyimpan_arsip',
        'media_arsip',
        'jumlah_berkas',
        'gedung',
        'ruangan',
        'lemari',
        'rak',
        'box',
        'folder',
        'lokasi_fisik',
        'status_arsip',
        'tanggal_surat',
        'tanggal_terima',
        'pengirim',
        'penerima',
        'tingkat_akses',
        'retensi_due_at',
        'indexed_at',
        'ocr_status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_terima' => 'date',
            'retensi_due_at' => 'date',
            'indexed_at' => 'datetime',
            'jumlah_berkas' => 'integer',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function klasifikasiArsip(): BelongsTo
    {
        return $this->belongsTo(KlasifikasiArsip::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ArsipFile::class);
    }

    public function primaryFile(): HasOne
    {
        return $this->hasOne(ArsipFile::class)->where('is_primary', true);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ArsipVersion::class);
    }

    public function accessRequests(): HasMany
    {
        return $this->hasMany(AccessRequest::class);
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class);
    }

    public function recoveryLogs(): HasMany
    {
        return $this->hasMany(RecoveryLog::class);
    }

    public function isVital(): bool
    {
        return $this->tipe_arsip === 'VITAL';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('arsip-dinamis')
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
