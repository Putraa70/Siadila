<?php

namespace App\Modules\Search\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuggestSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('search.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'keyword' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }
}
