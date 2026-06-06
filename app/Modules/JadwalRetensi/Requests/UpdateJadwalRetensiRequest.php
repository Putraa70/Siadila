<?php

namespace App\Modules\JadwalRetensi\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJadwalRetensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('jadwal_retensi')) ?? false;
    }

    public function rules(): array
    {
        $jadwalRetensi = $this->route('jadwal_retensi');

        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('jadwal_retensis', 'kode')->ignore($jadwalRetensi?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'retensi_aktif_tahun' => ['required', 'integer', 'min:0', 'max:100'],
            'retensi_inaktif_tahun' => ['required', 'integer', 'min:0', 'max:100'],
            'nasib_akhir' => ['required', Rule::in(['PERMANEN', 'MUSNAH', 'DINILAI_KEMBALI'])],
            'dasar_hukum' => ['nullable', 'string', 'max:1000'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
