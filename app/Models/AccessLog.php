<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['arsip_id', 'user_id', 'aksi', 'ip_address', 'user_agent', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function arsip(): BelongsTo { return $this->belongsTo(Arsip::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
