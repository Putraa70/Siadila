<?php

namespace App\Modules\Pemusnahan\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePemusnahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pemusnahan.create');
    }

    public function rules(): array
    {
        return [
            'arsip_id' => ['required', 'integer', 'exists:arsips,id'],
            'alasan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
