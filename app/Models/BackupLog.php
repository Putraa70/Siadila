<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['jenis_backup', 'lokasi_file', 'ukuran_file', 'status', 'created_at'];

    protected function casts(): array
    {
        return ['ukuran_file' => 'integer', 'created_at' => 'datetime'];
    }
}
