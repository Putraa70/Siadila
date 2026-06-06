<?php

namespace App\Modules\Disposisi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDisposisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('disposisi.update');
    }

    public function rules(): array
    {
        return [
            'arsip_id' => ['required', 'exists:arsips,id'],
            'to_user_id' => ['sometimes', 'nullable', 'exists:users,id'],
            'to_unit_id' => ['sometimes', 'nullable', 'exists:units,id'],
            'prioritas' => ['required', 'in:RENDAH,NORMAL,TINGGI,URGENT'],
            'instruksi' => ['nullable', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'due_at' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}
