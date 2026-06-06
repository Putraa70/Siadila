<?php

namespace App\Modules\Peminjaman\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('peminjaman.create');
    }

    public function rules(): array
    {
        return [
            'arsip_id' => ['required', 'exists:arsips,id'],
            'tujuan' => ['required', 'string', 'max:2000'],
            'tanggal_jatuh_tempo' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
