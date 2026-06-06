<?php

namespace App\Modules\ArsipStatis\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterArsipStatisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('arsipstatis.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:150'],
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'klasifikasi_arsip_id' => ['nullable', 'integer', 'exists:klasifikasi_arsips,id'],
            'status_arsip' => ['nullable', 'string', 'max:50'],
            'tingkat_akses' => ['nullable', 'string', 'max:50'],
            'tahun' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'trashed' => ['nullable', 'in:with,only'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
