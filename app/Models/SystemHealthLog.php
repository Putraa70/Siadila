<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemHealthLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'cpu_usage',
        'memory_usage',
        'storage_usage',
        'database_status',
        'queue_status',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'cpu_usage' => 'decimal:2',
            'memory_usage' => 'decimal:2',
            'storage_usage' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }
}
