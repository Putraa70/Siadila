<?php

namespace App\Modules\JadwalRetensi\Requests;

use App\Models\JadwalRetensi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJadwalRetensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', JadwalRetensi::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:50', 'unique:jadwal_retensis,kode'],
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
