<?php

namespace App\Modules\Disposisi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectDisposisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('disposisi.reject');
    }

    public function rules(): array
    {
        return [
            'catatan' => ['required', 'string', 'max:1000'],
        ];
    }
}
