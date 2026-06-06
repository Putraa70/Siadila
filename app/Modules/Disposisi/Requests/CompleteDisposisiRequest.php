<?php

namespace App\Modules\Disposisi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteDisposisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('disposisi.complete');
    }

    public function rules(): array
    {
        return [
            'catatan' => ['required', 'string', 'max:1000'],
        ];
    }
}
