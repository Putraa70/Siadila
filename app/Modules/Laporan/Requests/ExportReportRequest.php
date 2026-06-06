<?php

namespace App\Modules\Laporan\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExportReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('report.export') ?? false;
    }

    public function rules(): array
    {
        return [
            'jenis_laporan' => ['required', 'in:arsip,disposisi,retensi,peminjaman,pemusnahan'],
            'format' => ['required', 'in:csv,pdf,excel'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'klasifikasi_arsip_id' => ['nullable', 'integer', 'exists:klasifikasi_arsips,id'],
            'tipe_arsip' => ['nullable', 'in:DINAMIS,STATIS,VITAL'],
            'status' => ['nullable', 'string', 'max:50'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ];
    }
}
