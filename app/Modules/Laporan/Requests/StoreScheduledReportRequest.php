<?php

namespace App\Modules\Laporan\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduledReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('report.schedule') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'jenis_laporan' => ['required', 'in:arsip,disposisi,retensi,peminjaman,pemusnahan'],
            'frekuensi' => ['required', 'in:HARIAN,MINGGUAN,BULANAN'],
            'email_tujuan' => ['required', 'email', 'max:150'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ];
    }
}
