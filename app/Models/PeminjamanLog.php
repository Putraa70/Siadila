<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'peminjaman_logs';

    protected $fillable = [
        'peminjaman_id',
        'actor_id',
        'from_status',
        'to_status',
        'catatan',
        'created_at',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
