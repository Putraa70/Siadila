<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Retensi extends Model
{
    use HasFactory;

    protected $table = 'retensis';

    protected $fillable = [
        'arsip_id',
        'jadwal_retensi_id',
        'tanggal_mulai',
        'tanggal_aktif_berakhir',
        'tanggal_inaktif_berakhir',
        'rekomendasi',
        'status',
        'evaluated_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_aktif_berakhir' => 'date',
        'tanggal_inaktif_berakhir' => 'date',
        'evaluated_at' => 'datetime',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function jadwalRetensi(): BelongsTo
    {
        return $this->belongsTo(JadwalRetensi::class, 'jadwal_retensi_id');
    }
}
