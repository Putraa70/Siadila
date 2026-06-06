<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessRequest extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'MENUNGGU';
    public const STATUS_DISETUJUI = 'DISETUJUI';
    public const STATUS_DITOLAK = 'DITOLAK';
    public const STATUS_KADALUWARSA = 'KADALUWARSA';

    protected $fillable = ['arsip_id', 'requested_by', 'approved_by', 'alasan', 'status', 'expired_at', 'approved_at'];

    protected function casts(): array
    {
        return ['expired_at' => 'datetime', 'approved_at' => 'datetime'];
    }

    public function arsip(): BelongsTo { return $this->belongsTo(Arsip::class); }
    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
}
