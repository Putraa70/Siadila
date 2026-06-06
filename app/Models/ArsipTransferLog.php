<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipTransferLog extends Model
{
    use HasFactory;

    protected $table = 'arsip_transfer_logs';

    protected $fillable = [
        'arsip_id',
        'from_type',
        'to_type',
        'actor_id',
        'catatan',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
