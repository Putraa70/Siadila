<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledReport extends Model
{
    use HasFactory;

    public const FREQUENCY_DAILY = 'HARIAN';
    public const FREQUENCY_WEEKLY = 'MINGGUAN';
    public const FREQUENCY_MONTHLY = 'BULANAN';

    protected $fillable = ['nama', 'jenis_laporan', 'frekuensi', 'email_tujuan', 'status'];
}
