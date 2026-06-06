<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JadwalRetensi extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'retensi_aktif_tahun',
        'retensi_inaktif_tahun',
        'nasib_akhir',
        'dasar_hukum',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'retensi_aktif_tahun' => 'integer',
            'retensi_inaktif_tahun' => 'integer',
        ];
    }

    public function klasifikasiArsips(): HasMany
    {
        return $this->hasMany(KlasifikasiArsip::class);
    }

    public function totalRetensiTahun(): int
    {
        return $this->retensi_aktif_tahun + $this->retensi_inaktif_tahun;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('jadwal-retensi')
            ->logOnly([
                'kode',
                'nama',
                'retensi_aktif_tahun',
                'retensi_inaktif_tahun',
                'nasib_akhir',
                'dasar_hukum',
                'keterangan',
                'status',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
