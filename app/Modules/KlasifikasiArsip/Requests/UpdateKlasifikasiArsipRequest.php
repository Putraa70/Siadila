<?php

namespace App\Modules\KlasifikasiArsip\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKlasifikasiArsipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('klasifikasi_arsip')) ?? false;
    }

    public function rules(): array
    {
        $klasifikasi = $this->route('klasifikasi_arsip');

        return [
            'parent_id' => ['nullable', 'integer', 'exists:klasifikasi_arsips,id', Rule::notIn([$klasifikasi?->id])],
            'jadwal_retensi_id' => ['required', 'integer', 'exists:jadwal_retensis,id'],
            'kode' => ['required', 'string', 'max:50', Rule::unique('klasifikasi_arsips', 'kode')->ignore($klasifikasi?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
