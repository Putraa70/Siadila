<?php

namespace App\Modules\Disposisi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ForwardDisposisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('disposisi.approve');
    }

    public function rules(): array
    {
        return [
            'to_user_id' => ['required', 'exists:users,id'],
            'to_unit_id' => ['required', 'exists:units,id'],
            'catatan' => ['required', 'string', 'max:1000'],
        ];
    }
}
