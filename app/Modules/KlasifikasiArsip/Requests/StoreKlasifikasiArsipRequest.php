<?php

namespace App\Modules\KlasifikasiArsip\Requests;

use App\Models\KlasifikasiArsip;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKlasifikasiArsipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', KlasifikasiArsip::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'integer', 'exists:klasifikasi_arsips,id'],
            'jadwal_retensi_id' => ['required', 'integer', 'exists:jadwal_retensis,id'],
            'kode' => ['required', 'string', 'max:50', 'unique:klasifikasi_arsips,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
