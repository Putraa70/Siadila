<?php

namespace App\Modules\Search\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('search.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'keyword' => ['nullable', 'string', 'max:150'],
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'klasifikasi_arsip_id' => ['nullable', 'integer', 'exists:klasifikasi_arsips,id'],
            'tahun' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'status_arsip' => ['nullable', 'string', 'max:50'],
            'tipe_arsip' => ['nullable', 'in:DINAMIS,STATIS,VITAL'],
            'sort' => ['nullable', 'in:relevance,newest,oldest'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:50'],
        ];
    }
}
