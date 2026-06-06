<?php

namespace App\Modules\Disposisi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApproveDisposisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('disposisi.approve');
    }

    public function rules(): array
    {
        return [
            'catatan' => ['required', 'string', 'max:1000'],
        ];
    }
}
